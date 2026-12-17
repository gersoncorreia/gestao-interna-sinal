<?php

namespace App\Services;

use App\Models\Machine;
use App\Models\Mockup;
use App\Models\MockupVersion;
use App\Models\PrepressChecklist;
use App\Models\ProductionOrder;
use App\Models\QualityCheck;
use App\Models\Rework;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProductionService
{
    public function __construct(
        private readonly CodeGeneratorService $codes,
        private readonly AuditService $audit,
    ) {
    }

    /**
     * Seção 10 — Calculadora Gráfica de Aproveitamento de Chapa (normal vs rotacionada 90°).
     */
    public function calculateSheetOptimization(float $sheetW, float $sheetH, float $pieceW, float $pieceH): array
    {
        if ($sheetW <= 0 || $sheetH <= 0 || $pieceW <= 0 || $pieceH <= 0) {
            return ['qty' => 0, 'orientation' => 'inválido', 'efficiency_pct' => 0, 'waste_pct' => 100];
        }

        $normalCols = (int) floor($sheetW / $pieceW);
        $normalRows = (int) floor($sheetH / $pieceH);
        $normalTotal = $normalCols * $normalRows;

        $rotCols = (int) floor($sheetW / $pieceH);
        $rotRows = (int) floor($sheetH / $pieceW);
        $rotTotal = $rotCols * $rotRows;

        $bestQty = max($normalTotal, $rotTotal);
        $bestOrientation = $rotTotal > $normalTotal ? 'Rotacionada 90°' : 'Normal (0°)';

        $sheetArea = $sheetW * $sheetH;
        $usedArea = $bestQty * ($pieceW * $pieceH);
        $efficiency = $sheetArea > 0 ? round(($usedArea / $sheetArea) * 100, 2) : 0;

        return [
            'qty' => $bestQty,
            'orientation' => $bestOrientation,
            'normal_qty' => $normalTotal,
            'rotated_qty' => $rotTotal,
            'efficiency_pct' => $efficiency,
            'waste_pct' => round(max(0, 100 - $efficiency), 2),
        ];
    }

    /**
     * Seção 19 e 20 — Cria nova versão de Mockup sem jamais sobrescrever versão aprovada.
     */
    public function submitMockupVersion(Mockup $mockup, ?string $notes, User $actor): MockupVersion
    {
        $hasApproved = $mockup->versions()->whereIn('status', ['approved', 'released'])->exists();
        if ($hasApproved && $mockup->status === 'approved') {
            // Reabre como nova revisão mantendo a anterior imutável
            $mockup->update(['status' => 'revision_requested']);
        }

        $nextNum = ((int) $mockup->versions()->max('version_number')) + 1;
        $version = MockupVersion::create([
            'mockup_id' => $mockup->id,
            'version_number' => $nextNum,
            'version_code' => "{$mockup->code}-V{$nextNum}",
            'status' => 'submitted',
            'created_by' => $actor->id,
            'notes' => $notes,
        ]);

        $mockup->update(['current_version' => $nextNum, 'status' => 'awaiting_approval']);
        $this->audit->log('mockup.version_submitted', 'mockups', 'create', $version, null, ['version_code' => $version->version_code], null, null, $actor);

        return $version;
    }

    /**
     * Seção 21 — Checklist técnico de Pré-impressão.
     */
    public function savePrepressChecklist(Mockup $mockup, array $items, bool $approved, ?string $notes, User $actor): PrepressChecklist
    {
        $status = $approved ? 'liberado_producao' : 'reprovado_tecnicamente';

        $check = PrepressChecklist::create([
            'company_id' => $mockup->company_id,
            'mockup_id' => $mockup->id,
            'checked_by' => $actor->id,
            'checklist_items' => $items,
            'status' => $status,
            'notes' => $notes,
            'checked_at' => now(),
        ]);

        if ($approved) {
            $mockup->update(['status' => 'released_for_production']);
            $latest = $mockup->versions()->first();
            if ($latest) {
                $latest->update(['status' => 'released']);
            }
        } else {
            $mockup->update(['status' => 'revision_requested']);
        }

        $this->audit->log('prepress.checked', 'mockups', 'prepress', $check, null, ['status' => $status], null, null, $actor);

        return $check;
    }

    public function createProductionOrder(array $data, User $actor): ProductionOrder
    {
        $machine = !empty($data['machine_id']) ? Machine::find($data['machine_id']) : null;
        $area = (float) ($data['planned_area_m2'] ?? 10);
        $plannedMinutes = $machine ? $machine->estimatedMinutesForArea($area) : 60;

        $op = ProductionOrder::create([
            'company_id' => $actor->company_id,
            'order_id' => $data['order_id'] ?? null,
            'service_order_id' => $data['service_order_id'] ?? null,
            'machine_id' => $machine?->id,
            'code' => $this->codes->nextCode('production_orders', 'OP'),
            'title' => $data['title'],
            'pcp_stage' => 'fila',
            'priority' => $data['priority'] ?? 'normal',
            'planned_area_m2' => $area,
            'planned_minutes' => $plannedMinutes,
            'due_date' => $data['due_date'] ?? now()->addDays(5),
            'assigned_user_id' => $data['assigned_user_id'] ?? null,
        ]);

        $this->audit->log('op.created', 'pcp', 'create', $op, null, ['code' => $op->code, 'planned_minutes' => $plannedMinutes], null, null, $actor);

        return $op;
    }

    /**
     * Seção 41 e 42 + Teste 13: Controle de Qualidade — reprovação gera automaticamente retrabalho rastreável!
     */
    public function recordQualityCheck(
        ProductionOrder $op,
        array $checklist,
        bool $approved,
        string $notes,
        string $reworkClassification,
        float $materialLostQty,
        float $estimatedCost,
        User $actor
    ): array {
        return DB::transaction(function () use ($op, $checklist, $approved, $notes, $reworkClassification, $materialLostQty, $estimatedCost, $actor) {
            $qc = QualityCheck::create([
                'company_id' => $op->company_id,
                'production_order_id' => $op->id,
                'inspector_id' => $actor->id,
                'checklist_items' => $checklist,
                'result' => $approved ? 'aprovado' : 'reprovado',
                'notes' => $notes,
                'inspected_at' => now(),
            ]);

            $rework = null;
            if ($approved) {
                $op->update(['pcp_stage' => 'expedicao']);
            } else {
                $op->update(['pcp_stage' => 'impressao']);
                $rework = Rework::create([
                    'company_id' => $op->company_id,
                    'production_order_id' => $op->id,
                    'quality_check_id' => $qc->id,
                    'classification' => $reworkClassification ?: 'impressao',
                    'reason' => $notes ?: 'Reprovado no controle de qualidade',
                    'operator_id' => $op->assigned_user_id,
                    'material_lost_qty' => $materialLostQty,
                    'estimated_cost' => $estimatedCost,
                    'status' => 'aberto',
                ]);
            }

            $this->audit->log('qc.recorded', 'quality', 'inspect', $qc, null, ['result' => $qc->result, 'rework_id' => $rework?->id], null, null, $actor);

            return ['qc' => $qc, 'rework' => $rework];
        });
    }

    public function movePcpStage(ProductionOrder $op, string $stage, User $actor): void
    {
        if (!array_key_exists($stage, ProductionOrder::PCP_STAGES)) {
            throw new InvalidArgumentException('Etapa de PCP inválida.');
        }

        // Não permitir pular para expedição se houver retrabalho aberto
        if ($stage === 'expedicao' && $op->reworks()->where('status', '!=', 'resolvido')->exists()) {
            throw new InvalidArgumentException('OP possui retrabalho em aberto; não pode avançar para Expedição.');
        }

        $old = $op->pcp_stage;
        $op->update(['pcp_stage' => $stage]);
        $this->audit->log('op.stage_moved', 'pcp', 'move_stage', $op, ['pcp_stage' => $old], ['pcp_stage' => $stage], null, null, $actor);
    }
}
