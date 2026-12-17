<?php

namespace App\Services;

use App\Models\Mockup;
use App\Models\Project;
use App\Models\ServiceOrder;
use App\Models\User;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/**
 * Seção 110.2 e 110.3 — Construtor dos 3 Documentos Técnicos Fechados com whitelist explícita:
 * 1) Folha de Figuras
 * 2) Mockups
 * 3) Ordem de Serviço (OS) sem valores
 *
 * ZERO campos monetários, preços, descontos, orçamentos ou links para origens restritas do Drive.
 */
class TechnicalDocumentService
{
    public function __construct(
        private readonly AuthorizationService $authz,
        private readonly ContentLeakGuardService $leakGuard,
    ) {
    }

    /**
     * 1) Folha de Figuras (sem valores).
     */
    public function buildFigureSheetData(Project $project, User $actor): array
    {
        $scope = $this->authz->effectiveScope($actor, 'figure_sheets.view');
        if ($scope === 'none') {
            abort(403, 'Sem permissão para consultar Folha de Figuras.');
        }

        if ($scope === 'assigned') {
            $isAssigned = $project->serviceOrders()
                ->whereHas('assignments', fn ($q) => $q->where('user_id', $actor->id))
                ->exists()
                || $project->mockups()->where('assigned_designer_id', $actor->id)->exists();

            if (!$isAssigned) {
                abort(403, 'Folha de Figuras restrita aos trabalhos atribuídos ao usuário.');
            }
        }

        $items = $project->items()->with(['stretch', 'point', 'binding.asset'])->get();

        $rows = $items->map(function ($item) {
            $binding = $item->binding;
            $asset = $binding?->asset;

            return [
                'reference_code' => $item->reference_code,
                'variant' => $item->variant,
                'description' => $item->description,
                'shape' => $item->shape,
                'dimensions' => ($item->width_mm && $item->height_mm) ? "{$item->width_mm} x {$item->height_mm} mm" : 'A conferir',
                'faces' => $item->faces,
                'quantity' => $item->quantity,
                'material' => trim(($item->substrate ?? '') . ' ' . ($item->film_type ?? '')) ?: 'Conforme projeto',
                'revision' => $asset?->revision ?? $item->project?->current_revision ?? 'R0',
                'stretch_uf' => $item->stretch?->uf,
                'point_code' => $item->point?->point_code,
                'binding_status' => $binding?->status ?? 'sem_referencia',
                'visual_status' => $asset?->visualStatusLabel() ?? 'Figura ausente / pendente',
            ];
        })->all();

        return [
            'document_type' => 'FOLHA DE FIGURAS (SEM VALORES)',
            'project_code' => $project->code,
            'project_name' => $project->name,
            'revision' => $project->current_revision,
            'generated_at' => now()->format('d/m/Y H:i'),
            'items' => $rows,
        ];
    }

    /**
     * 2) Mockups (Design vê revisões atribuídas; Produção vê somente a versão liberada).
     */
    public function buildMockupData(Mockup $mockup, User $actor): array
    {
        $scope = $this->authz->effectiveScope($actor, 'mockups.view');
        if ($scope === 'none') {
            abort(403, 'Sem permissão para consultar Mockups.');
        }

        $isProductionOnly = $this->authz->isRestrictedTechnical($actor) && !$this->authz->can($actor, 'mockups.create');

        if ($scope === 'assigned') {
            $assignedDesigner = $mockup->assigned_designer_id === $actor->id;
            $assignedOs = $mockup->serviceOrder && $mockup->serviceOrder->isAssignedTo($actor);
            if (!$assignedDesigner && !$assignedOs) {
                abort(403, 'Mockup restrito aos trabalhos atribuídos ao usuário.');
            }
        }

        // Inspeciona vazamento de preços em observações/título (Seção 110.3 e Teste 5 da Seção 111)
        $leakCheck = $this->leakGuard->inspect([
            'titulo' => $mockup->title,
            'observacoes_tecnicas' => $mockup->technical_notes,
        ]);

        if ($leakCheck['flagged']) {
            $mockup->update([
                'content_leak_flagged' => true,
                'content_leak_reason' => implode(' ', $leakCheck['reasons']),
            ]);

            if ($this->authz->isRestrictedTechnical($actor)) {
                abort(423, 'Mockup retido automaticamente para revisão: possível informação comercial/monetária detectada (Seção 110.3).');
            }
        }

        $versionsQuery = $mockup->versions()->with('asset');
        if ($isProductionOnly) {
            $versionsQuery->whereIn('status', ['approved', 'released']);
        }

        $versions = $versionsQuery->get()->map(fn ($v) => [
            'version_code' => $v->version_code,
            'status' => $v->status,
            'approved_at' => $v->approved_at?->format('d/m/Y H:i'),
            'reference_code' => $v->asset?->reference_code,
            'dimensions' => $v->asset?->dimensions_text,
            'notes' => $v->notes,
        ])->all();

        return [
            'document_type' => 'MOCKUP TÉCNICO (SEM VALORES)',
            'code' => $mockup->code,
            'title' => $mockup->title,
            'status' => $mockup->status,
            'technical_notes' => $mockup->technical_notes,
            'content_leak_flagged' => $leakCheck['flagged'],
            'content_leak_reasons' => $leakCheck['reasons'],
            'versions' => $versions,
        ];
    }

