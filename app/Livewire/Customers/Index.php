<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Services\AuditService;
use App\Services\CodeGeneratorService;
use App\Services\ReferenceResolverService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';
    public ?int $selectedCustomerId = null;

    public bool $showCreateModal = false;
    public string $legal_name = '';
    public string $trade_name = '';
    public string $document = '';
    public string $email = '';
    public string $whatsapp = '';
    public string $city = '';
    public string $uf = '';
    public string $segment = '';

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('customers.view_full')) {
            abort(403, 'Sem permissão para acessar cadastro completo de clientes (Seção 110).');
        }
    }

    public function selectCustomer(int $id): void
    {
        $this->selectedCustomerId = $id;
    }

    public function createCustomer(CodeGeneratorService $codes, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('customers.create')) {
            abort(403);
        }

        $this->validate([
            'legal_name' => 'required|string|min:2|max:160',
            'uf' => 'nullable|string|size:2',
        ]);

        $customer = Customer::create([
            'company_id' => Auth::user()->company_id,
            'code' => $codes->nextCode('customers', 'CLI', false),
            'person_type' => 'pj',
            'legal_name' => $this->legal_name,
            'trade_name' => $this->trade_name ?: null,
            'document' => $this->document ?: null,
            'email' => $this->email ?: null,
            'whatsapp' => $this->whatsapp ?: null,
            'city' => $this->city ?: null,
            'uf' => $this->uf ? strtoupper($this->uf) : null,
            'segment' => $this->segment ?: null,
            'seller_id' => Auth::id(),
        ]);

        $audit->log('customer.created', 'customers', 'create', $customer, null, $customer->only(['code', 'legal_name']));
        $this->reset(['showCreateModal', 'legal_name', 'trade_name', 'document', 'email', 'whatsapp', 'city', 'uf', 'segment']);
        $this->selectedCustomerId = $customer->id;
        session()->flash('success', "Cliente {$customer->code} cadastrado.");
    }

    public function render(ReferenceResolverService $resolver)
    {
        $user = Auth::user();
        $customers = Customer::where('company_id', $user->company_id)
            ->when(trim($this->search) !== '', function ($q) {
                $t = '%' . trim($this->search) . '%';
                $q->where('legal_name', 'like', $t)
                    ->orWhere('trade_name', 'like', $t)
                    ->orWhere('code', 'like', $t)
                    ->orWhere('document', 'like', $t);
            })
            ->withCount(['quotes', 'orders', 'projects'])
            ->orderBy('legal_name')
            ->get();

        $selected = $this->selectedCustomerId
            ? Customer::where('company_id', $user->company_id)->with(['quotes', 'orders', 'projects'])->find($this->selectedCustomerId)
            : $customers->first();

        $customerLogos = $selected
            ? $resolver->resolveCustomerLogos($user->company_id, $selected->id)
            : collect();

        return view('livewire.customers.index', [
            'customers' => $customers,
            'selected' => $selected,
            'customerLogos' => $customerLogos,
        ]);
    }
}
