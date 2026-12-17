<?php

namespace App\Livewire\Operations;

use App\Models\InventoryItem;
use App\Models\ProductionOrder;
use App\Models\PurchaseOrder;
use App\Models\Rework;
use App\Models\Supplier;
use App\Models\WasteRecord;
use App\Services\InventoryService;
use App\Services\ProductionService;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $activeTab = 'estoque'; // estoque, compras, qc, retrabalhos

    // Reserva rápida / Entrada
    public ?int $selectedItemId = null;
    public ?int $selectedOpId = null;
    public float $moveQty = 1;
    public string $moveReason = '';

    // QC
    public ?int $qcOpId = null;
    public string $qcNotes = '';
    public string $qcClassification = 'impressao';
    public float $qcLostQty = 0;

    public function mount(): void
    {
        $user = Auth::user();
        if (!$user->hasPermission('inventory.view_quantities') && !$user->hasPermission('service_orders.inspect') && !$user->hasPermission('orders.view_operational')) {
            abort(403, 'Sem permissão para acessar Operações/Estoque/Qualidade.');
        }
    }

    public function reserveStock(InventoryService $inv): void
    {
        if (!Auth::user()->hasPermission('inventory.move') && !Auth::user()->isOwner()) {
            abort(403);
        }
        $this->validate(['selectedItemId' => 'required', 'selectedOpId' => 'required', 'moveQty' => 'numeric|min:0.1']);

        $item = InventoryItem::where('company_id', Auth::user()->company_id)->findOrFail($this->selectedItemId);
        $op = ProductionOrder::where('company_id', Auth::user()->company_id)->findOrFail($this->selectedOpId);

        try {
            $inv->reserveForOp($item, $this->moveQty, $op, Auth::user());
            session()->flash('success', "Reservado {$this->moveQty} {$item->unit} de {$item->name} para {$op->code}.");
        } catch (InvalidArgumentException $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function submitQc(bool $approved, ProductionService $prod): void
    {
        if (!Auth::user()->hasPermission('service_orders.inspect')) {
            abort(403, 'Sem permissão para registrar Controle de Qualidade.');
        }
        $this->validate(['qcOpId' => 'required']);
        $op = ProductionOrder::where('company_id', Auth::user()->company_id)->findOrFail($this->qcOpId);

        $res = $prod->recordQualityCheck(
            $op,
            ['quantidade' => $approved, 'medida' => $approved, 'cor' => $approved, 'acabamento' => $approved],
            $approved,
            $this->qcNotes ?: ($approved ? 'Aprovado no QC' : 'Reprovado no QC'),
            $this->qcClassification,
            $this->qcLostQty,
            $this->qcLostQty * 120,
            Auth::user()
        );

        $this->reset(['qcNotes', 'qcLostQty']);
        session()->flash('success', $approved ? "OP {$op->code} aprovada no QC e liberada para Expedição." : "OP {$op->code} reprovada — Retrabalho #{$res['rework']->id} aberto automaticamente.");
    }

    public function receivePo(int $poId, InventoryService $inv): void
    {
        if (!Auth::user()->hasPermission('inventory.move') && !Auth::user()->isOwner()) {
            abort(403);
        }
        $po = PurchaseOrder::where('company_id', Auth::user()->company_id)->findOrFail($poId);
        $inv->receivePurchaseOrder($po, Auth::user());
        session()->flash('success', "Pedido de compra {$po->code} recebido e saldo atualizado no estoque.");
    }

    public function render()
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $canSeeCosts = $user->canViewFinancialData();

        return view('livewire.operations.index', [
            'items' => InventoryItem::where('company_id', $companyId)->orderBy('name')->get(),
            'ops' => ProductionOrder::where('company_id', $companyId)->latest()->get(),
            'suppliers' => $canSeeCosts ? Supplier::where('company_id', $companyId)->get() : collect(),
            'purchaseOrders' => $canSeeCosts ? PurchaseOrder::where('company_id', $companyId)->with('supplier')->latest()->get() : collect(),
            'reworks' => Rework::where('company_id', $companyId)->with(['productionOrder', 'operator'])->latest()->get(),
            'wastes' => WasteRecord::where('company_id', $companyId)->with('item')->latest('recorded_at')->limit(20)->get(),
            'canSeeCosts' => $canSeeCosts,
            'canInspect' => $user->hasPermission('service_orders.inspect'),
        ]);
    }
}
