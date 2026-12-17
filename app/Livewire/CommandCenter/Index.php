<?php

namespace App\Livewire\CommandCenter;

use App\Models\Order;
use App\Models\ProjectItem;
use App\Models\ServiceOrder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public function mount(): void
    {
        if (!Auth::user()->hasPermission('command_center.view')) {
            abort(403, 'Command Center restrito à Diretoria e Gerência (Seção 84 e 110).');
        }
    }

    public function render()
    {
        $companyId = Auth::user()->company_id;
        $orders = Order::where('company_id', $companyId)->with('customer')->get();
        $serviceOrders = ServiceOrder::where('company_id', $companyId)->get();

        $byUf = ProjectItem::whereHas('project', fn ($q) => $q->where('company_id', $companyId))
            ->with('stretch')
            ->get()
            ->groupBy(fn ($i) => $i->stretch?->uf ?? 'N/D')
            ->map(fn ($grp) => [
                'placas' => $grp->sum('quantity'),
                'pendentes' => $grp->sum(fn ($i) => max(0, $i->quantity - $i->qty_produced)),
            ]);

        return view('livewire.command-center.index', [
            'entradas' => $orders->whereIn('status', ['pending_review', 'awaiting_payment']),
            'preProducao' => $orders->whereIn('status', ['in_artwork', 'awaiting_client_approval', 'prepress']),
            'emProducao' => $orders->whereIn('status', ['ready_for_production', 'in_production', 'finishing']),
            'gargalos' => $orders->filter(fn ($o) => ($o->due_date && $o->due_date->isPast() && $o->status !== 'completed') || !$o->canStartProduction()),
            'saidas' => $orders->whereIn('status', ['ready_for_dispatch', 'dispatched', 'in_installation', 'completed']),
            'financeiroPrevisto' => (float) $orders->where('status', '!=', 'cancelled')->sum('total_amount'),
            'custoPrevisto' => (float) $orders->where('status', '!=', 'cancelled')->sum('total_cost'),
            'byUf' => $byUf,
            'osCount' => $serviceOrders->count(),
        ]);
    }
}
