<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Seção 109 — Sinalização Vertical Interestadual</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Obras, Projetos & Importação em Lote</h1>
        </div>
        @if (auth()->user()->hasPermission('projects.create'))
            <button wire:click="$set('showCreateModal', true)" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold">+ Nova Obra / Projeto</button>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Lista de Obras -->
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-2">
            <div class="text-xs font-bold uppercase text-[var(--text-muted)] mb-2">Obras Ativas</div>
            @foreach ($projects as $p)
                <button wire:click="selectProject({{ $p->id }})" class="w-full text-left p-3 rounded-lg border transition {{ $selected && $selected->id === $p->id ? 'border-primary bg-primary/10' : 'border-[var(--border-main)] bg-[var(--bg-main)]' }}">
                    <div class="text-xs font-mono text-primary">{{ $p->code }} ({{ $p->current_revision }})</div>
                    <div class="font-bold text-sm text-[var(--text-main)]">{{ $p->name }}</div>
                    <div class="text-[11px] text-[var(--text-muted)]">{{ $p->customer?->displayName() }} · {{ $p->items_count }} item(ns)</div>
                </button>
            @endforeach
        </div>

        <!-- Detalhe da Obra -->
        <div class="lg:col-span-3 space-y-5">
            @if ($selected)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div>
                            <span class="text-xs font-mono text-primary">{{ $selected->code }} · Revisão {{ $selected->current_revision }}</span>
                            <h2 class="text-xl font-black text-[var(--text-main)]">{{ $selected->name }}</h2>
                            <p class="text-xs text-[var(--text-muted)]">Cliente: {{ $selected->customer?->displayName() }} · Contrato: {{ $selected->contract_number ?: 'Avulso' }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('documents.figure-sheet', $selected->id) }}" target="_blank" class="px-3 py-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-bold text-primary">
                                Visualizar Folha de Figuras
                            </a>
                            <a href="{{ route('documents.figure-sheet', ['project' => $selected->id, 'pdf' => 1]) }}" class="px-3 py-2 rounded-lg bg-primary text-white text-xs font-bold">
                                Baixar PDF Folha de Figuras
                            </a>
                        </div>
                    </div>

                    <!-- Totais por UF -->
                    @if ($totalsByUf->count())
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach ($totalsByUf as $uf => $tot)
                                <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs">
                                    <div class="font-black text-primary text-sm">UF: {{ $uf }}</div>
                                    <div class="mt-1 text-[var(--text-main)]">Placas: <strong>{{ $tot['placas'] }}</strong> · Faces: <strong>{{ $tot['faces'] }}</strong></div>
                                    <div class="text-[var(--text-muted)]">Área calculada: <strong>{{ $tot['area_m2'] }} m²</strong></div>
                                    <div class="text-emerald-400">Produzidas: {{ $tot['produzidas'] }} · Implantadas: {{ $tot['implantadas'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Importar Planilha XLSX / CSV em Lote -->
                    @if (auth()->user()->hasPermission('projects.create'))
                        <div class="p-4 rounded-lg bg-[var(--bg-main)] border border-dashed border-primary/50 space-y-3">
                            <div class="text-xs font-bold uppercase text-primary">Importar Projeto em Lote (XLSX ou CSV)</div>
                            <p class="text-[11px] text-[var(--text-muted)]">Colunas reconhecidas: <code>uf, municipio, trecho, ponto, codigo, variante, descricao, formato, largura_mm, altura_mm, faces, quantidade, substrato, pelicula, servico</code>. Reimportações da mesma planilha não duplicam pontos.</p>
                            <div class="flex flex-col sm:flex-row gap-2 items-center">
                                <input type="file" wire:model="importFile" accept=".csv,.xlsx,.xls" class="text-xs text-[var(--text-main)]">
                                <input type="text" wire:model="importRevision" placeholder="Rev (ex: R2)" class="w-24 rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1.5 text-xs text-[var(--text-main)]">
                                <button wire:click="runBatchImport" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Importar & Resolver Códigos</button>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Tabela de Itens e Conferência Visual -->
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[var(--border-main)] uppercase text-[var(--text-muted)]">
                            <tr>
                                <th class="p-3">UF / Ponto</th>
                                <th class="p-3">Código / Figura</th>
                                <th class="p-3">Formato / Medidas / Área</th>
                                <th class="p-3">Qtd / Faces</th>
                                <th class="p-3">Escopo Contratado</th>
                                <th class="p-3">Vínculo Acervo</th>
                                <th class="p-3">Implantação</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--border-main)]">
                            @foreach ($selected->items as $item)
                                <tr>
                                    <td class="p-3">
                                        <span class="font-bold text-[var(--text-main)]">{{ $item->stretch?->uf ?? '—' }}</span>
                                        <div class="text-[11px] text-[var(--text-muted)]">{{ $item->point?->point_code ?? 'Avulso' }}</div>
                                    </td>
                                    <td class="p-3">
                                        <div class="font-black text-primary">{{ $item->reference_code }}</div>
                                        <div class="text-[11px] text-[var(--text-muted)]">{{ $item->description }}</div>
                                    </td>
                                    <td class="p-3">
                                        <div>{{ strtoupper($item->shape) }} · {{ $item->width_mm }}x{{ $item->height_mm }}mm</div>
                                        <div class="text-[11px] text-[var(--text-muted)]">{{ $item->area_m2 }} m²/un</div>
                                    </td>
                                    <td class="p-3 font-bold text-[var(--text-main)]">{{ $item->quantity }} un ({{ $item->faces }}F)</td>
                                    <td class="p-3">{{ $item->scopeLabel() }}</td>
                                    <td class="p-3">
                                        @php $st = $item->binding?->status ?? 'sem_referencia'; @endphp
                                        <span class="px-2 py-0.5 rounded font-semibold {{ $st === 'vinculado' ? 'bg-emerald-500/15 text-emerald-400' : 'bg-amber-500/15 text-amber-400' }}">
                                            {{ $st }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-[var(--text-muted)]">{{ $item->installationStatusLabel() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-md w-full p-6 space-y-3">
                <h3 class="font-bold text-lg text-[var(--text-main)]">Nova Obra / Projeto de Sinalização</h3>
                <select wire:model="customer_id" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <option value="">Selecione o Cliente</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->displayName() }}</option>
                    @endforeach
                </select>
                <input wire:model="name" type="text" placeholder="Nome da obra / lote" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="contract_number" type="text" placeholder="Número do contrato (opcional)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('showCreateModal', false)" class="px-4 py-2 text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="createProject" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Criar Obra</button>
                </div>
            </div>
        </div>
    @endif
</div>
