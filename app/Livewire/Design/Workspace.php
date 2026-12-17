<?php

namespace App\Livewire\Design;

use App\Models\Mockup;
use App\Models\MockupVersion;
use App\Services\AuditService;
use App\Services\AuthorizationService;
use App\Services\ContentLeakGuardService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Seções 17-20 e 83 — Estação de Trabalho do Designer (Bancada de Artes & Mockups sem valores).
 */
#[Layout('layouts.app')]
class Workspace extends Component
{
    use WithFileUploads;

    public string $statusFilter = 'all';
    public ?int $selectedMockupId = null;

    // Upload de nova versão imutável (V1, V2, V3...)
    public $mockupFile = null;
    public string $versionNotes = '';

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('mockups.view')) {
            abort(403, 'Sem permissão para acessar a bancada de artes.');
        }
    }

    public function selectMockup(int $id): void
    {
        $this->selectedMockupId = $id;
        $this->reset(['mockupFile', 'versionNotes']);
    }

    public function submitNewVersion(ContentLeakGuardService $leakGuard, AuditService $audit): void
    {
        $user = Auth::user();
        if (!$user->hasPermission('mockups.create') && !$user->isOwner()) {
            abort(403, 'Sem permissão para enviar versões de mockup.');
        }

        $this->validate([
            'selectedMockupId' => 'required|exists:mockups,id',
            'mockupFile' => 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:10240',
            'versionNotes' => 'nullable|string|max:500',
        ]);

        $mockup = Mockup::where('company_id', $user->company_id)->findOrFail($this->selectedMockupId);
        if ($user->permissionScope('mockups.view') === 'assigned' && $mockup->assigned_designer_id !== $user->id) {
            abort(403, 'Você só pode enviar versões para artes atribuídas a você.');
        }

        // Varredura anti-vazamento (Seção 110.3) no nome do arquivo e nas notas
        $originalName = $this->mockupFile ? $this->mockupFile->getClientOriginalName() : '';
        $leak = $leakGuard->inspect(['arquivo' => $originalName, 'notas' => $this->versionNotes]);
        if ($leak['flagged']) {
            $mockup->update([
                'content_leak_flagged' => true,
                'content_leak_reason' => implode(' ', $leak['reasons']),
            ]);
            session()->flash('error', 'Envio bloqueado pela Seção 110.3: ' . implode(' ', $leak['reasons']));

            return;
        }

        $storedPath = $this->mockupFile ? $this->mockupFile->store('mockups', 'public') : null;
        $nextVer = ((int) $mockup->versions()->max('version_number')) + 1;

        $version = MockupVersion::create([
            'mockup_id' => $mockup->id,
            'version_number' => $nextVer,
            'version_code' => "{$mockup->code}-V{$nextVer}",
            'file_path' => $storedPath,
            'preview_path' => $storedPath,
            'status' => 'submitted',
            'created_by' => $user->id,
            'notes' => $this->versionNotes ?: 'Versão enviada para conferência/aprovação do cliente.',
        ]);

        if (!$mockup->public_token) {
            $mockup->public_token = Str::random(40);
        }
        $mockup->current_version = $nextVer;
        $mockup->status = 'awaiting_approval';
        $mockup->save();

        $audit->log('mockup.version_uploaded', 'mockups', 'create', $version, null, ['version_code' => $version->version_code, 'file' => $storedPath]);

        $this->reset(['mockupFile', 'versionNotes']);
        session()->flash('success', "Versão {$version->version_code} salva sem sobrescrever anteriores! Link de aprovação pronto.");
    }

    public function render(AuthorizationService $authz)
    {
        $user = Auth::user();
        $scope = $authz->effectiveScope($user, 'mockups.view');

        $query = Mockup::where('company_id', $user->company_id)
            ->with(['designer:id,name', 'project:id,code,name', 'serviceOrder:id,code', 'versions']);

        if ($scope === 'assigned') {
            $query->where('assigned_designer_id', $user->id);
        }
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $mockups = $query->latest()->get();
        $selected = $this->selectedMockupId
            ? $mockups->firstWhere('id', $this->selectedMockupId)
            : $mockups->first();

        if ($selected && !$this->selectedMockupId) {
            $this->selectedMockupId = $selected->id;
        }

        return view('livewire.design.workspace', [
            'mockups' => $mockups,
            'selected' => $selected,
            'canUpload' => $user->hasPermission('mockups.create') || $user->isOwner(),
        ]);
    }
}
