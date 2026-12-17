<?php

namespace App\Livewire\Pcp;

use App\Models\Machine;
use App\Models\Mockup;
use App\Models\PrepressChecklist;
use App\Models\ProductionOrder;
use App\Models\User;
use App\Services\ProductionService;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $activeTab = 'kanban'; // kanban, maquinas, preimpressao, calculadora

    // Nova OP
    public string $opTitle = '';
    public ?int $opMachineId = null;
    public float $opAreaM2 = 12;

    // Calculadora de Chapa (Seção 10)
    public float $sheetW = 5000;
    public float $sheetH = 1500;
    public float $pieceW = 800;
    public float $pieceH = 800;
    public ?array $calcResult = null;

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('orders.view_operational')) {
            abort(403, 'Sem permissão para acessar PCP e Máquinas.');
        }
    }

    public function createOp(ProductionService $prod): void
    {
        $this->validate(['opTitle' => 'required|string|min:3|max:160']);
        $op = $prod->createProductionOrder([
            'title' => $this->opTitle,
            'machine_id' => $this->opMachineId ?: null,
            'planned_area_m2' => $this->opAreaM2,
        ], Auth::user());

        $this->reset(['opTitle']);
        session()->flash('success', "Ordem de Produção {$op->code} criada (tempo previsto: {$op->planned_minutes} min).");
    }

    public function moveStage(int $opId, string $stage, ProductionService $prod): void
    {
        $op = ProductionOrder::where('company_id', Auth::user()->company_id)->findOrFail($opId);
        try {
            $prod->movePcpStage($op, $stage, Auth::user());
            session()->flash('success', "OP {$op->code} movida para {$stage}.");
        } catch (InvalidArgumentException $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function approvePrepress(int $mockupId, ProductionService $prod): void
    {
        $mockup = Mockup::where('company_id', Auth::user()->company_id)->findOrFail($mockupId);
        $items = array_map(fn () => true, PrepressChecklist::DEFAULT_ITEMS);
        $prod->savePrepressChecklist($mockup, $items, true, 'Checklist completo conferido.', Auth::user());
        session()->flash('success', "Pré-impressão de {$mockup->code} liberada para produção.");
    }

    public function calculateSheet(ProductionService $prod): void
    {
        $this->calcResult = $prod->calculateSheetOptimization($this->sheetW, $this->sheetH, $this->pieceW, $this->pieceH);
    }

    public function render()
    {
        $companyId = Auth::user()->company_id;

        return view('livewire.pcp.index', [
            'stages' => ProductionOrder::PCP_STAGES,
            'opsByStage' => ProductionOrder::where('company_id', $companyId)->with(['machine', 'assignee'])->latest()->get()->groupBy('pcp_stage'),
            'machines' => Machine::where('company_id', $companyId)->withCount('productionOrders')->get(),
            'mockups' => Mockup::where('company_id', $companyId)->with('versions')->latest()->get(),
        ]);
    }
}
