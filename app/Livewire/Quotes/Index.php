<?php

namespace App\Livewire\Quotes;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\Product;
use App\Models\Quote;
use App\Services\CommercialService;
use App\Services\ReferenceResolverService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public bool $showCreateModal = false;
    public ?int $customer_id = null;
    public ?int $lead_id = null;
    public string $payment_condition = '50% entrada + 50% na entrega';
    public string $delivery_term = '10 dias úteis';
    public float $freight_amount = 0;
    public float $installation_amount = 0;
    public float $discount_amount = 0;
    public string $notes = '';

    /** @var list<array<string, mixed>> */
    public array $items = [];

    public ?int $revisingQuoteId = null;
    public float $revisionDiscount = 0;
    public string $revisionReason = '';

    public function mount(): void
    {
        if (!Auth::user()->hasPermission('quotes.view')) {
            abort(403, 'Sem permissão para acessar orçamentos e valores (Seção 110).');
        }

        $this->resetItems();

        // Se veio da conversão 1-clique do CRM, já abre o modal preenchido!
        if (request()->filled('customer_id') && Auth::user()->hasPermission('quotes.create')) {
            $this->customer_id = (int) request()->query('customer_id');
            $this->lead_id = request()->filled('lead_id') ? (int) request()->query('lead_id') : null;
            if ($this->lead_id) {
                $lead = Lead::find($this->lead_id);
                if ($lead && $lead->interest) {
                    $this->items[0]['description'] = mb_substr($lead->interest, 0, 180);
                }
            }
            $this->showCreateModal = true;
        }
    }

    public function resetItems(): void
    {
        $this->items = [[
            'product_id' => null,
            'reference_code' => 'R-1',
            'description' => '',
            'service_scope' => 'ready_sign',
            'quantity' => 10,
            'unit' => 'un',
            'material' => 'ACM 3mm + Película GT',
            'unit_cost' => 180,
            'unit_price' => 340,
            'resolved_label' => null,
        ]];
    }

    public function addItem(): void
    {
        $this->items[] = [
            'product_id' => null,
            'reference_code' => '',
            'description' => '',
            'service_scope' => 'ready_sign',
            'quantity' => 1,
            'unit' => 'un',
            'material' => '',
            'unit_cost' => 0,
            'unit_price' => 0,
            'resolved_label' => null,
        ];
    }

    public function removeItem(int $index): void
    {
        if (count($this->items) <= 1) {
            return;
        }
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function applyProduct(int $index, $productId): void
    {
        if (!$productId) {
            return;
        }
        $product = Product::where('company_id', Auth::user()->company_id)->find($productId);
        if (!$product) {
            return;
        }
        $this->items[$index]['product_id'] = $product->id;
        $this->items[$index]['description'] = $product->name;
        $this->items[$index]['material'] = $product->material ?? '';
        $this->items[$index]['unit'] = $product->unit ?? 'un';
        $this->items[$index]['unit_cost'] = (float) $product->cost_price;
        $this->items[$index]['unit_price'] = (float) $product->sale_price;
    }

    public function resolveItemCode(int $index, ReferenceResolverService $resolver): void
    {
        $code = trim((string) ($this->items[$index]['reference_code'] ?? ''));
        if ($code === '') {
            return;
        }
        $res = $resolver->resolveSignageCode([
            'company_id' => Auth::user()->company_id,
            'code' => $code,
            'customer_id' => $this->customer_id,
        ], Auth::user());

        if ($res['asset']) {
            $this->items[$index]['resolved_label'] = "✓ {$res['asset']->reference_code} ({$res['asset']->dimensions_text})";
            if (empty($this->items[$index]['description'])) {
                $this->items[$index]['description'] = $res['asset']->description;
            }
        } else {
            $this->items[$index]['resolved_label'] = "⚠ {$res['status']}";
        }
    }

    public function createQuote(CommercialService $commercial): void
    {
        $this->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:200',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $quote = $commercial->createQuote(
            [
                'customer_id' => $this->customer_id,
                'lead_id' => $this->lead_id,
                'payment_condition' => $this->payment_condition,
                'delivery_term' => $this->delivery_term,
                'freight_amount' => $this->freight_amount,
                'installation_amount' => $this->installation_amount,
                'discount_amount' => $this->discount_amount,
                'notes' => $this->notes,
            ],
            $this->items,
            Auth::user()
        );

        $this->reset(['showCreateModal', 'freight_amount', 'installation_amount', 'discount_amount', 'notes', 'lead_id']);
        $this->resetItems();
        session()->flash('success', "Orçamento {$quote->code}-V1 emitido com " . $quote->items()->count() . " item(ns).");
    }

    public function openRevision(int $quoteId): void
    {
        $q = Quote::where('company_id', Auth::user()->company_id)->findOrFail($quoteId);
        $this->revisingQuoteId = $q->id;
        $this->revisionDiscount = (float) $q->discount_amount;
        $this->revisionReason = '';
    }

    public function saveRevision(CommercialService $commercial): void
    {
        $quote = Quote::where('company_id', Auth::user()->company_id)->findOrFail($this->revisingQuoteId);
        $ver = $commercial->createNewVersion($quote, $this->revisionDiscount, $this->revisionReason ?: 'Ajuste comercial', Auth::user());
        $this->revisingQuoteId = null;
        session()->flash('success', "Nova versão {$ver->code_version} salva preservando o histórico anterior.");
    }

    public function convertToOrder(int $quoteId, CommercialService $commercial)
    {
        $quote = Quote::where('company_id', Auth::user()->company_id)->findOrFail($quoteId);
        $order = $commercial->convertQuoteToOrder($quote, Auth::user());
        session()->flash('success', "Orçamento convertido no Pedido {$order->code}. Abrindo Ficha 360°...");

        return redirect()->route('orders.show', $order->id);
    }

    public function render()
    {
        $user = Auth::user();
        $quotes = Quote::where('company_id', $user->company_id)
            ->with(['customer', 'items', 'versions', 'order'])
            ->latest()
            ->get();

        // Cálculo ao vivo de margem no modal (Seção 87 — Alerta de Margem)
        $liveSubtotal = collect($this->items)->sum(fn ($i) => ((float) ($i['quantity'] ?? 0)) * ((float) ($i['unit_price'] ?? 0)));
        $liveCost = collect($this->items)->sum(fn ($i) => ((float) ($i['quantity'] ?? 0)) * ((float) ($i['unit_cost'] ?? 0)));
        $liveTotal = max(0, $liveSubtotal - (float) $this->discount_amount + (float) $this->freight_amount + (float) $this->installation_amount);
        $liveMarginPct = $liveTotal > 0 ? round((($liveTotal - $liveCost) / $liveTotal) * 100, 1) : 0;

        return view('livewire.quotes.index', [
            'quotes' => $quotes,
            'customers' => Customer::where('company_id', $user->company_id)->orderBy('legal_name')->get(),
            'products' => Product::where('company_id', $user->company_id)->where('active', true)->orderBy('name')->get(),
            'liveTotal' => $liveTotal,
            'liveMarginPct' => $liveMarginPct,
            'canCreate' => $user->hasPermission('quotes.create'),
            'canDiscount' => $user->hasPermission('quotes.discount'),
            'canApprove' => $user->hasPermission('quotes.approve'),
        ]);
    }
}
