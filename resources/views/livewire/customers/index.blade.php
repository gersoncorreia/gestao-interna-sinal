<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Cadastro 360° & Logomarcas Isoladas</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Clientes</h1>
        </div>
        @if (auth()->user()->hasPermission('customers.create'))
            <button wire:click="$set('showCreateModal', true)" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold">+ Novo Cliente</button>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Lista -->
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-3">
            <input wire:model.live="search" type="text" placeholder="Buscar cliente por nome, CNPJ ou código..." class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
            <div class="space-y-2 max-h-[540px] overflow-y-auto">
                @foreach ($customers as $c)
                    <button wire:click="selectCustomer({{ $c->id }})" class="w-full text-left p-3 rounded-lg border transition {{ $selected && $selected->id === $c->id ? 'border-primary bg-primary/10' : 'border-[var(--border-main)] bg-[var(--bg-main)] hover:border-primary/50' }}">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-[var(--text-main)]">{{ $c->displayName() }}</span>
                            <span class="text-[10px] font-mono text-[var(--text-muted)]">{{ $c->code }}</span>
                        </div>
                        <div class="text-xs text-[var(--text-muted)]">{{ $c->city }}/{{ $c->uf }} · {{ $c->orders_count }} pedido(s) · {{ $c->projects_count }} obra(s)</div>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Ficha 360 -->
        <div class="lg:col-span-2 bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-5">
            @if ($selected)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[var(--border-main)] pb-4">
                    <div>
                        <span class="text-xs font-mono text-primary">{{ $selected->code }}</span>
                        <h2 class="text-xl font-black text-[var(--text-main)]">{{ $selected->legal_name }}</h2>
                        <p class="text-xs text-[var(--text-muted)]">{{ $selected->document ?: 'Sem CNPJ/CPF' }} · {{ $selected->city }}/{{ $selected->uf }} · {{ $selected->whatsapp }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-primary/15 text-primary text-xs font-bold">{{ $selected->segment ?: 'Geral' }}</span>
                </div>

                <!-- Logomarcas Autorizadas (Seção 108.1 e Teste 1 da Seção 111) -->
                <div>
                    <h3 class="text-xs font-black uppercase tracking-wider text-primary mb-2">Logomarcas Autorizadas (Exclusivas deste Cliente)</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @forelse ($customerLogos as $logo)
                            <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] flex items-center gap-3">
                                <div class="w-12 h-12 rounded bg-primary/15 flex items-center justify-center text-primary font-black text-xs">LOGO</div>
                                <div class="text-xs">
                                    <div class="font-bold text-[var(--text-main)]">{{ $logo->description ?: $logo->original_name }}</div>
                                    <div class="text-[var(--text-muted)]">Código: <code>{{ $logo->reference_code }}</code> · Variante: {{ $logo->logo_variant ?: 'padrão' }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-xs text-[var(--text-muted)] col-span-full">Nenhuma logomarca vinculada exclusivamente a este cliente.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Obras & Pedidos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)]">
                        <div class="text-xs font-bold uppercase text-[var(--text-muted)] mb-2">Obras / Projetos ({{ $selected->projects->count() }})</div>
                        @forelse ($selected->projects as $proj)
                            <div class="text-xs py-1 border-b border-[var(--border-main)]/50 last:border-0">
                                <strong class="text-[var(--text-main)]">{{ $proj->code }}</strong> — {{ $proj->name }}
                            </div>
                        @empty
                            <div class="text-xs text-[var(--text-muted)]">Sem obras cadastradas.</div>
                        @endforelse
                    </div>
                    <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)]">
                        <div class="text-xs font-bold uppercase text-[var(--text-muted)] mb-2">Pedidos ({{ $selected->orders->count() }})</div>
                        @forelse ($selected->orders as $ord)
                            <div class="text-xs py-1 border-b border-[var(--border-main)]/50 last:border-0 flex justify-between">
                                <strong class="text-[var(--text-main)]">{{ $ord->code }}</strong>
                                <span>R$ {{ number_format((float) $ord->total_amount, 2, ',', '.') }}</span>
                            </div>
                        @empty
                            <div class="text-xs text-[var(--text-muted)]">Sem pedidos.</div>
                        @endforelse
                    </div>
                </div>
            @else
                <p class="text-sm text-[var(--text-muted)]">Selecione um cliente para visualizar a ficha 360°.</p>
            @endif
        </div>
    </div>

    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-md w-full p-6 space-y-3">
                <h3 class="font-bold text-lg text-[var(--text-main)]">Novo Cliente</h3>
                <input wire:model="legal_name" type="text" placeholder="Razão Social / Nome" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="trade_name" type="text" placeholder="Nome Fantasia" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="document" type="text" placeholder="CNPJ / CPF" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <div class="grid grid-cols-3 gap-2">
                    <input wire:model="city" type="text" placeholder="Cidade" class="col-span-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="uf" type="text" maxlength="2" placeholder="UF" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm uppercase text-[var(--text-main)]">
                </div>
                <input wire:model="whatsapp" type="text" placeholder="WhatsApp" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="segment" type="text" placeholder="Segmento (ex: Obras Rodoviárias)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('showCreateModal', false)" class="px-4 py-2 text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="createCustomer" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Salvar</button>
                </div>
            </div>
        </div>
    @endif
</div>
