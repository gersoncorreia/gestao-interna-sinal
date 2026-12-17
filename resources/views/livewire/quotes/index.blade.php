<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Multi-Itens · Versionamento Imutável · Alerta de Margem</span>
            <h1 class="text-2xl font-display font-bold text-[var(--text-main)]">Orçamentos</h1>
        </div>
        @if ($canCreate)
            <button wire:click="$set('showCreateModal', true)" class="btn-primary text-xs">+ Novo Orçamento Multi-Itens</button>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @foreach ($quotes as $q)
            @php $alert = $q->marginAlertLevel(); @endphp
            <div class="card-v p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono font-bold text-primary">{{ $q->code }}-V{{ $q->current_version }}</span>
                        <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold uppercase bg-[var(--bg-main)] text-[var(--text-main)]">{{ $q->status }}</span>
                        <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold {{ $alert === 'healthy' ? 'bg-emerald-500/15 text-emerald-400' : ($alert === 'warning' ? 'bg-amber-500/15 text-amber-400' : 'bg-rose-500/15 text-rose-400') }}">
                            {{ $alert === 'healthy' ? '🟢' : ($alert === 'warning' ? '🟡' : '🔴') }} Margem: {{ number_format((float) $q->margin_pct, 1, ',', '.') }}%
                        </span>
                    </div>
                    <div class="text-sm font-bold text-[var(--text-main)]">{{ $q->customer?->displayName() }} · {{ $q->items->count() }} item(ns)</div>
                    <div class="text-xs text-[var(--text-muted)]">
                        Versões: {{ $q->versions->pluck('code_version')->implode(', ') }}
                        @if ($q->order)
                            · Pedido: <a href="{{ route('orders.show', $q->order->id) }}" wire:navigate class="text-emerald-400 font-bold hover:underline">{{ $q->order->code }} (Abrir Ficha 360°)</a>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="text-right">
                        <div class="text-xs text-[var(--text-muted)]">Total</div>
                        <div class="text-lg font-mono font-bold text-[var(--text-main)]">R$ {{ number_format((float) $q->total_amount, 2, ',', '.') }}</div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('quotes.pdf', $q->id) }}" class="px-3 py-1.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-semibold text-[var(--text-main)] hover:border-primary">
                            PDF
                        </a>
                        <a href="{{ route('portal.quote.show', $q->public_token) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-semibold text-primary hover:border-primary">
                            Link Cliente ↗
                        </a>
                        @if ($canDiscount && $q->status !== 'converted')
                            <button wire:click="openRevision({{ $q->id }})" class="px-3 py-1.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-semibold text-[var(--text-main)]">Nova Versão</button>
                        @endif
                        @if ($canApprove && !$q->order)
                            <button wire:click="convertToOrder({{ $q->id }})" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold">Converter em Pedido →</button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- MODAL ORÇAMENTO MULTI-ITENS -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-2xl max-w-4xl w-full p-6 space-y-4 my-8">
                <div class="flex items-center justify-between border-b border-[var(--border-main)] pb-3">
                    <h3 class="font-display font-bold text-lg text-[var(--text-main)]">Emitir Orçamento Multi-Itens</h3>
                    <div class="text-xs font-bold px-3 py-1 rounded-lg {{ $liveMarginPct >= 30 ? 'bg-emerald-500/15 text-emerald-400' : ($liveMarginPct >= 15 ? 'bg-amber-500/15 text-amber-400' : 'bg-rose-500/15 text-rose-400') }}">
                        Total: R$ {{ number_format($liveTotal, 2, ',', '.') }} · Margem: {{ $liveMarginPct }}%
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                    <select wire:model="customer_id" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                        <option value="">Selecione o cliente *</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->displayName() }} ({{ $c->code }})</option>
                        @endforeach
                    </select>
                    <input wire:model="payment_condition" type="text" placeholder="Condição de pagamento" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                    <input wire:model="delivery_term" type="text" placeholder="Prazo de entrega" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                </div>

                <!-- Lista de Itens -->
                <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                    @foreach ($items as $idx => $item)
                        <div class="p-3 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] space-y-2 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-primary">Item #{{ $idx + 1 }}</span>
                                <div class="flex items-center gap-2">
                                    <select wire:change="applyProduct({{ $idx }}, $event.target.value)" class="rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1 text-[11px]">
                                        <option value="">Puxar do Catálogo...</option>
                                        @foreach ($products as $prod)
                                            <option value="{{ $prod->id }}">{{ $prod->sku }} — {{ $prod->name }}</option>
                                        @endforeach
                                    </select>
                                    @if (count($items) > 1)
                                        <button wire:click="removeItem({{ $idx }})" class="text-rose-400 font-bold">✕</button>
                                    @endif
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-6 gap-2">
                                <div class="flex gap-1">
                                    <input wire:model="items.{{ $idx }}.reference_code" type="text" placeholder="Cód. R-1" class="w-full rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1.5">
                                    <button type="button" wire:click="resolveItemCode({{ $idx }})" title="Buscar no Acervo" class="px-2 rounded bg-primary/20 text-primary font-bold">🔍</button>
                                </div>
                                <input wire:model="items.{{ $idx }}.description" type="text" placeholder="Descrição do item *" class="md:col-span-2 rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1.5">
                                <input wire:model.live="items.{{ $idx }}.quantity" type="number" min="1" placeholder="Qtd" class="rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1.5">
                                <input wire:model.live="items.{{ $idx }}.unit_cost" type="number" step="0.01" placeholder="Custo" class="rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1.5">
                                <input wire:model.live="items.{{ $idx }}.unit_price" type="number" step="0.01" placeholder="Venda" class="rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1.5">
                            </div>
                            @if (!empty($item['resolved_label']))
                                <div class="text-[11px] text-emerald-400 font-semibold">Acervo: {{ $item['resolved_label'] }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <button type="button" wire:click="addItem" class="text-xs font-bold text-primary hover:underline">+ Adicionar outro item</button>

                <div class="grid grid-cols-3 gap-3 text-xs pt-2 border-t border-[var(--border-main)]">
                    <div><label class="text-[var(--text-muted)]">Frete (R$)</label><input wire:model.live="freight_amount" type="number" step="0.01" class="w-full mt-1 rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-2 py-1.5"></div>
                    <div><label class="text-[var(--text-muted)]">Instalação (R$)</label><input wire:model.live="installation_amount" type="number" step="0.01" class="w-full mt-1 rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-2 py-1.5"></div>
                    <div><label class="text-[var(--text-muted)]">Desconto (R$)</label><input wire:model.live="discount_amount" type="number" step="0.01" class="w-full mt-1 rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-2 py-1.5"></div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('showCreateModal', false)" class="px-4 py-2 text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="createQuote" class="btn-primary text-xs">Emitir Orçamento V1</button>
                </div>
            </div>
        </div>
    @endif

    @if ($revisingQuoteId)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-2xl max-w-md w-full p-6 space-y-3">
                <h3 class="font-bold text-lg text-[var(--text-main)]">Criar Nova Versão do Orçamento</h3>
                <input wire:model="revisionDiscount" type="number" step="0.01" placeholder="Desconto total (R$)" class="w-full rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="revisionReason" type="text" placeholder="Motivo da revisão" class="w-full rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('revisingQuoteId', null)" class="px-4 py-2 text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="saveRevision" class="btn-primary text-xs">Salvar Nova Versão</button>
                </div>
            </div>
        </div>
    @endif
</div>
