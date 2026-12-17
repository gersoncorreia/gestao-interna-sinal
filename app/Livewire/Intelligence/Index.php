<?php

namespace App\Livewire\Intelligence;

use App\Models\AutomationRule;
use App\Models\Complaint;
use App\Models\Customer;
use App\Models\MessageLog;
use App\Models\NpsSurvey;
use App\Services\CodeGeneratorService;
use App\Services\IntelligenceService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $activeTab = 'ia'; // ia, automacoes, whatsapp, posvenda, previsao

    public string $question = '';
    public string $answer = '';

    // Nova Automação
    public string $ruleName = '';
    public string $ruleTrigger = 'quote.stale_2d';
    public string $ruleAction = 'create_task';

    // Nova Reclamação / NPS
    public ?int $npsCustomerId = null;
    public int $npsScore = 10;
    public string $npsComment = '';
    public string $complaintTitle = '';

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('reports.operational.view')) {
            abort(403, 'Módulo de Inteligência e Automações restrito à Gestão/Diretoria (Seção 110).');
        }
    }

    public function askAi(IntelligenceService $ai): void
    {
        $this->validate(['question' => 'required|string|min:3']);
        $this->answer = $ai->askManagementAssistant($this->question, Auth::user());
    }

    public function createAutomation(): void
    {
        $this->validate(['ruleName' => 'required|string|min:3|max:140']);
        AutomationRule::create([
            'company_id' => Auth::user()->company_id,
            'name' => $this->ruleName,
            'trigger_event' => $this->ruleTrigger,
            'action_type' => $this->ruleAction,
            'active' => true,
        ]);
        $this->reset(['ruleName']);
        session()->flash('success', 'Regra de automação criada.');
    }

    public function executeAutomation(int $ruleId, IntelligenceService $ai): void
    {
        $rule = AutomationRule::where('company_id', Auth::user()->company_id)->findOrFail($ruleId);
        $ai->runRule($rule, Auth::user());
        session()->flash('success', "Automação '{$rule->name}' testada em modo seguro (fila demo).");
    }

    public function recordNps(): void
    {
        $this->validate(['npsCustomerId' => 'required|exists:customers,id', 'npsScore' => 'integer|min:0|max:10']);
        NpsSurvey::create([
            'company_id' => Auth::user()->company_id,
            'customer_id' => $this->npsCustomerId,
            'score' => $this->npsScore,
            'comment' => $this->npsComment ?: null,
            'answered_at' => now(),
        ]);
        $this->reset(['npsComment']);
        session()->flash('success', 'Avaliação NPS registrada.');
    }

    public function openComplaint(CodeGeneratorService $codes): void
    {
        $this->validate(['npsCustomerId' => 'required|exists:customers,id', 'complaintTitle' => 'required|string|min:3']);
        Complaint::create([
            'company_id' => Auth::user()->company_id,
            'protocol' => $codes->nextCode('complaints', 'REC'),
            'customer_id' => $this->npsCustomerId,
            'title' => $this->complaintTitle,
            'description' => $this->complaintTitle,
            'status' => 'aberto',
            'assigned_to' => Auth::id(),
        ]);
        $this->reset(['complaintTitle']);
        session()->flash('success', 'Protocolo de reclamação aberto.');
    }

    public function render(IntelligenceService $ai)
    {
        $companyId = Auth::user()->company_id;

        return view('livewire.intelligence.index', [
            'rules' => AutomationRule::where('company_id', $companyId)->latest()->get(),
            'messages' => MessageLog::where('company_id', $companyId)->latest('created_at')->limit(20)->get(),
            'npsList' => NpsSurvey::where('company_id', $companyId)->with('customer')->latest()->get(),
            'complaints' => Complaint::where('company_id', $companyId)->with('customer')->latest()->get(),
            'customers' => Customer::where('company_id', $companyId)->orderBy('legal_name')->get(),
            'forecast' => $ai->forecastDemand($companyId),
        ]);
    }
}
