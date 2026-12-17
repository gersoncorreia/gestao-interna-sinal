<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\FinancialTransaction;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FinanceAndBiService
{
    public function __construct(
        private readonly CodeGeneratorService $codes,
        private readonly AuditService $audit,
    ) {
    }

    public function generatePixPayload(string $referenceCode, float $amount, string $merchant = 'SINAL GRAFICA'): string
    {
        $val = number_format($amount, 2, '.', '');
        $ref = preg_replace('/[^A-Za-z0-9]/', '', $referenceCode);

        return "00020126360014BR.GOV.BCB.PIX01140000000000010052040000530398654" . str_pad((string) strlen($val), 2, '0', STR_PAD_LEFT) . "{$val}5802BR5913{$merchant}6009RIOBRANCO62" . str_pad((string) (strlen($ref) + 4), 2, '0', STR_PAD_LEFT) . "05" . str_pad((string) strlen($ref), 2, '0', STR_PAD_LEFT) . "{$ref}6304DEMO";
    }

    public function createTransaction(array $data, User $actor): FinancialTransaction
    {
        $prefix = ($data['type'] ?? 'receivable') === 'receivable' ? 'CR' : 'CP';
        $code = $this->codes->nextCode('financial_transactions', $prefix);
        $amount = (float) $data['amount'];

        $tx = FinancialTransaction::create([
            'company_id' => $actor->company_id,
            'branch_id' => $actor->branch_id,
            'type' => $data['type'] ?? 'receivable',
            'code' => $code,
            'customer_id' => $data['customer_id'] ?? null,
            'supplier_id' => $data['supplier_id'] ?? null,
            'order_id' => $data['order_id'] ?? null,
            'cost_center' => $data['cost_center'] ?? 'Operação',
            'account_plan' => $data['account_plan'] ?? ($prefix === 'CR' ? 'Receita de Vendas' : 'Insumos / Despesas'),
            'description' => $data['description'],
            'payment_method' => $data['payment_method'] ?? 'pix',
            'amount' => $amount,
            'due_date' => $data['due_date'] ?? now()->addDays(7),
            'status' => 'aberto',
            'pix_payload' => ($data['payment_method'] ?? 'pix') === 'pix' && $prefix === 'CR'
                ? $this->generatePixPayload($code, $amount)
                : null,
            'created_by' => $actor->id,
        ]);

        $this->audit->log('financial.created', 'financial', 'create', $tx, null, ['code' => $code, 'amount' => $amount], null, null, $actor);

        return $tx;
    }

    /**
     * Seção 49 e 53 — Baixa financeira + liberação de comissão sobre valor recebido.
     */
    public function confirmPayment(FinancialTransaction $tx, float $paidAmount, User $actor): FinancialTransaction
    {
        if (!$actor->hasPermission('financial.confirm_payment')) {
            abort(403, 'Apenas proprietário ou financeiro autorizado pode confirmar pagamentos.');
        }

        return DB::transaction(function () use ($tx, $paidAmount, $actor) {
            $newPaid = round((float) $tx->paid_amount + $paidAmount, 2);
            $status = $newPaid >= (float) $tx->amount ? 'pago' : 'parcial';

            $tx->update([
                'paid_amount' => $newPaid,
                'status' => $status,
                'paid_at' => now(),
            ]);

            // Se for recebimento de pedido com vendedor, calcula comissão sobre valor efetivamente recebido
            if ($tx->type === 'receivable' && $tx->order_id && $status === 'pago') {
                $order = Order::find($tx->order_id);
                if ($order && $order->seller_id) {
                    $rate = 3.0;
                    Commission::firstOrCreate(
                        ['order_id' => $order->id, 'seller_id' => $order->seller_id],
                        [
                            'company_id' => $tx->company_id,
                            'base_amount' => $newPaid,
                            'rate_pct' => $rate,
                            'commission_amount' => round($newPaid * ($rate / 100), 2),
                            'status' => 'liberada',
                        ]
                    );
                }
            }

            $this->audit->log('financial.payment_confirmed', 'financial', 'confirm_payment', $tx, null, ['paid_amount' => $newPaid, 'status' => $status], null, null, $actor);

            return $tx;
        });
    }

    public function buildDreSummary(int $companyId): array
    {
        $txs = FinancialTransaction::where('company_id', $companyId)->where('status', '!=', 'cancelado')->get();

        $receitasPrevistas = (float) $txs->where('type', 'receivable')->sum('amount');
        $receitasRecebidas = (float) $txs->where('type', 'receivable')->sum('paid_amount');
        $despesasPrevistas = (float) $txs->where('type', 'payable')->sum('amount');
        $despesasPagas = (float) $txs->where('type', 'payable')->sum('paid_amount');
        $comissoes = (float) Commission::where('company_id', $companyId)->sum('commission_amount');

        $ebitda = round($receitasPrevistas - $despesasPrevistas - $comissoes, 2);

        return [
            'receitas_previstas' => $receitasPrevistas,
            'receitas_recebidas' => $receitasRecebidas,
            'despesas_previstas' => $despesasPrevistas,
            'despesas_pagas' => $despesasPagas,
            'comissoes' => $comissoes,
            'ebitda_gerencial' => $ebitda,
            'saldo_caixa' => round($receitasRecebidas - $despesasPagas, 2),
        ];
    }

    /**
     * Seção 69 — Curva ABC automática de Clientes por faturamento e Estoque por valor.
     */
    public function buildAbcCurve(int $companyId): array
    {
        $ordersByCustomer = Order::where('company_id', $companyId)
            ->with('customer')
            ->get()
            ->groupBy('customer_id')
            ->map(fn ($grp) => [
                'name' => $grp->first()->customer?->displayName() ?? 'Cliente',
                'total' => (float) $grp->sum('total_amount'),
            ])
            ->sortByDesc('total')
            ->values();

        $totalRev = max(1, (float) $ordersByCustomer->sum('total'));
        $acc = 0.0;
        $customersAbc = $ordersByCustomer->map(function ($row) use ($totalRev, &$acc) {
            $pct = round(($row['total'] / $totalRev) * 100, 1);
            $acc += $pct;
            $class = $acc <= 80 ? 'A' : ($acc <= 95 ? 'B' : 'C');

            return array_merge($row, ['share_pct' => $pct, 'class' => $class]);
        })->all();

        $stockItems = InventoryItem::where('company_id', $companyId)->get()
            ->map(fn ($i) => ['name' => $i->name, 'total' => round((float) $i->qty_on_hand * (float) $i->unit_cost, 2)])
            ->sortByDesc('total')
            ->values();

        $totalStock = max(1, (float) $stockItems->sum('total'));
        $accS = 0.0;
        $stockAbc = $stockItems->map(function ($row) use ($totalStock, &$accS) {
            $pct = round(($row['total'] / $totalStock) * 100, 1);
            $accS += $pct;
            $class = $accS <= 80 ? 'A' : ($accS <= 95 ? 'B' : 'C');

            return array_merge($row, ['share_pct' => $pct, 'class' => $class]);
        })->all();

        return ['customers' => $customersAbc, 'stock' => $stockAbc];
    }
}
