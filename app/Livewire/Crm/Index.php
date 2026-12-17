<?php

namespace App\Livewire\Crm;

use App\Models\Customer;
use App\Models\Lead;
use App\Services\AuditService;
use App\Services\CodeGeneratorService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public bool $showCreateModal = false;
    public string $name = '';
    public string $company_name = '';
    public string $whatsapp = '';
    public string $uf = '';
    public string $interest = '';
    public ?float $estimated_value = null;

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('crm.view')) {
            abort(403, 'Acesso ao CRM negado (Seção 110).');
        }
    }

    public function createLead(AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('crm.create')) {
            abort(403);
        }

        $this->validate(['name' => 'required|string|max:160']);

        $lead = Lead::create([
            'company_id' => Auth::user()->company_id,
            'owner_id' => Auth::id(),
            'stage' => 'novo_lead',
            'origin' => 'Cadastro Manual',
            'name' => $this->name,
            'company_name' => $this->company_name ?: null,
            'whatsapp' => $this->whatsapp ?: null,
            'uf' => $this->uf ? strtoupper($this->uf) : null,
            'interest' => $this->interest ?: null,
            'estimated_value' => $this->estimated_value,
        ]);

        $audit->log('lead.created', 'crm', 'create', $lead, null, $lead->only(['name', 'stage', 'estimated_value']));
        $this->reset(['showCreateModal', 'name', 'company_name', 'whatsapp', 'uf', 'interest', 'estimated_value']);
        session()->flash('success', 'Lead cadastrado no funil.');
    }

    public function moveStage(int $leadId, string $stage, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('crm.edit')) {
            abort(403);
        }
        if (!array_key_exists($stage, Lead::STAGES)) {
            return;
        }
        $lead = Lead::where('company_id', Auth::user()->company_id)->findOrFail($leadId);
        $old = $lead->stage;
        $lead->update(['stage' => $stage, 'last_contact_at' => now()]);
        $audit->log('lead.stage_changed', 'crm', 'move_stage', $lead, ['stage' => $old], ['stage' => $stage]);
    }

    /**
     * Costura de 1 clique: Lead -> Cliente -> Orçamento sem redigitação.
     */
    public function convertLeadToQuote(int $leadId, CodeGeneratorService $codes, AuditService $audit)
    {
        if (!Auth::user()->hasPermission('customers.create') || !Auth::user()->hasPermission('quotes.create')) {
            abort(403, 'Sem permissão para converter lead em cliente e orçamento.');
        }

        $lead = Lead::where('company_id', Auth::user()->company_id)->findOrFail($leadId);

        $customer = $lead->customer;
        if (!$customer) {
            $customer = Customer::create([
                'company_id' => $lead->company_id,
                'code' => $codes->nextCode('customers', 'CLI', false),
                'person_type' => $lead->company_name ? 'pj' : 'pf',
                'legal_name' => $lead->company_name ?: $lead->name,
                'trade_name' => $lead->company_name ?: $lead->name,
                'email' => $lead->email,
                'whatsapp' => $lead->whatsapp,
                'city' => $lead->city,
                'uf' => $lead->uf,
                'seller_id' => Auth::id(),
                'notes' => $lead->interest,
            ]);

            $lead->update(['customer_id' => $customer->id]);
        }

        $lead->update(['stage' => 'orcamento', 'last_contact_at' => now()]);
        $audit->log('lead.converted_to_customer', 'crm', 'convert', $lead, null, ['customer_code' => $customer->code]);

        return redirect()->route('quotes.index', ['customer_id' => $customer->id, 'lead_id' => $lead->id]);
    }

    public function render()
    {
        $leads = Lead::where('company_id', Auth::user()->company_id)->with('customer')->latest()->get()->groupBy('stage');

        return view('livewire.crm.index', [
            'stages' => Lead::STAGES,
            'leadsByStage' => $leads,
            'canConvert' => Auth::user()->hasPermission('quotes.create'),
        ]);
    }
}
