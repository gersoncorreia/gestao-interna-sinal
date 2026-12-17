<?php

namespace App\Livewire\Orders;

use App\Models\FinancialTransaction;
use App\Models\Mockup;
use App\Models\Order;
use App\Models\Project;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderAssignment;
use App\Models\ServiceType;
use App\Models\User;
use App\Services\AuditService;
use App\Services\CodeGeneratorService;
use App\Services\FinanceAndBiService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Seções 89 e 102 — Ficha 360° do Pedido (Rastreabilidade Total + Mesa de Despacho Dono/Gerente).
 */
#[Layout('layouts.app')]
class Show extends Component
{
    #[Locked]
    public Order $order;

    // Despacho de Arte/Mockup para Designer
    public ?int $designerId = null;
    public string $mockupTitle = '';
    public string $mockupBriefing = '';

    // Despacho de OS Técnica para Produção 1 / Produção 2
    public ?int $operatorId = null;
    public string $osTitle = '';
    public string $osStage = 'Impressão / Corte';
    public string $osInstructions = '';

    public function mount(int $id): void
    {
        if (!Auth::user()->hasPermission('orders.view_operational')) {
            abort(403, 'Sem permissão para acessar a ficha do pedido.');
        }

        $this->order = Order::where('company_id', Auth::user()->company_id)
            ->with(['customer', 'sourceQuote', 'items', 'serviceOrders.assignments.user', 'projects'])
            ->findOrFail($id);

        if (!$this->order->tracking_token) {
            $this->order->update(['tracking_token' => Str::random(32)]);
        }

        $this->mockupTitle = "Arte Técnica — {$this->order->code}";
        $this->osTitle = "Produção — {$this->order->code}";
    }

