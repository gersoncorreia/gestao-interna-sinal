<?php

namespace App\Livewire\Crm;

use App\Models\Customer;
use App\Models\Lead;
use App\Services\AuditService;
use App\Services\CodeGeneratorService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';
    public bool $showLostDrawer = false;

    // Modal de criação
    public bool $showCreateModal = false;
    public string $name = '';
    public string $company_name = '';
    public string $whatsapp = '';
    public string $email = '';
    public string $city = '';
    public string $uf = '';
    public string $interest = '';
    public ?float $estimated_value = null;

    // Modal de detalhes e edição rápida do lead selecionado
    #[Locked]
    public ?int $selectedLeadId = null;
    public string $editStage = '';
    public string $editWhatsapp = '';
    public string $editEmail = '';
    public string $editCity = '';
    public string $editUf = '';
    public ?float $editEstimatedValue = null;
    public string $editInterest = '';
    public string $editNextActivityAt = '';
    public string $editNextActivityNotes = '';
    public string $editLossReason = '';

    public function mount(): void
    {
        if (! Auth::user()->hasPermission('crm.view')) {
            abort(403, 'Acesso ao CRM negado (Seção 110).');
        }
    }

    public function createLead(AuditService $audit): void
    {
        if (! Auth::user()->hasPermission('crm.create')) {
            abort(403);
        }

        $this->validate([
            'name' => 'required|string|max:160',
            'company_name' => 'nullable|string|max:160',
            'whatsapp' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:160',
            'city' => 'nullable|string|max:100',
            'uf' => 'nullable|string|max:2',
            'estimated_value' => 'nullable|numeric|min:0',
            'interest' => 'nullable|string|max:2000',
        ]);

        $lead = Lead::create([
            'company_id' => Auth::user()->company_id,
            'owner_id' => Auth::id(),
            'stage' => 'novo_lead',
            'origin' => 'Cadastro Manual',
            'name' => $this->name,
            'company_name' => $this->company_name ?: null,
            'whatsapp' => $this->whatsapp ?: null,
            'email' => $this->email ?: null,
            'city' => $this->city ?: null,
            'uf' => $this->uf ? strtoupper($this->uf) : null,
            'interest' => $this->interest ?: null,
            'estimated_value' => $this->estimated_value,
        ]);

        $audit->log('lead.created', 'crm', 'create', $lead, null, $lead->only(['name', 'stage', 'estimated_value']));
        $this->reset(['showCreateModal', 'name', 'company_name', 'whatsapp', 'email', 'city', 'uf', 'interest', 'estimated_value']);
        session()->flash('success', 'Lead cadastrado no funil.');
    }

    public function openLeadModal(int $leadId): void
    {
        $lead = Lead::where('company_id', Auth::user()->company_id)->findOrFail($leadId);

        $this->selectedLeadId = $lead->id;
        $this->editStage = (string) $lead->stage;
        $this->editWhatsapp = (string) $lead->whatsapp;
        $this->editEmail = (string) $lead->email;
        $this->editCity = (string) $lead->city;
        $this->editUf = (string) $lead->uf;
        $this->editEstimatedValue = $lead->estimated_value !== null ? (float) $lead->estimated_value : null;
        $this->editInterest = (string) $lead->interest;
        $this->editNextActivityAt = $lead->next_activity_at ? $lead->next_activity_at->format('Y-m-d\TH:i') : '';
        $this->editNextActivityNotes = (string) $lead->next_activity_notes;
        $this->editLossReason = (string) $lead->loss_reason;
    }

    public function closeLeadModal(): void
    {
        $this->selectedLeadId = null;
    }

    public function updateSelectedLead(AuditService $audit): void
    {
        if (! Auth::user()->hasPermission('crm.edit')) {
            abort(403);
        }

        if (! $this->selectedLeadId) {
            return;
        }

        $this->validate([
            'editStage' => 'required|string',
            'editWhatsapp' => 'nullable|string|max:40',
            'editEmail' => 'nullable|email|max:160',
            'editCity' => 'nullable|string|max:100',
            'editUf' => 'nullable|string|max:2',
            'editEstimatedValue' => 'nullable|numeric|min:0',
            'editInterest' => 'nullable|string|max:2000',
            'editNextActivityAt' => 'nullable|date',
            'editNextActivityNotes' => 'nullable|string|max:500',
            'editLossReason' => 'nullable|string|max:500',
        ]);

        if (! array_key_exists($this->editStage, Lead::STAGES)) {
            return;
        }

        $lead = Lead::where('company_id', Auth::user()->company_id)->findOrFail($this->selectedLeadId);
        $old = $lead->only(['stage', 'estimated_value', 'interest']);

        $lead->update([
            'stage' => $this->editStage,
            'whatsapp' => trim($this->editWhatsapp) ?: null,
            'email' => trim($this->editEmail) ?: null,
            'city' => trim($this->editCity) ?: null,
            'uf' => trim($this->editUf) ? strtoupper(trim($this->editUf)) : null,
            'estimated_value' => $this->editEstimatedValue,
            'interest' => trim($this->editInterest) ?: null,
            'next_activity_at' => $this->editNextActivityAt ?: null,
            'next_activity_notes' => trim($this->editNextActivityNotes) ?: null,
            'loss_reason' => $this->editStage === 'perdido' ? (trim($this->editLossReason) ?: null) : null,
            'last_contact_at' => now(),
        ]);

        $audit->log('lead.updated', 'crm', 'update', $lead, $old, $lead->only(['stage', 'estimated_value', 'interest']));
        session()->flash('success', "Oportunidade \"{$lead->name}\" atualizada com sucesso.");
        $this->selectedLeadId = null;
    }

    public function moveStage(int $leadId, string $stage, AuditService $audit): void
    {
        if (! Auth::user()->hasPermission('crm.edit')) {
            abort(403);
        }
        if (! array_key_exists($stage, Lead::STAGES)) {
            return;
        }
        $lead = Lead::where('company_id', Auth::user()->company_id)->findOrFail($leadId);
        $old = $lead->stage;
        $lead->update(['stage' => $stage, 'last_contact_at' => now()]);
        $audit->log('lead.stage_changed', 'crm', 'move_stage', $lead, ['stage' => $old], ['stage' => $stage]);

        if ($this->selectedLeadId === $leadId) {
            $this->editStage = $stage;
        }
    }

    /**
     * Costura de 1 clique: Lead -> Cliente -> Orçamento sem redigitação.
     */
    public function convertLeadToQuote(int $leadId, CodeGeneratorService $codes, AuditService $audit)
    {
        if (! Auth::user()->hasPermission('customers.create') || ! Auth::user()->hasPermission('quotes.create')) {
            abort(403, 'Sem permissão para converter lead em cliente e orçamento.');
        }

        $lead = Lead::where('company_id', Auth::user()->company_id)->findOrFail($leadId);

        $customer = $lead->customer;
        if (! $customer) {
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
        $query = Lead::where('company_id', Auth::user()->company_id)
            ->with(['customer', 'owner'])
            ->latest();

        $term = trim($this->search);
        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('company_name', 'like', "%{$term}%")
                    ->orWhere('uf', 'like', "%{$term}%")
                    ->orWhere('origin', 'like', "%{$term}%");
            });
        }

        $allLeads = $query->get();
        $leadsByStage = $allLeads->groupBy('stage');

        // 8 etapas ativas em grade 4x2 + etapa Perdido em gaveta inferior
        $activeStages = collect(Lead::STAGES)->except('perdido')->all();
        $lostLeads = $leadsByStage->get('perdido', collect());

        $selectedLead = $this->selectedLeadId
            ? Lead::where('company_id', Auth::user()->company_id)->with(['customer', 'owner'])->find($this->selectedLeadId)
            : null;

        $openLeads = $allLeads->whereNotIn('stage', ['ganho', 'perdido']);
        $wonLeads = $allLeads->where('stage', 'ganho');

        return view('livewire.crm.index', [
            'stages' => Lead::STAGES,
            'activeStages' => $activeStages,
            'leadsByStage' => $leadsByStage,
            'lostLeads' => $lostLeads,
            'selectedLead' => $selectedLead,
            'canEdit' => Auth::user()->hasPermission('crm.edit'),
            'canConvert' => Auth::user()->hasPermission('quotes.create') && Auth::user()->hasPermission('customers.create'),
            'metrics' => [
                'open_count' => $openLeads->count(),
                'open_value' => (float) $openLeads->sum('estimated_value'),
                'won_count' => $wonLeads->count(),
                'won_value' => (float) $wonLeads->sum('estimated_value'),
            ],
        ]);
    }
}
