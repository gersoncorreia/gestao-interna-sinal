<?php

namespace App\Livewire\Projects;

use App\Models\Customer;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Services\AuditService;
use App\Services\CodeGeneratorService;
use App\Services\ProjectImportService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public ?int $selectedProjectId = null;
    public bool $showCreateModal = false;
    public ?int $customer_id = null;
    public string $name = '';
    public string $contract_number = '';

    // Importador XLSX / CSV (Seção 109.3)
    public $importFile = null;
    public string $importRevision = 'R1';
    public ?array $lastImportSummary = null;

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('projects.view')) {
            abort(403, 'Sem permissão para acessar obras e projetos de sinalização.');
        }

        $first = Project::where('company_id', Auth::user()->company_id)->latest()->first();
        $this->selectedProjectId = $first?->id;
    }

    public function selectProject(int $id): void
    {
        $this->selectedProjectId = $id;
        $this->lastImportSummary = null;
    }

    public function createProject(CodeGeneratorService $codes, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('projects.create')) {
            abort(403);
        }

        $this->validate([
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string|min:3|max:180',
        ]);

        $project = Project::create([
            'company_id' => Auth::user()->company_id,
            'branch_id' => Auth::user()->branch_id,
            'customer_id' => $this->customer_id,
            'code' => $codes->nextCode('projects', 'OBR'),
            'name' => $this->name,
            'contract_number' => $this->contract_number ?: null,
            'current_revision' => 'R0',
            'status' => 'in_conference',
            'created_by' => Auth::id(),
        ]);

        $audit->log('project.created', 'projects', 'create', $project, null, $project->only(['code', 'name']));
        $this->reset(['showCreateModal', 'name', 'contract_number']);
        $this->selectedProjectId = $project->id;
        session()->flash('success', "Obra {$project->code} criada.");
    }

    public function runBatchImport(ProjectImportService $importer): void
    {
        if (!Auth::user()->hasPermission('projects.create')) {
            abort(403);
        }

        $this->validate([
            'selectedProjectId' => 'required|exists:projects,id',
            'importFile' => 'required|file|mimes:csv,txt,xlsx,xls|max:10240',
            'importRevision' => 'required|string|max:20',
        ]);

        $project = Project::where('company_id', Auth::user()->company_id)->findOrFail($this->selectedProjectId);
        $import = $importer->importFile(
            $project,
            $this->importFile->getRealPath(),
            $this->importFile->getClientOriginalName(),
            $this->importRevision,
            Auth::user()
        );

        $this->lastImportSummary = [
            'filename' => $import->original_filename,
            'total_rows' => $import->total_rows,
            'linked' => $import->linked_count,
            'pending' => $import->pending_count,
            'divergent' => $import->divergent_count,
            'skipped' => $import->duplicated_skipped,
        ];

        $this->importFile = null;
        session()->flash('success', "Importação concluída: {$import->linked_count} vinculado(s), {$import->pending_count} pendente(s), {$import->divergent_count} divergente(s), {$import->duplicated_skipped} duplicado(s) ignorado(s).");
    }

    public function render()
    {
        $user = Auth::user();
        $projects = Project::where('company_id', $user->company_id)
            ->with(['customer', 'stretches'])
            ->withCount('items')
            ->latest()
            ->get();

        $selected = $this->selectedProjectId
            ? Project::where('company_id', $user->company_id)
                ->with(['customer', 'stretches.points', 'items.stretch', 'items.point', 'items.binding.asset'])
                ->find($this->selectedProjectId)
            : $projects->first();

        $totalsByUf = $selected
            ? $selected->items->groupBy(fn (ProjectItem $i) => $i->stretch?->uf ?? 'N/D')->map(fn ($grp) => [
                'placas' => $grp->sum('quantity'),
                'faces' => $grp->sum(fn ($i) => $i->quantity * $i->faces),
                'area_m2' => round($grp->sum(fn ($i) => (float) $i->area_m2 * $i->quantity), 2),
                'produzidas' => $grp->sum('qty_produced'),
                'implantadas' => $grp->sum('qty_installed'),
            ])
            : collect();

        return view('livewire.projects.index', [
            'projects' => $projects,
            'selected' => $selected,
            'totalsByUf' => $totalsByUf,
            'customers' => Customer::where('company_id', $user->company_id)->orderBy('legal_name')->get(),
        ]);
    }
}
