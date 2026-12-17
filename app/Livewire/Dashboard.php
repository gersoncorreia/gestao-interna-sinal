<?php

namespace App\Livewire;

use App\Models\AssetBinding;
use App\Models\Lead;
use App\Models\Mockup;
use App\Models\Order;
use App\Models\Project;
use App\Models\Quote;
use App\Models\ServiceOrder;
use App\Services\AuthorizationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render(AuthorizationService $authz)
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $isRestricted = $authz->isRestrictedTechnical($user);
        $canSeeFinancials = $authz->canViewFinancialData($user);

        // Tarefas / OS atribuídas ao usuário (para Produção 1, Produção 2, Designer ou qualquer membro)
        $myServiceOrders = ServiceOrder::where('company_id', $companyId)
            ->whereHas('assignments', fn ($q) => $q->where('user_id', $user->id))
            ->with(['project', 'assignments' => fn ($q) => $q->where('user_id', $user->id), 'mockups'])
            ->orderBy('due_date')
            ->get();

        $myMockups = Mockup::where('company_id', $companyId)
            ->where(function ($q) use ($user) {
                $q->where('assigned_designer_id', $user->id)
                    ->orWhereHas('serviceOrder.assignments', fn ($sq) => $sq->where('user_id', $user->id));
            })
            ->latest()
            ->get();

        // Métricas gerenciais/financeiras — NUNCA calculadas nem enviadas ao navegador para Design/Produção (Seção 110)
        $metrics = [];
        $attentionItems = [];

        if (!$isRestricted) {
            $orders = Order::where('company_id', $companyId)->get();
            $quotes = Quote::where('company_id', $companyId)->get();
            $projects = Project::where('company_id', $companyId)->with('stretches')->get();

            $metrics = [
                'orders_in_production' => $orders->where('status', 'in_production')->count(),
                'orders_total' => $orders->count(),
                'projects_count' => $projects->count(),
                'quotes_pending' => $quotes->whereIn('status', ['draft', 'sent'])->count(),
                'leads_open' => Lead::where('company_id', $companyId)->whereNotIn('stage', ['ganho', 'perdido'])->count(),
                'bindings_pending' => AssetBinding::where('company_id', $companyId)->where('status', '!=', 'vinculado')->count(),
            ];

            if ($canSeeFinancials) {
                $totalRevenue = (float) $orders->sum('total_amount');
                $totalCost = (float) $orders->sum('total_cost');
                $metrics['total_revenue'] = $totalRevenue;
                $metrics['total_cost'] = $totalCost;
                $metrics['gross_margin_pct'] = $totalRevenue > 0 ? round((($totalRevenue - $totalCost) / $totalRevenue) * 100, 1) : 0;
            }

            if ($metrics['quotes_pending'] > 0) {
                $attentionItems[] = ['label' => "{$metrics['quotes_pending']} orçamento(s) aguardando aprovação", 'route' => 'quotes.index', 'level' => 'amber'];
            }
            if ($metrics['bindings_pending'] > 0) {
                $attentionItems[] = ['label' => "{$metrics['bindings_pending']} referência(s) de placas com pendência/divergência", 'route' => 'projects.index', 'level' => 'rose'];
            }
            $blockedOrders = $orders->filter(fn (Order $o) => !$o->canStartProduction() && $o->status !== 'completed')->count();
            if ($blockedOrders > 0) {
                $attentionItems[] = ['label' => "{$blockedOrders} pedido(s) aguardando pagamento ou aprovação de arte", 'route' => 'orders.index', 'level' => 'sky'];
            }
        }

        return view('livewire.dashboard', [
            'user' => $user,
            'isRestricted' => $isRestricted,
            'canSeeFinancials' => $canSeeFinancials,
            'myServiceOrders' => $myServiceOrders,
            'myMockups' => $myMockups,
            'metrics' => $metrics,
            'attentionItems' => $attentionItems,
        ]);
    }
}
