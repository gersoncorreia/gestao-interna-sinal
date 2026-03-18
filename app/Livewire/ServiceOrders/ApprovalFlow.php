<?php

namespace App\Livewire\ServiceOrders;

use Livewire\Component;
use App\Models\ServiceOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApprovalFlow extends Component
{
    public ServiceOrder $os;
    public $password = '';
    public $notes = '';

    public function approveArt()
    {
        $this->authorizeAction('Arte', 'Gerência');
        $this->validateApproval();

        $this->os->update(['status' => 'Em Produção']);
        $this->logAction('Aprovação Arte', 'Arte aprovada e liberada para produção.');

        return redirect()->route('service-orders.show', $this->os->id);
    }

    public function finishProduction()
    {
        $this->authorizeAction('Produção');
        $this->os->update(['status' => 'Aguardando Aprovação da Gerência']);
        $this->logAction('Finalização Produção', 'Produção finalizada, aguardando gerência.');

        return redirect()->route('service-orders.show', $this->os->id);
    }

    public function approveManagement()
    {
        $this->authorizeAction('Gerência');
        $this->validateApproval();

        $this->os->update(['status' => 'Concluída', 'completed_at' => now()]);
        $this->logAction('Aprovação Gerência', 'OS finalizada pela gerência.');

        return redirect()->route('service-orders.show', $this->os->id);
    }

    private function validateApproval()
    {
        $this->validate(['password' => 'required']);

        if (!Hash::check($this->password, Auth::user()->getAuthPassword())) {
            throw ValidationException::withMessages(['password' => 'Senha incorreta.']);
        }
    }

    private function authorizeAction(...$allowedProfiles)
    {
        $userProfile = Auth::user()->profile->name;
        if ($userProfile !== 'Administrador' && !in_array($userProfile, $allowedProfiles)) {
            abort(403, 'Ação não permitida para o seu perfil.');
        }
    }

    private function logAction($type, $defaultNotes)
    {
        $this->os->history()->create([
            'user_id' => Auth::id(),
            'action_type' => $type,
            'notes' => $this->notes ?: $defaultNotes,
        ]);
    }

    public function render()
    {
        return view('livewire.service-orders.approval-flow');
    }
}
