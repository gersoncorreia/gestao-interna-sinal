<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Seção 108 — Acervo Indexado</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Acervo de Referências & Logomarcas</h1>
            <p class="text-sm text-[var(--text-muted)]">Busque placas por código de referência (preservando zeros à esquerda) e consulte logomarcas isoladas por cliente.</p>
        </div>
        @if (auth()->user()->hasPermission('drive.bind_item'))
            <button wire:click="$set('showCreateModal', true)" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold">
                + Cadastrar Referência
            </button>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    <!-- Barra de Busca Inteligente por Código -->
    <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 grid grid-cols-1 md:grid-cols-6 gap-3">
        <input wire:model.live="searchCode" type="text" placeholder="Código (ex: R-1, R-19, 001-A18)..." class="md:col-span-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
        <select wire:model.live="categoryFilter" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
            <option value="all">Todas Categorias</option>
            <option value="signage_models">Modelos de Sinalização</option>
            <option value="logos">Logomarcas de Clientes</option>
            <option value="project_arts">Artes de Projetos</option>
        </select>
        <select wire:model.live="customerFilterId" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
            <option value="">Todos os Clientes</option>
            @foreach ($customers as $c)
                <option value="{{ $c->id }}">{{ $c->displayName() }}</option>
            @endforeach
        </select>
        <input wire:model="widthFilter" type="number" placeholder="Largura (mm)" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
        <button wire:click="runCodeLookup" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold">Resolver Código</button>
    </div>

    <!-- Resultado do Resolvedor de Código -->
    @if ($resolutionResult)
        <div class="bg-[var(--bg-card)] border border-primary/40 rounded-xl p-4 space-y-3">
            <div class="flex items-center justify-between">
                <div class="text-sm font-bold text-[var(--text-main)]">Resultado da Resolução para <code>{{ $searchCode }}</code></div>
                <span class="px-2.5 py-1 rounded text-xs font-bold uppercase bg-primary/15 text-primary">{{ $resolutionResult['status'] }}</span>
            </div>
            @foreach ($resolutionResult['divergences'] as $msg)
                <div class="text-xs text-amber-400">⚠ {{ $msg }}</div>
            @endforeach
            @if (!empty($resolutionResult['candidates']))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    @foreach ($resolutionResult['candidates'] as $cand)
                        <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs space-y-1">
                            <div class="font-bold text-[var(--text-main)]">{{ $cand['code'] }} {{ $cand['variant'] ? '— ' . $cand['variant'] : '' }}</div>
                            <div class="text-[var(--text-muted)]">{{ $cand['description'] }}</div>
                            <div>Dimensões: <strong>{{ $cand['dimensions'] ?: '—' }}</strong> · Revisão: <strong>{{ $cand['revision'] }}</strong></div>
                            <div class="text-emerald-400 font-semibold">{{ $cand['status_label'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Grade de Itens do Acervo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($assets as $asset)
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 flex flex-col justify-between gap-3">
                <div class="flex items-start gap-3">
                    <!-- Miniatura Visual Vetorial de Conferência -->
                    <div class="w-16 h-16 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] flex flex-col items-center justify-center shrink-0 text-center p-1">
                        <span class="text-xs font-black text-primary leading-tight">{{ $asset->reference_code ?: strtoupper($asset->extension) }}</span>
                        <span class="text-[9px] text-[var(--text-muted)] uppercase">{{ $asset->shape ?: $asset->category }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="font-bold text-sm text-[var(--text-main)]">{{ $asset->reference_code ?: $asset->original_name }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-[var(--bg-main)] text-[var(--text-muted)]">{{ $asset->revision }}</span>
                        </div>
                        <p class="text-xs text-[var(--text-muted)] mt-0.5 line-clamp-2">{{ $asset->description ?: $asset->original_name }}</p>
                        <div class="text-[11px] text-[var(--text-muted)] mt-1">
                            {{ $asset->dimensions_text ?: 'Sem dimensão' }}
                            @if ($asset->customer)
                                · Cliente: <strong class="text-[var(--text-main)]">{{ $asset->customer->displayName() }}</strong>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-[var(--border-main)] text-xs">
                    <span class="px-2 py-0.5 rounded font-semibold {{ $asset->availability_status === 'available' ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400' }}">
                        {{ $asset->availability_status === 'available' ? $asset->visualStatusLabel() : 'Origem indisponível' }}
                    </span>

                    <div class="flex items-center gap-2">
                        @if ($canValidateStandard && !$asset->is_reusable_standard)
                            <button wire:click="validateAsStandard({{ $asset->id }})" class="text-primary font-semibold hover:underline">Marcar Padrão</button>
                        @elseif ($asset->is_reusable_standard)
                            <span class="text-emerald-400 font-semibold">★ Padrão</span>
                        @endif
                        @if ($canOpenOrigin && $asset->drive_file_id)
                            <span class="text-[10px] font-mono text-[var(--text-muted)]" title="ID estável no Drive">{{ Str::limit($asset->drive_file_id, 14) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full p-8 text-center text-sm text-[var(--text-muted)] bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl">
                Nenhum item encontrado no acervo para os filtros informados.
            </div>
        @endforelse
    </div>

    <!-- Modal Nova Referência -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-md w-full p-6 space-y-3">
                <h3 class="font-bold text-lg text-[var(--text-main)]">Cadastrar Referência no Acervo</h3>
                <input wire:model="newCode" type="text" placeholder="Código de referência (ex: R-1, 001-A18)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="newDescription" type="text" placeholder="Descrição técnica" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <select wire:model.live="newCategory" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <option value="signage_models">Modelo de Sinalização</option>
                    <option value="logos">Logomarca de Cliente</option>
                    <option value="project_arts">Arte de Projeto</option>
                </select>
                @if ($newCategory === 'logos')
                    <select wire:model="newCustomerId" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                        <option value="">Selecione o Cliente dono da logomarca</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->displayName() }}</option>
                        @endforeach
                    </select>
                @endif
                <div class="grid grid-cols-2 gap-2">
                    <input wire:model="newWidthMm" type="number" placeholder="Largura (mm)" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="newHeightMm" type="number" placeholder="Altura (mm)" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                </div>
                <input wire:model="newVariant" type="text" placeholder="Variante (opcional)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('showCreateModal', false)" class="px-4 py-2 text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="createAsset" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Salvar</button>
                </div>
            </div>
        </div>
    @endif
</div>
