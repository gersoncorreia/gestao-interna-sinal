<?php

namespace App\Livewire\ServiceOrders;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ServiceOrder;
use App\Models\OsAttachment;
use App\Models\ServiceType;
use Illuminate\Support\Facades\Auth;

class Form extends Component
{
    use WithFileUploads;

    public ?ServiceOrder $os = null;
    public $title;
    public $description;
    public $service_type_id;
    public $due_date;
    public $attachments = [];
    public $isEdit = false;

    protected $listeners = ['openCreateModal', 'openEditModal'];

    protected $rules = [
        'title' => 'required|min:5',
        'description' => 'required',
        'service_type_id' => 'required|exists:service_types,id',
        'due_date' => 'nullable|date|after:today',
        'attachments.*' => 'nullable|file|max:10240', // Max 10MB per file
    ];

    public function mount($osId = null)
    {
        if ($osId) {
            $this->loadOs($osId);
        }
    }

    public function openCreateModal()
    {
        $this->reset(['os', 'title', 'description', 'service_type_id', 'due_date', 'attachments', 'isEdit']);
        $this->resetValidation();
    }

    public function openEditModal($id)
    {
        $this->loadOs($id);
    }

    private function loadOs($id)
    {
        $this->os = ServiceOrder::findOrFail($id);
        $this->title = $this->os->title;
        $this->description = $this->os->description;
        $this->service_type_id = $this->os->service_type_id;
        $this->due_date = $this->os->due_date ? $this->os->due_date->format('Y-m-d') : null;
        $this->isEdit = true;
        $this->attachments = [];
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            $this->os->update([
                'title' => $this->title,
                'description' => $this->description,
                'service_type_id' => $this->service_type_id,
                'due_date' => $this->due_date,
            ]);

            $this->os->history()->create([
                'user_id' => Auth::id(),
                'action_type' => 'Edição',
                'notes' => 'Dados da OS atualizados via modal.',
            ]);

            $os = $this->os;
            $message = 'Ordem de Serviço atualizada com sucesso!';
        } else {
            $os = ServiceOrder::create([
                'title' => $this->title,
                'description' => $this->description,
                'service_type_id' => $this->service_type_id,
                'due_date' => $this->due_date,
                'created_by' => Auth::id(),
                'status' => 'Em Criação',
            ]);

            $os->history()->create([
                'user_id' => Auth::id(),
                'action_type' => 'Criação',
                'notes' => 'Ordem de serviço criada via modal.',
            ]);

            $message = 'Ordem de Serviço criada com sucesso!';
        }

        // Handle File Uploads
        if (!empty($this->attachments)) {
            foreach ($this->attachments as $file) {
                $path = $file->store('os_attachments', 'public');

                $os->attachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getMimeType(),
                    'uploader_id' => Auth::id(),
                ]);
            }
        }

        $this->dispatch('os-saved', $message);
        $this->reset(['os', 'title', 'description', 'service_type_id', 'due_date', 'attachments', 'isEdit']);
    }

    public function render()
    {
        return view('livewire.service-orders.form', [
            'serviceTypes' => ServiceType::all(),
        ]);
    }
}
