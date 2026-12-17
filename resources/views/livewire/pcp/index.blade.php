<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Fase 2 — Workflow Industrial</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">PCP, Máquinas, Pré-impressão & Calculadora</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['kanban' => 'Kanban PCP', 'maquinas' => 'Máquinas & Capacidade', 'preimpressao' => 'Artes & Pré-impressão', 'calculadora' => 'Calculadora de Chapa'] as $k => $lbl)
                <button wire:click="$set('activeTab', '{{ $k }}')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === $k ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">
                    {{ $lbl }}
                </button>
            @endforeach
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="p-3 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-400 text-sm">{{ session('error') }}</div>
    @endif

    @if ($activeTab === 'kanban')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 grid grid-cols-1 md:grid-cols-4 gap-3">
            <input wire:model="opTitle" type="text" placeholder="Nova OP (ex: Lote Placas R-1 BR-364)" class="md:col-span-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
            <select wire:model="opMachineId" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                <option value="">Selecionar Máquina</option>
                @foreach ($machines as $m)
                    <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->capacity_per_hour }} {{ $m->capacity_unit }})</option>
                @endforeach
            </select>
            <button wire:click="createOp" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">+ Abrir OP</button>
        </div>

        <div class="flex gap-3 overflow-x-auto pb-4">
            @foreach ($stages as $stageKey => $stageLabel)
                @php $colOps = $opsByStage->get($stageKey, collect()); @endphp
                <div class="min-w-[240px] w-[240px] shrink-0 bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-3 space-y-2">
                    <div class="flex justify-between text-xs font-black uppercase border-b border-[var(--border-main)] pb-2">
                        <span>{{ $stageLabel }}</span>
                        <span class="text-primary">{{ $colOps->count() }}</span>
                    </div>
                    @forelse ($colOps as $op)
                        <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-2 text-xs">
                            <div class="font-mono font-bold text-primary">{{ $op->code }}</div>
                            <div class="font-semibold text-[var(--text-main)]">{{ $op->title }}</div>
                            <div class="text-[11px] text-[var(--text-muted)]">{{ $op->machine?->name ?? 'Sem máquina' }} · {{ $op->planned_minutes }} min</div>
                            <select wire:change="moveStage({{ $op->id }}, $event.target.value)" class="w-full rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1 text-[11px]">
                                @foreach ($stages as $sk => $sl)
                                    <option value="{{ $sk }}" @selected($op->pcp_stage === $sk)>Mover: {{ $sl }}</option>
                                @endforeach
                            </select>
                        </div>
                    @empty
                        <div class="text-[11px] text-[var(--text-muted)] text-center py-4">Vazio</div>
                    @endforelse
                </div>
            @endforeach
        </div>
    @endif

    @if ($activeTab === 'maquinas')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($machines as $m)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-[var(--text-main)]">{{ $m->name }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-500/15 text-emerald-400">{{ $m->status }}</span>
                    </div>
                    <div class="text-xs text-[var(--text-muted)]">Setor: {{ $m->sector }} · Capacidade: <strong>{{ $m->capacity_per_hour }} {{ $m->capacity_unit }}</strong></div>
                    <div class="text-xs text-[var(--text-muted)]">OPs vinculadas: {{ $m->production_orders_count }} · Próxima manutenção: {{ $m->next_maintenance_at?->format('d/m/Y') ?? '—' }}</div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($activeTab === 'preimpressao')
        <div class="space-y-3">
            @foreach ($mockups as $mk)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="font-mono text-xs text-primary font-bold">{{ $mk->code }} (V{{ $mk->current_version }}) — {{ $mk->status }}</div>
                        <div class="font-bold text-sm text-[var(--text-main)]">{{ $mk->title }}</div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('documents.mockup', $mk->id) }}" target="_blank" class="px-3 py-1.5 rounded bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-semibold text-primary">Abrir Mockup</a>
                        <button wire:click="approvePrepress({{ $mk->id }})" class="px-3 py-1.5 rounded bg-emerald-600 text-white text-xs font-bold">Liberar Pré-impressão</button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($activeTab === 'calculadora')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 max-w-2xl space-y-4">
            <h3 class="font-bold text-[var(--text-main)]">Calculadora de Aproveitamento de Chapa (ACM / PVC / PS / MDF)</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div><label class="text-[var(--text-muted)]">Chapa Larg. (mm)</label><input wire:model="sheetW" type="number" class="w-full mt-1 rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-2 py-2"></div>
                <div><label class="text-[var(--text-muted)]">Chapa Alt. (mm)</label><input wire:model="sheetH" type="number" class="w-full mt-1 rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-2 py-2"></div>
                <div><label class="text-[var(--text-muted)]">Peça Larg. (mm)</label><input wire:model="pieceW" type="number" class="w-full mt-1 rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-2 py-2"></div>
                <div><label class="text-[var(--text-muted)]">Peça Alt. (mm)</label><input wire:model="pieceH" type="number" class="w-full mt-1 rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-2 py-2"></div>
            </div>
            <button wire:click="calculateSheet" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Calcular Melhor Orientação</button>
            @if ($calcResult)
                <div class="p-4 rounded-lg bg-[var(--bg-main)] border border-primary/40 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div><span class="text-[var(--text-muted)]">Peças / Chapa</span><div class="text-xl font-black text-primary">{{ $calcResult['qty'] }}</div></div>
                    <div><span class="text-[var(--text-muted)]">Melhor Orientação</span><div class="font-bold text-[var(--text-main)] mt-1">{{ $calcResult['orientation'] }}</div></div>
                    <div><span class="text-[var(--text-muted)]">Aproveitamento</span><div class="text-lg font-black text-emerald-400">{{ $calcResult['efficiency_pct'] }}%</div></div>
                    <div><span class="text-[var(--text-muted)]">Perda / Sobra</span><div class="text-lg font-black text-amber-400">{{ $calcResult['waste_pct'] }}%</div></div>
                </div>
            @endif
        </div>
    @endif
</div>
