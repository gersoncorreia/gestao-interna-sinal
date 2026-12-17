<?php

namespace App\Livewire\Catalog;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\AuditService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';
    public bool $showCreateModal = false;
    public string $sku = '';
    public string $name = '';
    public string $material = '';
    public string $pricing_mode = 'm2';
    public string $unit = 'm²';
    public float $cost_price = 0;
    public float $sale_price = 0;
    public float $min_price = 0;

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('products.view')) {
            abort(403);
        }
    }

    public function createProduct(AuditService $audit): void
    {
        if (!Auth::user()->hasPermission('products.manage')) {
            abort(403);
        }

        $this->validate([
            'sku' => 'required|string|max:40|unique:products,sku',
            'name' => 'required|string|max:180',
            'cost_price' => 'numeric|min:0',
            'sale_price' => 'numeric|min:0',
        ]);

        $cat = ProductCategory::where('company_id', Auth::user()->company_id)->first();
        $product = Product::create([
            'company_id' => Auth::user()->company_id,
            'category_id' => $cat?->id,
            'sku' => strtoupper(trim($this->sku)),
            'name' => $this->name,
            'material' => $this->material ?: null,
            'pricing_mode' => $this->pricing_mode,
            'unit' => $this->unit,
            'cost_price' => $this->cost_price,
            'sale_price' => $this->sale_price,
            'min_price' => $this->min_price ?: $this->cost_price,
        ]);

        $audit->log('product.created', 'products', 'create', $product, null, $product->only(['sku', 'name', 'sale_price']));
        $this->reset(['showCreateModal', 'sku', 'name', 'material', 'cost_price', 'sale_price', 'min_price']);
        session()->flash('success', "Produto {$product->sku} adicionado ao catálogo.");
    }

    public function render()
    {
        $user = Auth::user();
        $products = Product::where('company_id', $user->company_id)
            ->with('category')
            ->when(trim($this->search) !== '', function ($q) {
                $t = '%' . trim($this->search) . '%';
                $q->where('name', 'like', $t)->orWhere('sku', 'like', $t)->orWhere('material', 'like', $t);
            })
            ->orderBy('name')
            ->get();

        return view('livewire.catalog.index', [
            'products' => $products,
            'canSeeFinancials' => $user->canViewFinancialData(),
        ]);
    }
}
