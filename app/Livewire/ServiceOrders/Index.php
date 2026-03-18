<?php

namespace App\Livewire\ServiceOrders;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ServiceOrder;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $showModal = false;
    public $selectedOsId = null;
    public $modalMode = 'form'; // 'form' or 'show'

    protected $listeners = [
        'os-saved' => 'handleOsSaved',
        'close-modal' => 'closeModal'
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

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = ServiceOrder::with(['creator', 'serviceType'])
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('id', $this->search);
            })
            ->when($this->status, function ($q) {
                $q->where('status', $this->status);
            })
            ->latest();

        return view('livewire.service-orders.index', [
            'serviceOrders' => $query->paginate(10),
        ])->layout('layouts.app');
    }
}
