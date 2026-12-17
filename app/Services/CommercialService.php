<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\QuoteVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class CommercialService
{
    public function __construct(
        private readonly CodeGeneratorService $codes,
        private readonly AuditService $audit,
        private readonly AuthorizationService $authz,
    ) {
    }

    public function createQuote(array $data, array $items, User $actor): Quote
    {
        if (!$this->authz->can($actor, 'quotes.create')) {
            abort(403, 'Sem permissão para criar orçamentos.');
        }

        return DB::transaction(function () use ($data, $items, $actor) {
            $code = $this->codes->nextCode('quotes', 'ORC');
            [$subtotal, $totalCost] = $this->calculateItemsTotals($items);
            $discount = (float) ($data['discount_amount'] ?? 0);
            $freight = (float) ($data['freight_amount'] ?? 0);
            $installation = (float) ($data['installation_amount'] ?? 0);
            $total = max(0, $subtotal - $discount + $freight + $installation);
            $marginPct = $total > 0 ? round((($total - $totalCost) / $total) * 100, 2) : 0;

            $quote = Quote::create([
                'company_id' => $actor->company_id,
                'branch_id' => $actor->branch_id,
                'code' => $code,
                'customer_id' => $data['customer_id'],
                'seller_id' => $actor->id,
                'current_version' => 1,
                'status' => 'draft',
                'valid_until' => $data['valid_until'] ?? now()->addDays(15),
                'payment_condition' => $data['payment_condition'] ?? '50% entrada + 50% entrega',
                'delivery_term' => $data['delivery_term'] ?? '10 dias úteis',
                'freight_amount' => $freight,
                'installation_amount' => $installation,
                'discount_amount' => $discount,
                'subtotal_amount' => $subtotal,
                'total_amount' => $total,
                'total_cost' => $totalCost,
                'margin_pct' => $marginPct,
                'public_token' => Str::random(40),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $qty = (float) ($item['quantity'] ?? 1);
                $unitPrice = (float) ($item['unit_price'] ?? 0);
                QuoteItem::create([
                    'quote_id' => $quote->id,
                    'version_number' => 1,
                    'product_id' => $item['product_id'] ?? null,
                    'reference_code' => $item['reference_code'] ?? null,
                    'description' => $item['description'],
                    'service_scope' => $item['service_scope'] ?? 'ready_sign',
                    'width_mm' => $item['width_mm'] ?? null,
                    'height_mm' => $item['height_mm'] ?? null,
                    'quantity' => $qty,
                    'unit' => $item['unit'] ?? 'un',
                    'material' => $item['material'] ?? null,
                    'unit_cost' => (float) ($item['unit_cost'] ?? 0),
                    'unit_price' => $unitPrice,
                    'total_price' => round($qty * $unitPrice, 2),
                ]);
            }

            QuoteVersion::create([
                'quote_id' => $quote->id,
                'version_number' => 1,
                'code_version' => "{$code}-V1",
                'snapshot_json' => ['items' => $items, 'payment_condition' => $quote->payment_condition],
                'subtotal_amount' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => $total,
                'created_by' => $actor->id,
                'change_reason' => 'Emissão inicial',
            ]);

            $this->audit->log('quote.created', 'quotes', 'create', $quote, null, ['code' => $code, 'total' => $total], null, null, $actor);

            return $quote;
        });
    }

    /**
     * Cria nova versão do orçamento sem nunca apagar versões anteriores (Seção 11 e Teste 11).
     */
    public function createNewVersion(Quote $quote, float $newDiscount, string $reason, User $actor): QuoteVersion
    {
        if (!$this->authz->can($actor, 'quotes.discount') && $newDiscount != (float) $quote->discount_amount) {
            abort(403, 'Sem permissão para conceder/alterar descontos.');
        }

        return DB::transaction(function () use ($quote, $newDiscount, $reason, $actor) {
            $locked = Quote::where('id', $quote->id)->lockForUpdate()->firstOrFail();
            $nextVer = $locked->current_version + 1;
            $subtotal = (float) $locked->subtotal_amount;
            $total = max(0, $subtotal - $newDiscount + (float) $locked->freight_amount + (float) $locked->installation_amount);
            $cost = (float) $locked->total_cost;
            $marginPct = $total > 0 ? round((($total - $cost) / $total) * 100, 2) : 0;

            $locked->update([
                'current_version' => $nextVer,
                'discount_amount' => $newDiscount,
                'total_amount' => $total,
                'margin_pct' => $marginPct,
                'status' => 'sent',
            ]);

            $version = QuoteVersion::create([
                'quote_id' => $locked->id,
                'version_number' => $nextVer,
                'code_version' => "{$locked->code}-V{$nextVer}",
                'snapshot_json' => [
                    'items' => $locked->items->toArray(),
                    'discount_amount' => $newDiscount,
                    'total_amount' => $total,
                ],
                'subtotal_amount' => $subtotal,
                'discount_amount' => $newDiscount,
                'total_amount' => $total,
                'created_by' => $actor->id,
                'change_reason' => $reason,
            ]);

            $this->audit->log('quote.version_created', 'quotes', 'new_version', $locked, null, ['version' => $version->code_version, 'discount' => $newDiscount], null, null, $actor);

            return $version;
        });
    }

    /**
     * Conversão idempotente de Orçamento aprovado em Pedido (Seção 15 e Teste 11 — evita duplicação por duplo clique).
     */
    public function convertQuoteToOrder(Quote $quote, User $actor): Order
    {
        if (!$this->authz->can($actor, 'quotes.approve')) {
            abort(403, 'Sem permissão para aprovar/converter orçamento.');
        }

        return DB::transaction(function () use ($quote, $actor) {
            $locked = Quote::where('id', $quote->id)->with(['items', 'customer'])->lockForUpdate()->firstOrFail();

            // Idempotência: se já existe pedido para este orçamento, retorna o existente sem duplicar
            $existing = Order::where('source_quote_id', $locked->id)->first();
            if ($existing) {
                return $existing;
            }

            if ($locked->status === 'rejected') {
                throw new InvalidArgumentException('Orçamento recusado não pode ser convertido em pedido.');
            }

            $order = Order::create([
                'company_id' => $locked->company_id,
                'branch_id' => $locked->branch_id,
                'code' => $this->codes->nextCode('orders', 'PV'),
                'source_quote_id' => $locked->id,
                'customer_id' => $locked->customer_id,
                'seller_id' => $locked->seller_id ?? $actor->id,
                'status' => 'pending_review',
                'priority' => 'normal',
                'requires_down_payment' => true,
                'down_payment_confirmed' => false,
                'requires_artwork_approval' => true,
                'artwork_approved' => false,
                'due_date' => now()->addDays(10),
                'payment_condition' => $locked->payment_condition,
                'subtotal_amount' => $locked->subtotal_amount,
                'discount_amount' => $locked->discount_amount,
                'total_amount' => $locked->total_amount,
                'total_cost' => $locked->total_cost,
                'margin_pct' => $locked->margin_pct,
                'destination_uf' => $locked->customer?->uf,
                'destination_city' => $locked->customer?->city,
                'next_action' => 'Confirmar entrada e atribuir arte/produção',
                'created_by' => $actor->id,
            ]);

            foreach ($locked->items as $qItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $qItem->product_id,
                    'reference_code' => $qItem->reference_code,
                    'description' => $qItem->description,
                    'service_scope' => $qItem->service_scope,
                    'width_mm' => $qItem->width_mm,
                    'height_mm' => $qItem->height_mm,
                    'faces' => $qItem->faces,
                    'quantity' => $qItem->quantity,
                    'unit' => $qItem->unit,
                    'material' => $qItem->material,
                    'finish' => $qItem->finish,
                    'unit_cost' => $qItem->unit_cost,
                    'unit_price' => $qItem->unit_price,
                    'total_price' => $qItem->total_price,
                    'technical_notes' => $qItem->technical_notes,
                ]);
            }

            $locked->update([
                'status' => 'converted',
                'approved_at' => $locked->approved_at ?? now(),
                'approved_by_name' => $locked->approved_by_name ?? $actor->name,
            ]);

            $this->audit->log('quote.converted_to_order', 'orders', 'convert', $order, null, ['quote_code' => $locked->code, 'order_code' => $order->code], null, null, $actor);

            return $order;
        });
    }

    private function calculateItemsTotals(array $items): array
    {
        $subtotal = 0.0;
        $totalCost = 0.0;
        foreach ($items as $item) {
            $qty = (float) ($item['quantity'] ?? 1);
            $subtotal += $qty * (float) ($item['unit_price'] ?? 0);
            $totalCost += $qty * (float) ($item['unit_cost'] ?? 0);
        }

        return [round($subtotal, 2), round($totalCost, 2)];
    }
}
