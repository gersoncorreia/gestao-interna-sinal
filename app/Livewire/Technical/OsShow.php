<?php

namespace App\Livewire\Technical;

use App\Models\ServiceOrder;
use App\Models\ServiceOrderAssignment;
use App\Models\WorkLog;
use App\Services\AuditService;
use App\Services\TechnicalDocumentService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Tela de Execução / Conferência da OS Técnica SEM VALORES (Seções 23, 83, 96 e 110.2).
 * Mobile-first para Produção 1, Produção 2 e Design, com cronômetro real, upload de foto, perdas e solicitação de material.
 */
#[Layout('layouts.app')]
class OsShow extends Component
{
    use WithFileUploads;

    #[Locked]
    public ServiceOrder $os;
    public string $note = '';
    public ?int $qtyProduced = null;
    public string $lossDescription = '';
    public $evidencePhoto = null;

    public function mount(int $id, TechnicalDocumentService $docs): void
    {
        $this->os = ServiceOrder::with(['order.items', 'project', 'assignments.user', 'mockups.versions', 'workLogs.user'])->findOrFail($id);
        $docs->buildTechnicalServiceOrderData($this->os, Auth::user());
    }

    public function recordAction(string $action, AuditService $audit): void
    {
        $user = Auth::user();
        if (!$user->hasPermission('service_orders.execute') && !$user->isOwner()) {
            abort(403, 'Sem permissão para apontar execução nesta OS.');
        }

        $allowed = ['start', 'pause', 'finish', 'issue', 'material_request', 'loss', 'photo'];
        if (!in_array($action, $allowed, true)) {
            return;
        }

        if ($this->evidencePhoto) {
            $this->validate(['evidencePhoto' => 'image|max:8192']);
        }

        $assignment = ServiceOrderAssignment::where('service_order_id', $this->os->id)
            ->where('user_id', $user->id)
            ->first();

        // Calcula tempo real decorrido desde o último 'start' deste operador
        $durationSeconds = null;
        if (in_array($action, ['pause', 'finish'], true)) {
            $lastStart = WorkLog::where('service_order_id', $this->os->id)
                ->where('user_id', $user->id)
                ->where('action', 'start')
                ->latest('created_at')
                ->first();
            if ($lastStart && $lastStart->created_at) {
                $durationSeconds = max(1, (int) abs(now()->diffInSeconds($lastStart->created_at)));
            }
        }

        if ($assignment) {
            $newStatus = match ($action) {
                'start' => 'in_progress',
                'pause' => 'paused',
                'finish' => 'done',
                'issue' => 'issue',
                default => $assignment->status,
            };
            $assignment->update([
                'status' => $newStatus,
                'started_at' => $action === 'start' && !$assignment->started_at ? now() : $assignment->started_at,
                'finished_at' => $action === 'finish' ? now() : $assignment->finished_at,
            ]);
        }

        $photoPath = $this->evidencePhoto ? $this->evidencePhoto->store('work_logs', 'public') : null;

        WorkLog::create([
            'service_order_id' => $this->os->id,
            'user_id' => $user->id,
            'action' => $action,
            'quantity_produced' => $this->qtyProduced,
            'loss_description' => $action === 'loss' ? ($this->lossDescription ?: $this->note) : null,
            'photo_path' => $photoPath,
            'notes' => $this->note ?: null,
            'duration_seconds' => $durationSeconds,
            'created_at' => now(),
        ]);

        $audit->log("os.worklog_{$action}", 'service_orders', $action, $this->os, null, [
            'operator_id' => $user->id,
            'qty' => $this->qtyProduced,
            'duration_seconds' => $durationSeconds,
            'has_photo' => (bool) $photoPath,
        ]);

        $this->reset(['note', 'qtyProduced', 'lossDescription', 'evidencePhoto']);
        $this->os->refresh();
        session()->flash('success', 'Apontamento individual registrado com sucesso!');
    }

    public function render(TechnicalDocumentService $docs)
    {
        $user = Auth::user();
        $docData = $docs->buildTechnicalServiceOrderData($this->os, $user);

        $myAssignment = $this->os->assignments->firstWhere('user_id', $user->id);
        $myTotalSeconds = (int) WorkLog::where('service_order_id', $this->os->id)
            ->where('user_id', $user->id)
            ->sum('duration_seconds');

        $releasedMockupVersion = $this->os->mockups
            ->flatMap->versions
            ->first(fn ($v) => in_array($v->status, ['approved', 'released'], true));

        return view('livewire.technical.os-show', [
            'doc' => $docData,
            'logs' => $this->os->workLogs()->with('user:id,name')->limit(30)->get(),
            'canExecute' => $user->hasPermission('service_orders.execute') || $user->isOwner(),
            'myAssignment' => $myAssignment,
            'myTotalSeconds' => $myTotalSeconds,
            'releasedMockupVersion' => $releasedMockupVersion,
        ]);
    }
}
