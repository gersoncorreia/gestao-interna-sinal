<?php

namespace App\Livewire\MediaLibrary;

use App\Models\Customer;
use App\Models\MediaAsset;
use App\Services\AuditService;
use App\Services\ReferenceResolverService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $searchCode = '';
    public string $categoryFilter = 'all';
    public ?int $customerFilterId = null;
    public ?string $widthFilter = null;
    public ?string $heightFilter = null;

    public ?array $resolutionResult = null;

    // Cadastro manual / teste local de referência no acervo
    public bool $showCreateModal = false;
    public string $newCode = '';
    public string $newDescription = '';
    public string $newCategory = 'signage_models';
    public string $newVariant = '';
    public string $newDimensions = '';
    public ?float $newWidthMm = null;
    public ?float $newHeightMm = null;
    public ?int $newCustomerId = null;
    public string $newLogoVariant = 'colorida';

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('drive.view_preview')) {
            abort(403, 'Sem permissão para consultar o acervo de referências.');
        }
    }

    public function runCodeLookup(ReferenceResolverService $resolver): void
    {
        if (trim($this->searchCode) === '') {
            $this->resolutionResult = null;

            return;
        }

        $res = $resolver->resolveSignageCode([
            'company_id' => Auth::user()->company_id,
            'code' => $this->searchCode,
            'customer_id' => $this->customerFilterId ?: null,
            'width_mm' => $this->widthFilter ? (float) $this->widthFilter : null,
            'height_mm' => $this->heightFilter ? (float) $this->heightFilter : null,
        ], Auth::user());

        $this->resolutionResult = [
            'status' => $res['status'],
            'divergences' => $res['divergences'],
            'candidates' => $res['candidates']->map(fn (MediaAsset $a) => [
                'id' => $a->id,
                'code' => $a->reference_code,
                'variant' => $a->variant,
                'revision' => $a->revision,
                'description' => $a->description,
                'dimensions' => $a->dimensions_text,
                'status_label' => $a->visualStatusLabel(),
                'availability' => $a->availability_status,
                'original_name' => $a->original_name,
            ])->all(),
        ];
    }

    public function validateAsStandard(int $assetId, AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('drive.validate_standard')) {
            abort(403, 'Sem permissão para validar padrão reutilizável.');
        }

        $asset = MediaAsset::where('company_id', Auth::user()->company_id)->findOrFail($assetId);
        $asset->update([
            'is_reusable_standard' => true,
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        $audit->log('asset.validated_standard', 'drive', 'validate_standard', $asset, null, ['is_reusable_standard' => true]);
        session()->flash('success', "Referência '{$asset->reference_code}' marcada como padrão reutilizável.");
    }

    public function createAsset(AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('drive.bind_item')) {
            abort(403);
        }

        $this->validate([
            'newCode' => 'required|string|max:80',
            'newDescription' => 'required|string|max:200',
            'newCategory' => 'required|in:logos,signage_models,project_arts,other',
        ]);

        $asset = MediaAsset::create([
            'company_id' => Auth::user()->company_id,
            'original_name' => strtoupper(str_replace(' ', '_', $this->newCode)) . '.pdf',
            'mime_type' => 'application/pdf',
            'extension' => 'pdf',
            'asset_kind' => 'reference_image',
            'category' => $this->newCategory,
            'reference_code' => trim($this->newCode),
            'normalized_code' => ReferenceResolverService::normalizeCode($this->newCode),
            'variant' => $this->newVariant ?: null,
            'revision' => 'R0',
            'description' => $this->newDescription,
            'dimensions_text' => $this->newDimensions ?: ($this->newWidthMm && $this->newHeightMm ? "{$this->newWidthMm} x {$this->newHeightMm} mm" : null),
            'width_mm' => $this->newWidthMm,
            'height_mm' => $this->newHeightMm,
            'customer_id' => $this->newCategory === 'logos' ? $this->newCustomerId : null,
            'logo_variant' => $this->newCategory === 'logos' ? $this->newLogoVariant : null,
            'availability_status' => 'available',
        ]);

        $audit->log('asset.created', 'drive', 'create', $asset, null, $asset->only(['reference_code', 'category', 'customer_id']));
        $this->reset(['showCreateModal', 'newCode', 'newDescription', 'newVariant', 'newDimensions', 'newWidthMm', 'newHeightMm']);
        session()->flash('success', 'Item adicionado ao acervo indexado.');
    }

    public function render()
    {
        $user = Auth::user();
        $query = MediaAsset::where('company_id', $user->company_id)->with(['customer', 'folder']);

        if ($this->categoryFilter !== 'all') {
            $query->where('category', $this->categoryFilter);
        }
        if ($this->customerFilterId) {
            $query->where('customer_id', $this->customerFilterId);
        }
        if (trim($this->searchCode) !== '') {
            $term = '%' . trim($this->searchCode) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('reference_code', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('original_name', 'like', $term);
            });
        }

        return view('livewire.media-library.index', [
            'assets' => $query->latest()->limit(60)->get(),
            'customers' => Customer::where('company_id', $user->company_id)->orderBy('legal_name')->get(),
            'canOpenOrigin' => $user->hasPermission('drive.open_origin'),
            'canValidateStandard' => $user->hasPermission('drive.validate_standard'),
        ]);
    }
}
