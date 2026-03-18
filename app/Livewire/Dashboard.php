<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ServiceOrder;

class Dashboard extends Component
{
    public $showModal = false;
    public $selectedOsId = null;
    public $modalMode = 'form'; // 'form' or 'show'

    protected $listeners = [
        'os-saved' => 'handleOsSaved',
        'close-modal' => 'closeModal',
        'open-create-modal' => 'openCreateModal'
    ];

    public function handleOsSaved($message)
    {
        $this->closeModal();
        session()->flash('success', $message);
    }

    public function openCreateModal()
    {
        $this->modalMode = 'form';
        $this->selectedOsId = null;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $this->modalMode = 'form';
        $this->selectedOsId = $id;
        $this->showModal = true;
    }

    public function openShowModal($id)
    {
        $this->modalMode = 'show';
        $this->selectedOsId = $id;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedOsId = null;
        $this->modalMode = 'form';
    }

    public function render()
    {
        $stats = [
            'total' => ServiceOrder::count(),
            'pending_art' => ServiceOrder::where('status', 'Aguardando Aprovação da Arte')->count(),
            'in_production' => ServiceOrder::where('status', 'Em Produção')->count(),
            'pending_management' => ServiceOrder::where('status', 'Aguardando Aprovação da Gerência')->count(),
            'completed' => ServiceOrder::where('status', 'Concluída')->count(),
        ];

        $recentOs = ServiceOrder::with('creator', 'serviceType')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard', [
            'stats' => $stats,
            'recentOs' => $recentOs,
        ]);
    }
}
