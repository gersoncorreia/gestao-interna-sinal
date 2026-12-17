<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Sinalização Vertical & Comunicação Visual</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Catálogo de Produtos</h1>
        </div>
        @if (auth()->user()->hasPermission('products.manage'))
            <button wire:click="$set('showCreateModal', true)" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold">+ Novo Produto</button>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    <input wire:model.live="search" type="text" placeholder="Buscar por SKU, nome ou material..." class="w-full md:w-96 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">

    <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--border-main)] text-xs uppercase text-[var(--text-muted)]">
                <tr>
                    <th class="p-4">SKU / Produto</th>
                    <th class="p-4">Material / Unidade</th>
                    @if ($canSeeFinancials)
                        <th class="p-4">Custo</th>
                        <th class="p-4">Venda</th>
                        <th class="p-4">Margem</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border-main)]">
                @foreach ($products as $p)
                    <tr>
                        <td class="p-4">
                            <div class="font-bold text-[var(--text-main)]">{{ $p->name }}</div>
                            <div class="text-xs font-mono text-[var(--text-muted)]">{{ $p->sku }} · {{ $p->category?->name }}</div>
                        </td>
                        <td class="p-4 text-xs text-[var(--text-muted)]">{{ $p->material ?: '—' }} ({{ $p->unit }})</td>
                        @if ($canSeeFinancials)
                            <td class="p-4 text-xs">R$ {{ number_format((float) $p->cost_price, 2, ',', '.') }}</td>
                            <td class="p-4 font-bold text-[var(--text-main)]">R$ {{ number_format((float) $p->sale_price, 2, ',', '.') }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-xs font-bold {{ $p->marginPct() >= 30 ? 'bg-emerald-500/15 text-emerald-400' : 'bg-amber-500/15 text-amber-400' }}">
                                    {{ number_format($p->marginPct(), 1, ',', '.') }}%
                                </span>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-md w-full p-6 space-y-3">
                <h3 class="font-bold text-lg text-[var(--text-main)]">Novo Produto</h3>
                <input wire:model="sku" type="text" placeholder="SKU (ex: SIN-ACM-003)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="name" type="text" placeholder="Nome do produto" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="material" type="text" placeholder="Material (ex: ACM 3mm + Película GT)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <div class="grid grid-cols-3 gap-2">
                    <input wire:model="cost_price" type="number" step="0.01" placeholder="Custo" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="sale_price" type="number" step="0.01" placeholder="Venda" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="min_price" type="number" step="0.01" placeholder="Mínimo" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('showCreateModal', false)" class="px-4 py-2 text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="createProduct" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Salvar</button>
                </div>
            </div>
        </div>
    @endif
</div>
