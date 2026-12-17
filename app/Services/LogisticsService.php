<?php

namespace App\Services;

use App\Models\Installation;
use App\Models\ProjectItem;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LogisticsService
{
    public function __construct(
        private readonly CodeGeneratorService $codes,
        private readonly AuditService $audit,
    ) {
    }

    public function createShipment(array $data, User $actor): Shipment
    {
        $shipment = Shipment::create([
            'company_id' => $actor->company_id,
            'code' => $this->codes->nextCode('shipments', 'ENT'),
            'order_id' => $data['order_id'] ?? null,
            'project_id' => $data['project_id'] ?? null,
            'modality' => $data['modality'] ?? 'transportadora',
            'destination_uf' => strtoupper((string) ($data['destination_uf'] ?? 'AC')),
            'destination_city' => $data['destination_city'] ?? null,
            'destination_address' => $data['destination_address'] ?? null,
            'volumes' => (int) ($data['volumes'] ?? 1),
            'weight_kg' => $data['weight_kg'] ?? null,
            'driver_or_carrier' => $data['driver_or_carrier'] ?? null,
            'status' => 'pronto_expedicao',
            'dispatched_by' => $actor->id,
        ]);

        $this->audit->log('shipment.created', 'logistics', 'create', $shipment, null, ['code' => $shipment->code, 'uf' => $shipment->destination_uf], null, null, $actor);

        return $shipment;
    }

    public function confirmDelivery(Shipment $shipment, string $receiverName, ?string $document, ?string $signature, User $actor): Shipment
    {
        $shipment->update([
            'status' => 'entregue',
            'receiver_name' => $receiverName,
            'receiver_document' => $document,
            'signature_data' => $signature ?: 'ASSINADO-DIGITALMENTE',
            'delivered_at' => now(),
        ]);

        $this->audit->log('shipment.delivered', 'logistics', 'deliver', $shipment, null, ['receiver' => $receiverName], null, null, $actor);

        return $shipment;
    }

    /**
     * Seção 48 e 109.4 — Registro de implantação em campo (checklist Antes/Durante/Depois, medição física e aceite).
     */
    public function recordFieldInstallation(Installation $inst, array $data, User $actor): Installation
    {
        return DB::transaction(function () use ($inst, $data, $actor) {
            $status = $data['status'] ?? $inst->status;
            $qtyInstalled = isset($data['qty_installed']) ? (int) $data['qty_installed'] : $inst->qty_installed;

            $inst->update([
                'status' => $status,
                'qty_installed' => $qtyInstalled,
                'checklist_before' => (bool) ($data['checklist_before'] ?? $inst->checklist_before),
                'checklist_during' => (bool) ($data['checklist_during'] ?? $inst->checklist_during),
                'checklist_after' => (bool) ($data['checklist_after'] ?? $inst->checklist_after),
                'occurrence_notes' => $data['occurrence_notes'] ?? $inst->occurrence_notes,
                'accepted_by_name' => $data['accepted_by_name'] ?? $inst->accepted_by_name,
                'accepted_at' => $status === 'aceita' ? now() : $inst->accepted_at,
            ]);

            if ($inst->project_item_id) {
                $item = ProjectItem::find($inst->project_item_id);
                if ($item) {
                    $item->update([
                        'qty_installed' => max($item->qty_installed, $qtyInstalled),
                        'qty_accepted' => $status === 'aceita' ? $qtyInstalled : $item->qty_accepted,
                    ]);
                }
            }

            if ($inst->point) {
                $pointStatus = match ($status) {
                    'aceita' => 'accepted',
                    'concluida' => 'installed',
                    'pendencia' => 'issue',
                    default => $inst->point->status,
                };
                $inst->point->update(['status' => $pointStatus]);
            }

            $this->audit->log('installation.updated', 'logistics', 'field_update', $inst, null, ['status' => $status, 'qty_installed' => $qtyInstalled], null, null, $actor);

            return $inst;
        });
    }
}