    public function confirmDownPayment(AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('financial.confirm_payment')) {
            abort(403, 'Somente proprietário ou financeiro autorizado pode confirmar pagamento.');
        }
        $this->order->update(['down_payment_confirmed' => true]);
        $audit->log('order.payment_confirmed', 'financial', 'confirm_payment', $this->order, null, ['down_payment_confirmed' => true]);
        session()->flash('success', 'Entrada/pagamento confirmado.');
    }

    public function generatePixCharge(FinanceAndBiService $fin): void
    {
        if (!Auth::user()->hasPermission('financial.confirm_payment')) {
            abort(403);
        }
        $tx = $fin->createTransaction([
            'type' => 'receivable',
            'order_id' => $this->order->id,
            'customer_id' => $this->order->customer_id,
            'description' => "Cobrança Pedido {$this->order->code}",
            'amount' => (float) $this->order->total_amount,
            'payment_method' => 'pix',
        ], Auth::user());

        session()->flash('success', "Cobrança PIX {$tx->code} gerada no módulo Financeiro.");
    }

    public function dispatchToDesigner(CodeGeneratorService $codes, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('orders.assign') && !Auth::user()->isOwner()) {
            abort(403);
        }

        $this->validate([
            'designerId' => 'required|exists:users,id',
            'mockupTitle' => 'required|string|min:3|max:180',
        ]);

        $mockup = Mockup::create([
            'company_id' => $this->order->company_id,
            'order_id' => $this->order->id,
            'project_id' => $this->order->projects->first()?->id,
            'code' => $codes->nextCode('mockups', 'ART'),
            'public_token' => Str::random(40),
            'title' => $this->mockupTitle,
            'status' => 'in_creation',
            'current_version' => 0,
            'assigned_designer_id' => $this->designerId,
            'technical_notes' => $this->mockupBriefing ?: ($this->order->technical_notes ?: 'Seguir briefing e especificações técnicas do pedido.'),
        ]);

        if (in_array($this->order->status, ['pending_review', 'awaiting_payment'], true)) {
            $this->order->update(['status' => 'in_artwork', 'next_action' => 'Aguardando criação de arte pelo Designer']);
        }

        $audit->log('order.dispatched_designer', 'mockups', 'assign', $mockup, null, ['designer_id' => $this->designerId, 'code' => $mockup->code]);
        $this->reset(['mockupBriefing']);
        session()->flash('success', "Tarefa de arte {$mockup->code} enviada para a bancada do Designer!");
    }

    public function dispatchToProduction(CodeGeneratorService $codes, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('service_orders.assign') && !Auth::user()->isOwner()) {
            abort(403);
        }

        if (!$this->order->canStartProduction()) {
            session()->flash('error', 'Produção bloqueada: ' . implode(' ', $this->order->productionBlockers()));

            return;
        }

        $this->validate([
            'operatorId' => 'required|exists:users,id',
            'osTitle' => 'required|string|min:3|max:180',
        ]);

        $st = ServiceType::first();
        $os = ServiceOrder::create([
            'company_id' => $this->order->company_id,
            'code' => $codes->nextCode('service_orders', 'OS'),
            'order_id' => $this->order->id,
            'project_id' => $this->order->projects->first()?->id,
            'title' => $this->osTitle,
            'description' => $this->order->items->pluck('description')->implode('; ') ?: $this->osTitle,
            'technical_instructions' => $this->osInstructions ?: ($this->order->technical_notes ?: 'Seguir especificações técnicas e mockup liberado.'),
            'destination_summary' => trim(($this->order->destination_uf ?? '') . ' - ' . ($this->order->destination_city ?? ''), ' -'),
            'created_by' => Auth::id(),
            'service_type_id' => $st?->id ?? 1,
            'status' => 'Em Produção',
            'priority' => $this->order->priority,
            'qr_token' => Str::random(32),
            'due_date' => $this->order->due_date,
        ]);

        ServiceOrderAssignment::create([
            'service_order_id' => $os->id,
            'user_id' => $this->operatorId,
            'role_type' => 'production',
            'stage_name' => $this->osStage ?: 'Produção',
            'status' => 'assigned',
        ]);

        $this->order->update(['status' => 'in_production', 'next_action' => "Em produção ({$os->code})"]);
        $audit->log('order.dispatched_production', 'service_orders', 'assign', $os, null, ['operator_id' => $this->operatorId, 'os_code' => $os->code]);

        $this->reset(['osInstructions']);
        session()->flash('success', "OS técnica sem valores {$os->code} atribuída ao operador!");
    }

    public function createLinkedProject(CodeGeneratorService $codes, AuditService $audit)
    {
        if (!Auth::user()->hasPermission('projects.create')) {
            abort(403);
        }

        $project = Project::create([
            'company_id' => $this->order->company_id,
            'branch_id' => $this->order->branch_id,
            'customer_id' => $this->order->customer_id,
            'order_id' => $this->order->id,
            'code' => $codes->nextCode('projects', 'OBR'),
            'name' => "Obra {$this->order->code} — " . ($this->order->customer?->displayName() ?? 'Cliente'),
            'current_revision' => 'R0',
            'status' => 'in_conference',
            'due_date' => $this->order->due_date,
            'created_by' => Auth::id(),
        ]);

        $audit->log('order.project_created', 'projects', 'create', $project, null, ['order_code' => $this->order->code]);

        return redirect()->route('projects.index');
    }

    public function render()
    {
        $user = Auth::user();
        $companyId = $user->company_id;

        $this->order->refresh()->load(['customer', 'sourceQuote', 'items', 'serviceOrders.assignments.user', 'projects']);

        $mockups = Mockup::where('order_id', $this->order->id)->with(['designer', 'versions'])->latest()->get();
        $transactions = $user->canViewFinancialData()
            ? FinancialTransaction::where('order_id', $this->order->id)->latest()->get()
            : collect();

        // Carga atual dos colaboradores para a Mesa de Despacho do Gerente/Dono
        $teamMembers = User::where('company_id', $companyId)
            ->where('active', true)
            ->with('roles')
            ->withCount(['serviceOrderAssignments as open_os_count' => fn ($q) => $q->whereIn('status', ['assigned', 'in_progress', 'paused', 'issue'])])
            ->get();

        $journeySteps = [
            ['label' => 'Orçamento', 'done' => (bool) $this->order->source_quote_id],
            ['label' => 'Sinal/Entrada', 'done' => !$this->order->requires_down_payment || $this->order->down_payment_confirmed],
            ['label' => 'Arte Aprovada', 'done' => !$this->order->requires_artwork_approval || $this->order->artwork_approved],
            ['label' => 'Produção (OS)', 'done' => $this->order->serviceOrders->isNotEmpty()],
            ['label' => 'Concluído', 'done' => $this->order->status === 'completed'],
        ];

        return view('livewire.orders.show', [
            'mockups' => $mockups,
            'transactions' => $transactions,
            'teamMembers' => $teamMembers,
            'journeySteps' => $journeySteps,
            'canSeeValues' => $user->canViewFinancialData(),
            'canConfirmPayment' => $user->hasPermission('financial.confirm_payment'),
            'canAssign' => $user->hasPermission('orders.assign') || $user->hasPermission('service_orders.assign') || $user->isOwner(),
        ]);
    }
}
