<?php

namespace App\Services;

use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\ProductionOrder;
use App\Models\PurchaseOrder;
use App\Models\User;
use App\Models\WasteRecord;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    /**
     * Seção 32 — Reserva automática de insumos para OP (com pessimistic locking).
     */
    public function reserveForOp(InventoryItem $item, float $qty, ProductionOrder $op, User $actor): InventoryMovement
    {
        if ($qty <= 0) {
            throw new InvalidArgumentException('Quantidade de reserva deve ser maior que zero.');
        }

        return DB::transaction(function () use ($item, $qty, $op, $actor) {
            $locked = InventoryItem::where('id', $item->id)->lockForUpdate()->firstOrFail();
            if ($locked->availableQty() < $qty) {
                throw new InvalidArgumentException("Saldo disponível insuficiente para '{$locked->name}' (disponível: {$locked->availableQty()} {$locked->unit}).");
            }

            $locked->increment('qty_reserved', $qty);
            $locked->refresh();

            $mov = InventoryMovement::create([
                'company_id' => $locked->company_id,
                'inventory_item_id' => $locked->id,
                'production_order_id' => $op->id,
                'type' => 'reserva',
                'quantity' => $qty,
                'balance_after' => $locked->availableQty(),
                'reason' => "Reserva automática para {$op->code}",
                'user_id' => $actor->id,
                'created_at' => now(),
            ]);

            $this->audit->log('inventory.reserved', 'inventory', 'reserve', $locked, null, ['op' => $op->code, 'qty' => $qty], null, null, $actor);

            return $mov;
        });
    }

    public function recordMovement(InventoryItem $item, string $type, float $qty, string $reason, User $actor, ?int $opId = null): InventoryMovement
    {
        return DB::transaction(function () use ($item, $type, $qty, $reason, $actor, $opId) {
            $locked = InventoryItem::where('id', $item->id)->lockForUpdate()->firstOrFail();

            if (in_array($type, ['entrada', 'devolucao'], true)) {
                $locked->qty_on_hand = (float) $locked->qty_on_hand + $qty;
            } elseif (in_array($type, ['saida', 'consumo', 'perda'], true)) {
                $locked->qty_on_hand = max(0, (float) $locked->qty_on_hand - $qty);
                if ($type === 'consumo' && (float) $locked->qty_reserved > 0) {
                    $locked->qty_reserved = max(0, (float) $locked->qty_reserved - $qty);
                }
            } elseif ($type === 'ajuste') {
                $locked->qty_on_hand = max(0, $qty);
            }

            $locked->save();

            $mov = InventoryMovement::create([
                'company_id' => $locked->company_id,
                'inventory_item_id' => $locked->id,
                'production_order_id' => $opId,
                'type' => $type,
                'quantity' => $qty,
                'balance_after' => $locked->availableQty(),
                'reason' => $reason,
                'user_id' => $actor->id,
                'created_at' => now(),
            ]);

            if ($type === 'perda') {
                WasteRecord::create([
                    'company_id' => $locked->company_id,
                    'inventory_item_id' => $locked->id,
                    'production_order_id' => $opId,
                    'operator_id' => $actor->id,
                    'quantity' => $qty,
                    'unit' => $locked->unit,
                    'estimated_cost' => round($qty * (float) $locked->unit_cost, 2),
                    'reason' => $reason,
                    'recorded_at' => now(),
                ]);
            }

            $this->audit->log("inventory.{$type}", 'inventory', $type, $locked, null, ['qty' => $qty, 'balance' => $locked->availableQty()], null, null, $actor);

            return $mov;
        });
    }

    public function receivePurchaseOrder(PurchaseOrder $po, User $actor): void
    {
        DB::transaction(function () use ($po, $actor) {
            $po->update(['status' => 'recebido']);
            if ($po->inventoryItem) {
                $this->recordMovement($po->inventoryItem, 'entrada', (float) $po->quantity, "Recebimento {$po->code}", $actor);
            }
        });
    }
}
