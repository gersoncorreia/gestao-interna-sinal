<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Rastreabilidade & Travas de Produção (Seção 90)</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Pedidos de Venda</h1>
        </div>
        <select wire:model.live="statusFilter" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
            <option value="all">Todos os Status</option>
            @foreach ($statusLabels as $k => $lbl)
                <option value="{{ $k }}">{{ $lbl }}</option>
            @endforeach
        </select>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="p-3 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-400 text-sm">{{ session('error') }}</div>
    @endif

    <div class="space-y-4">
        @foreach ($orders as $order)
            @php $blockers = $order->productionBlockers(); @endphp
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-3">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono font-black text-primary">{{ $order->code }}</span>
                            <span class="px-2 py-0.5 rounded text-xs font-bold bg-primary/15 text-primary">{{ $statusLabels[$order->status] ?? $order->status }}</span>
                            @if ($order->destination_uf)
                                <span class="px-2 py-0.5 rounded text-xs bg-[var(--bg-main)] text-[var(--text-muted)]">Destino: {{ $order->destination_uf }}</span>
                            @endif
                        </div>
                        <div class="font-bold text-[var(--text-main)] mt-1">{{ $order->customer?->displayName() }}</div>
                        <div class="text-xs text-[var(--text-muted)]">Próxima ação: {{ $order->next_action ?: '—' }} · Prazo: {{ $order->due_date?->format('d/m/Y') ?? '—' }}</div>
                    </div>

                    @if ($canSeeValues)
                        <div class="text-right">
                            <div class="text-xs text-[var(--text-muted)]">Valor Total</div>
                            <div class="text-lg font-black text-[var(--text-main)]">R$ {{ number_format((float) $order->total_amount, 2, ',', '.') }}</div>
                            <div class="text-[11px] text-emerald-400">Margem {{ number_format((float) $order->margin_pct, 1, ',', '.') }}%</div>
                        </div>
                    @endif
                </div>

                @if (!empty($blockers))
                    <div class="p-3 rounded-lg bg-amber-500/10 border border-amber-500/30 text-xs text-amber-300">
                        <strong>Impeditivos de Produção (Seção 90):</strong> {{ implode(' | ', $blockers) }}
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-[var(--border-main)]">
                    <a href="{{ route('orders.show', $order->id) }}" wire:navigate class="px-3 py-1.5 rounded-lg bg-primary text-[#0B0F19] text-xs font-bold">
                        Abrir Ficha 360° & Despacho →
                    </a>
                    @if ($canConfirmPayment && !$order->down_payment_confirmed)
                        <button wire:click="confirmDownPayment({{ $order->id }})" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold">Confirmar Entrada/Sinal</button>
                    @endif
                    @if (!$order->artwork_approved && auth()->user()->hasPermission('orders.release_production'))
                        <button wire:click="approveArtworkFlag({{ $order->id }})" class="px-3 py-1.5 rounded-lg bg-sky-600 text-white text-xs font-bold">Confirmar Arte Aprovada</button>
                    @endif
                    @if ($canReleaseProduction && $order->status !== 'in_production')
                        <button wire:click="releaseToProduction({{ $order->id }})" class="px-3 py-1.5 rounded-lg bg-primary text-white text-xs font-bold">Liberar para Produção (Gerar OS sem valores)</button>
                    @endif
                    @foreach ($order->serviceOrders as $os)
                        <a href="{{ route('technical.os.show', $os->id) }}" wire:navigate class="px-3 py-1.5 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-semibold text-primary">
                            Abrir {{ $os->code ?: 'OS #' . $os->id }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
