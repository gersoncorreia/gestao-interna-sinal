<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Project;
use App\Models\Quote;
use App\Models\ServiceOrder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Pesquisa Global (Ctrl+K) na Top Bar — respeita rigorosamente a Seção 110.
 */
class GlobalSearch extends Component
{
    public string $query = '';

    public function render()
    {
        $results = [];
        $term = trim($this->query);
        $user = Auth::user();

        if ($user && mb_strlen($term) >= 2) {
            $like = "%{$term}%";
            $companyId = $user->company_id;

            // OS Técnicas (Design/Produção só vêem suas atribuídas!)
            if ($user->hasPermission('service_orders.view')) {
                $scope = $user->permissionScope('service_orders.view');
                $osQuery = ServiceOrder::where('company_id', $companyId)
                    ->where(fn ($q) => $q->where('code', 'like', $like)->orWhere('title', 'like', $like));
                if ($scope === 'assigned') {
                    $osQuery->whereHas('assignments', fn ($q) => $q->where('user_id', $user->id));
                }
                foreach ($osQuery->limit(4)->get() as $os) {
                    $results[] = ['type' => 'OS Técnica', 'label' => "{$os->code} — {$os->title}", 'url' => route('technical.os.show', $os->id)];
                }
            }

            // Obras (se permitido)
            if ($user->hasPermission('projects.view')) {
                foreach (Project::where('company_id', $companyId)->where(fn ($q) => $q->where('code', 'like', $like)->orWhere('name', 'like', $like))->limit(4)->get() as $p) {
                    $results[] = ['type' => 'Obra', 'label' => "{$p->code} — {$p->name}", 'url' => route('projects.index')];
                }
            }

            // Clientes, Orçamentos e Pedidos (bloqueados para Design/Produção pela Seção 110)
            if ($user->hasPermission('customers.view_full')) {
                foreach (Customer::where('company_id', $companyId)->where(fn ($q) => $q->where('legal_name', 'like', $like)->orWhere('trade_name', 'like', $like)->orWhere('code', 'like', $like))->limit(4)->get() as $c) {
                    $results[] = ['type' => 'Cliente', 'label' => "{$c->code} — {$c->displayName()}", 'url' => route('customers.index')];
                }
            }

            if ($user->hasPermission('quotes.view')) {
                foreach (Quote::where('company_id', $companyId)->where('code', 'like', $like)->limit(4)->get() as $q) {
                    $results[] = ['type' => 'Orçamento', 'label' => "{$q->code}-V{$q->current_version}", 'url' => route('quotes.index')];
                }
            }

            if ($user->hasPermission('orders.view_operational')) {
                foreach (Order::where('company_id', $companyId)->where('code', 'like', $like)->limit(4)->get() as $o) {
                    $results[] = ['type' => 'Pedido', 'label' => "{$o->code}", 'url' => route('orders.index')];
                }
            }
        }

        return view('livewire.global-search', ['results' => $results]);
    }
}
