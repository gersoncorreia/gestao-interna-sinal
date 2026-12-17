<?php

namespace App\Services;

use App\Models\AutomationRule;
use App\Models\InventoryItem;
use App\Models\MessageLog;
use App\Models\NpsSurvey;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProjectItem;
use App\Models\User;

/**
 * Seções 56, 57, 58, 59, 86 e 88 — Inteligência Gerencial, Automações, Templates WhatsApp e Previsão de Demanda.
 * Respeita estritamente a Seção 110 (IA consulta apenas dados permitidos ao usuário).
 */
class IntelligenceService
{
    public function __construct(private readonly AuthorizationService $authz)
    {
    }

    public function askManagementAssistant(string $question, User $actor): string
    {
        if ($this->authz->isRestrictedTechnical($actor)) {
            abort(403, 'Assistente gerencial/financeiro indisponível para perfis técnicos restritos (Seção 110).');
        }

        $q = mb_strtolower($question);
        $companyId = $actor->company_id;
        $canSeeFinancials = $this->authz->canViewFinancialData($actor);

        if (str_contains($q, 'atrasad')) {
            $late = Order::where('company_id', $companyId)
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->whereDate('due_date', '<', now()->toDateString())
                ->get();

            return $late->isEmpty()
                ? 'Nenhum pedido está atrasado no momento.'
                : 'Pedidos atrasados (' . $late->count() . '): ' . $late->pluck('code')->implode(', ') . '.';
        }

        if (str_contains($q, 'margem') || str_contains($q, 'lucr')) {
            if (!$canSeeFinancials) {
                return 'Você não tem permissão para consultar dados de margem ou valores financeiros.';
            }
            $top = Product::where('company_id', $companyId)->get()->sortByDesc(fn ($p) => $p->marginPct())->first();

            return $top
                ? "O produto com maior margem atual é '{$top->name}' ({$top->sku}) com margem estimada de {$top->marginPct()}%."
                : 'Ainda não há produtos suficientes para calcular margem.';
        }

        if (str_contains($q, 'acm') || str_contains($q, 'compr') || str_contains($q, 'estoque')) {
            $critical = InventoryItem::where('company_id', $companyId)->get()->filter(fn ($i) => $i->isBelowMinimum());

            return $critical->isEmpty()
                ? 'Todos os insumos (incluindo ACM e películas) estão acima do estoque mínimo.'
                : 'Insumos abaixo do mínimo para reposição: ' . $critical->map(fn ($i) => "{$i->name} (disp: {$i->availableQty()} {$i->unit})")->implode('; ') . '.';
        }

        if (str_contains($q, 'nps') || str_contains($q, 'satisfa')) {
            $avg = NpsSurvey::where('company_id', $companyId)->avg('score');

            return $avg !== null
                ? 'A nota média de satisfação (NPS) registrada é ' . number_format((float) $avg, 1, ',', '.') . ' / 10.'
                : 'Nenhuma avaliação NPS foi respondida ainda.';
        }

        $ordersCount = Order::where('company_id', $companyId)->count();
        $totalRev = $canSeeFinancials ? ' | Carteira total: R$ ' . number_format((float) Order::where('company_id', $companyId)->sum('total_amount'), 2, ',', '.') : '';

        return "Resumo operacional: {$ordersCount} pedido(s) ativo(s){$totalRev}. Pergunte sobre 'pedidos atrasados', 'maior margem', 'estoque/ACM' ou 'NPS'.";
    }

    /**
     * Seção 88 — Previsão de demanda baseada em obras/itens abertos vs saldo disponível.
     */
    public function forecastDemand(int $companyId): array
    {
        $openAreaM2 = (float) ProjectItem::whereHas('project', fn ($q) => $q->where('company_id', $companyId)->whereNotIn('status', ['completed', 'archived']))
            ->get()
            ->sum(fn ($i) => max(0, $i->quantity - $i->qty_produced) * (float) $i->area_m2);

        $items = InventoryItem::where('company_id', $companyId)->get()->map(function (InventoryItem $it) use ($openAreaM2) {
            $projected = in_array(mb_strtolower($it->category), ['acm', 'pelicula', 'vinil'], true)
                ? round($openAreaM2 * 1.15, 2) // 15% margem técnica de perda
                : (float) $it->min_stock;
            $deficit = max(0, round($projected - $it->availableQty(), 2));

            return [
                'name' => $it->name,
                'unit' => $it->unit,
                'available' => $it->availableQty(),
                'projected_need' => $projected,
                'suggested_purchase' => $deficit,
            ];
        })->all();

        return ['open_signage_m2' => round($openAreaM2, 2), 'items' => $items];
    }

    /**
     * Seção 59 — Executa uma regra QUANDO -> SE -> ENTÃO em modo seguro (sem disparo real pago).
     */
    public function runRule(AutomationRule $rule, User $actor): MessageLog
    {
        $rule->increment('executions_count');
        $rule->update(['last_executed_at' => now()]);

        return MessageLog::create([
            'company_id' => $rule->company_id,
            'channel' => 'whatsapp',
            'template_key' => $rule->trigger_event,
            'recipient' => 'Fila de Demonstração (WhatsApp Business API)',
            'body' => "Automação '{$rule->name}' executada ({$rule->trigger_event} → {$rule->action_type}).",
            'status' => 'queued_demo',
            'sent_by' => $actor->id,
            'created_at' => now(),
        ]);
    }
}
