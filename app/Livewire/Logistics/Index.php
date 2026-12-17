<?php

namespace App\Livewire\Logistics;

use App\Models\Installation;
use App\Models\Project;
use App\Models\Shipment;
use App\Services\LogisticsService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public string $activeTab = 'expedicao'; // expedicao, implantacao

    // Fotos Antes / Durante / Depois na Implantação em Campo
    public ?int $photoInstId = null;
    public $photoBefore = null;
    public $photoDuring = null;
    public $photoAfter = null;
    public string $fieldOccurrence = '';

    // Nova Expedição
    public ?int $projectId = null;
    public string $modality = 'transportadora';
    public string $destinationUf = 'RO';
    public string $destinationCity = '';
    public int $volumes = 1;

    // Comprovante de Entrega
    public ?int $deliveringShipmentId = null;
    public string $receiverName = '';
    public string $receiverDocument = '';

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('orders.view_operational') && !Auth::user()->hasPermission('projects.view')) {
            abort(403, 'Sem permissão para acessar Expedição e Implantação.');
        }
    }

    public function createShipment(LogisticsService $logistics): void
    {
        $this->validate(['destinationUf' => 'required|string|size:2', 'volumes' => 'integer|min:1']);
        $ship = $logistics->createShipment([
            'project_id' => $this->projectId ?: null,
            'modality' => $this->modality,
            'destination_uf' => $this->destinationUf,
            'destination_city' => $this->destinationCity ?: null,
            'volumes' => $this->volumes,
        ], Auth::user());

        $this->reset(['destinationCity']);
        session()->flash('success', "Expedição {$ship->code} criada para {$ship->destination_uf}.");
    }

    public function confirmDelivery(int $shipmentId, LogisticsService $logistics): void
    {
        $ship = Shipment::where('company_id', Auth::user()->company_id)->findOrFail($shipmentId);
        $logistics->confirmDelivery($ship, $this->receiverName ?: 'Recebedor no Canteiro', $this->receiverDocument ?: null, 'ASSINATURA-DIGITAL-OK', Auth::user());
        $this->reset(['deliveringShipmentId', 'receiverName', 'receiverDocument']);
        session()->flash('success', "Entrega {$ship->code} comprovada e finalizada.");
    }

    public function completeInstallation(int $instId, string $status, LogisticsService $logistics): void
    {
        $inst = Installation::where('company_id', Auth::user()->company_id)->with('item')->findOrFail($instId);
        $qty = $inst->item ? $inst->item->quantity : max(1, $inst->qty_installed);
        $logistics->recordFieldInstallation($inst, [
            'status' => $status,
            'qty_installed' => $qty,
            'checklist_before' => true,
            'checklist_during' => true,
            'checklist_after' => true,
            'accepted_by_name' => $status === 'aceita' ? 'Fiscalização Obra' : null,
        ], Auth::user());

        session()->flash('success', "Ordem de Implantação {$inst->code} atualizada para '{$status}'.");
    }

    public function saveFieldPhotos(int $instId): void
    {
        $inst = Installation::where('company_id', Auth::user()->company_id)->findOrFail($instId);
        $this->validate([
            'photoBefore' => 'nullable|image|max:8192',
            'photoDuring' => 'nullable|image|max:8192',
            'photoAfter' => 'nullable|image|max:8192',
        ]);

        $updates = [];
        if ($this->photoBefore) {
            $updates['photo_before_path'] = $this->photoBefore->store('installations', 'public');
            $updates['checklist_before'] = true;
        }
        if ($this->photoDuring) {
            $updates['photo_during_path'] = $this->photoDuring->store('installations', 'public');
            $updates['checklist_during'] = true;
        }
        if ($this->photoAfter) {
            $updates['photo_after_path'] = $this->photoAfter->store('installations', 'public');
            $updates['checklist_after'] = true;
        }
        if (trim($this->fieldOccurrence) !== '') {
            $updates['occurrence_notes'] = $this->fieldOccurrence;
        }

        if (!empty($updates)) {
            $inst->update($updates);
        }

        $this->reset(['photoInstId', 'photoBefore', 'photoDuring', 'photoAfter', 'fieldOccurrence']);
        session()->flash('success', "Evidências fotográficas da implantação {$inst->code} salvas com sucesso!");
    }

    public function render()
    {
        $companyId = Auth::user()->company_id;

        return view('livewire.logistics.index', [
            'shipments' => Shipment::where('company_id', $companyId)->with('project')->latest()->get(),
            'installations' => Installation::where('company_id', $companyId)->with(['project', 'point', 'item'])->latest()->get(),
            'projects' => Project::where('company_id', $companyId)->get(),
        ]);
    }
}
