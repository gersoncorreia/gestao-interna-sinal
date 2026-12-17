<?php

namespace App\Livewire\Orders;

use App\Models\Order;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderAssignment;
use App\Models\ServiceType;
use App\Models\User;
use App\Services\AuditService;
use App\Services\CodeGeneratorService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $statusFilter = 'all';

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('orders.view_operational')) {
            abort(403, 'Sem permissão para acessar pedidos.');
        }
    }

    public function confirmDownPayment(int $orderId, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('financial.confirm_payment')) {
            abort(403, 'Somente o proprietário ou responsável financeiro autorizado pode confirmar pagamentos.');
        }
        $order = Order::where('company_id', Auth::user()->company_id)->findOrFail($orderId);
        $order->update(['down_payment_confirmed' => true]);
        $audit->log('order.payment_confirmed', 'financial', 'confirm_payment', $order, ['down_payment_confirmed' => false], ['down_payment_confirmed' => true]);
        session()->flash('success', "Entrada do pedido {$order->code} confirmada.");
    }

    public function approveArtworkFlag(int $orderId, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('orders.release_production') && !Auth::user()->hasPermission('mockups.approve_technical')) {
            abort(403);
        }
        $order = Order::where('company_id', Auth::user()->company_id)->findOrFail($orderId);
        $order->update(['artwork_approved' => true]);
        $audit->log('order.artwork_approved', 'orders', 'approve_artwork', $order, null, ['artwork_approved' => true]);
        session()->flash('success', "Arte do pedido {$order->code} marcada como aprovada.");
    }

    public function releaseToProduction(int $orderId, CodeGeneratorService $codes, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('orders.release_production')) {
            abort(403, 'Autorizar início da produção exige delegação específica.');
        }

        $order = Order::where('company_id', Auth::user()->company_id)->with('items')->findOrFail($orderId);

        // Seção 90 e Teste 13: Bloqueio automático quando faltam aprovações/pagamento
        if (!$order->canStartProduction()) {
            session()->flash('error', 'Produção bloqueada: ' . implode(' ', $order->productionBlockers()));

            return;
        }

        $order->update(['status' => 'in_production', 'next_action' => 'Em execução na produção']);

        if ($order->serviceOrders()->count() === 0) {
            $st = ServiceType::first();
            $os = ServiceOrder::create([
                'company_id' => $order->company_id,
                'code' => $codes->nextCode('service_orders', 'OS'),
                'order_id' => $order->id,
                'title' => "Execução Técnica — {$order->code}",
                'description' => $order->items->pluck('description')->implode('; '),
                'technical_instructions' => $order->technical_notes ?: 'Seguir especificações técnicas e folha de figuras.',
                'destination_summary' => trim(($order->destination_uf ?? '') . ' - ' . ($order->destination_city ?? ''), ' -'),
                'created_by' => Auth::id(),
                'service_type_id' => $st?->id ?? 1,
                'status' => 'Em Produção',
                'priority' => $order->priority,
                'qr_token' => Str::random(32),
                'due_date' => $order->due_date,
            ]);

            $prodUser = User::where('company_id', $order->company_id)->whereHas('roles', fn ($q) => $q->where('slug', 'producao'))->first();
            if ($prodUser) {
                ServiceOrderAssignment::create([
                    'service_order_id' => $os->id,
                    'user_id' => $prodUser->id,
                    'role_type' => 'production',
                    'stage_name' => 'Produção',
                    'status' => 'assigned',
                ]);
            }
        }

        $audit->log('order.released_production', 'orders', 'release_production', $order, null, ['status' => 'in_production']);
        session()->flash('success', "Pedido {$order->code} liberado para produção e OS técnica sem valores gerada.");
    }

    public function render()
    {
        $user = Auth::user();
        $orders = Order::where('company_id', $user->company_id)
            ->with(['customer', 'items', 'serviceOrders'])
            ->when($this->statusFilter !== 'all', fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->get();

        return view('livewire.orders.index', [
            'orders' => $orders,
            'statusLabels' => Order::STATUS_LABELS,
            'canSeeValues' => $user->canViewFinancialData(),
            'canConfirmPayment' => $user->hasPermission('financial.confirm_payment'),
            'canReleaseProduction' => $user->hasPermission('orders.release_production'),
        ]);
    }
}
