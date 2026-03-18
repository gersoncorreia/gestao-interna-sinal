<?php

namespace App\Livewire\ServiceOrders;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ServiceOrder;
use App\Models\OsAttachment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class Show extends Component
{
    use WithFileUploads;

    public ServiceOrder $os;
    public $isModal = false;
    public $newAttachments = [];

    public function mount($id, $isModal = false)
    {
        $this->loadOs($id);
        $this->isModal = $isModal;
    }

    public function loadOs($id)
    {
        $this->os = ServiceOrder::with(['creator', 'serviceType', 'history.user', 'attachments.uploader'])->findOrFail($id);
    }

    public function download($attachmentId)
    {
        $attachment = OsAttachment::findOrFail($attachmentId);

        if (!Storage::disk('public')->exists($attachment->file_path)) {
            session()->flash('error', 'Arquivo não encontrado no servidor.');
            return;
        }

        return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
    }

    public function updatedNewAttachments()
    {
        $this->validate([
            'newAttachments.*' => 'file|max:10240',
        ]);

        foreach ($this->newAttachments as $file) {
            $path = $file->store('os_attachments', 'public');

            $this->os->attachments()->create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getMimeType(),
                'uploader_id' => Auth::id(),
            ]);
        }

        $this->os->history()->create([
            'user_id' => Auth::id(),
            'action_type' => 'Anexo',
            'notes' => 'Novos arquivos anexados à ordem de serviço.',
        ]);

        $this->newAttachments = [];
        $this->loadOs($this->os->id);
        $this->dispatch('os-updated');
    }

    public function render()
    {
        if ($this->isModal) {
            return view('livewire.service-orders.show');
        }
        return view('livewire.service-orders.show')->layout('layouts.app');
    }
}