    /**
     * 3) Ordem de Serviço (OS) sem valores (Seção 110.2).
     */
    public function buildTechnicalServiceOrderData(ServiceOrder $os, User $actor): array
    {
        $scope = $this->authz->effectiveScope($actor, 'service_orders.view');
        if ($scope === 'none') {
            abort(403, 'Sem permissão para consultar Ordem de Serviço.');
        }

        if ($scope === 'assigned' && !$os->isAssignedTo($actor)) {
            abort(403, 'Ordem de Serviço não atribuída ao seu usuário.');
        }

        $leakCheck = $this->leakGuard->inspect([
            'titulo' => $os->title,
            'descricao' => $os->description,
            'instrucoes_tecnicas' => $os->technical_instructions,
        ]);

        if ($leakCheck['flagged']) {
            $os->update([
                'content_leak_flagged' => true,
                'content_leak_reason' => implode(' ', $leakCheck['reasons']),
            ]);

            if ($this->authz->isRestrictedTechnical($actor)) {
                abort(423, 'OS retida automaticamente para revisão: possível informação comercial/monetária detectada (Seção 110.3).');
            }
        }

        $qrSvg = null;
        if ($os->qr_token) {
            try {
                $options = new QROptions([
                    'outputType' => QRCode::OUTPUT_MARKUP_SVG,
                    'eccLevel' => QRCode::ECC_L,
                    'scale' => 4,
                    'outputBase64' => false,
                ]);
                $qrSvg = (new QRCode($options))->render(route('technical.os.qr', $os->qr_token));
            } catch (\Throwable) {
                $qrSvg = null;
            }
        }

        $items = $os->order
            ? $os->order->items->map(fn ($i) => [
                'reference_code' => $i->reference_code,
                'description' => $i->description,
                'quantity' => $i->quantity,
                'unit' => $i->unit,
                'dimensions' => ($i->width_mm && $i->height_mm) ? "{$i->width_mm} x {$i->height_mm} mm" : '—',
                'material' => $i->material,
                'finish' => $i->finish,
                'service_scope' => $i->service_scope,
            ])->all()
            : [];

        return [
            'document_type' => 'ORDEM DE SERVIÇO TÉCNICA (SEM VALORES)',
            'code' => $os->code ?: 'OS-' . $os->id,
            'title' => $os->title,
            'status' => $os->status,
            'priority' => $os->priority,
            'due_date' => $os->due_date?->format('d/m/Y'),
            'destination' => $os->destination_summary,
            'description' => $os->description,
            'technical_instructions' => $os->technical_instructions,
            'assignments' => $os->assignments()->with('user:id,name')->get()->map(fn ($a) => [
                'user_name' => $a->user?->name,
                'stage' => $a->stage_name,
                'status' => $a->status,
            ])->all(),
            'items' => $items,
            'qr_svg' => $qrSvg,
            'content_leak_flagged' => $leakCheck['flagged'],
            'content_leak_reasons' => $leakCheck['reasons'],
        ];
    }
}
