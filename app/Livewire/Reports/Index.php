<?php

namespace App\Livewire\Reports;

use App\Models\Order;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\Quote;
use App\Models\ServiceOrder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Seção 110 — Catálogo Completo de Relatórios da Fase 1.
 * Diretoria e Gerência consultam TODOS os relatórios (inclusive financeiros com valores).
 * Design e Produção são bloqueados com 403 no servidor.
 */
#[Layout('layouts.app')]
class Index extends Component
{
    public string $activeReport = 'financial'; // financial, commercial, projects, operational

    public function mount(): void
    {
        $user = Auth::user();
        if (!$user->hasPermission('reports.financial.view') && !$user->hasPermission('reports.operational.view')) {
            abort(403, 'Acesso a relatórios restrito à Diretoria e Gerência (Seção 110).');
        }
    }

    public function render()
    {
        $user = Auth::user();
        $companyId = $user->company_id;

        $orders = Order::where('company_id', $companyId)->with('customer')->get();
        $quotes = Quote::where('company_id', $companyId)->with('customer')->get();
        $projects = Project::where('company_id', $companyId)->with(['customer', 'items.stretch'])->get();
        $serviceOrders = ServiceOrder::where('company_id', $companyId)->with(['assignments.user'])->get();

        $totalRevenue = (float) $orders->sum('total_amount');
        $totalCost = (float) $orders->sum('total_cost');
        $grossProfit = $totalRevenue - $totalCost;
        $marginPct = $totalRevenue > 0 ? round(($grossProfit / $totalRevenue) * 100, 2) : 0;

        $conversionRate = $quotes->count() > 0
            ? round(($quotes->whereIn('status', ['approved', 'converted'])->count() / $quotes->count()) * 100, 1)
            : 0;

        $byUf = ProjectItem::whereHas('project', fn ($q) => $q->where('company_id', $companyId))
            ->with('stretch')
            ->get()
            ->groupBy(fn ($i) => $i->stretch?->uf ?? 'N/D')
            ->map(fn ($grp) => [
                'placas' => $grp->sum('quantity'),
                'produzidas' => $grp->sum('qty_produced'),
                'implantadas' => $grp->sum('qty_installed'),
                'area_m2' => round($grp->sum(fn ($i) => (float) $i->area_m2 * $i->quantity), 2),
            ]);

        return view('livewire.reports.index', [
            'orders' => $orders,
            'quotes' => $quotes,
            'projects' => $projects,
            'serviceOrders' => $serviceOrders,
            'totalRevenue' => $totalRevenue,
            'totalCost' => $totalCost,
            'grossProfit' => $grossProfit,
            'marginPct' => $marginPct,
            'conversionRate' => $conversionRate,
            'byUf' => $byUf,
        ]);
    }
}
