<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Cabeçalho Mobile-First (OS SEM VALORES — Seções 96 e 110.2) -->
    <div class="card-v p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-black uppercase tracking-widest text-sky-400">OS Técnica (Sem Valores — Seção 110)</span>
            <h1 class="text-2xl font-display font-bold text-[var(--text-main)]">{{ $doc['code'] }} — {{ $doc['title'] }}</h1>
            <p class="text-xs text-[var(--text-muted)] mt-1">
                Prioridade: <strong class="uppercase text-amber-400">{{ $doc['priority'] }}</strong> ·
                Prazo: <strong>{{ $doc['due_date'] ?: 'A definir' }}</strong> ·
                Destino: <strong>{{ $doc['destination'] ?: '—' }}</strong>
            </p>
            @if ($myAssignment)
                <div class="mt-2 inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs">
                    <span>Minha etapa: <strong class="text-primary">{{ $myAssignment->stage_name ?: 'Produção' }}</strong></span>
                    <span>·</span>
                    <span>Tempo acumulado: <strong class="font-mono text-emerald-400">{{ gmdate('H:i:s', $myTotalSeconds) }}</strong></span>
                </div>
            @endif
        </div>
        @if ($doc['qr_svg'])
            <div class="bg-white p-2 rounded-xl w-24 h-24 shrink-0 self-start sm:self-center">
                {!! $doc['qr_svg'] !!}
            </div>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    <!-- Atalhos dos 3 Documentos Técnicos Fechados -->
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('documents.technical-os', ['serviceOrder' => $os->id, 'pdf' => 1]) }}" class="btn-primary text-xs">
            Baixar PDF da OS (Sem Valores)
        </a>
        @if ($os->project_id)
            <a href="{{ route('documents.figure-sheet', $os->project_id) }}" target="_blank" class="btn-secondary text-xs">
                Abrir Folha de Figuras
            </a>
        @endif
        @foreach ($os->mockups as $mk)
            <a href="{{ route('documents.mockup', $mk->id) }}" target="_blank" class="btn-secondary text-xs text-sky-400">
                Abrir Mockup {{ $mk->code }}
            </a>
        @endforeach
    </div>

    <!-- Instruções Técnicas + Prévia do Mockup Liberado -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 card-v p-5 space-y-2">
            <h2 class="text-xs font-black uppercase text-[var(--text-muted)]">Instruções Técnicas & Itens</h2>
            <p class="text-sm text-[var(--text-main)]">{{ $doc['description'] }}</p>
            <p class="text-xs text-[var(--text-muted)]">{{ $doc['technical_instructions'] }}</p>
        </div>

        <div class="card-v p-5 space-y-2 text-xs">
            <h2 class="font-black uppercase text-sky-400">Mockup Liberado</h2>
            @if ($releasedMockupVersion)
                <div class="font-mono font-bold text-primary">{{ $releasedMockupVersion->version_code }}</div>
                @if ($releasedMockupVersion->preview_path && !str_ends_with(strtolower($releasedMockupVersion->preview_path), '.pdf'))
                    <img src="{{ asset('storage/' . $releasedMockupVersion->preview_path) }}" alt="Mockup Liberado" class="rounded-xl border border-[var(--border-main)] max-h-40 w-full object-contain bg-black/20">
                @else
                    <div class="p-4 rounded-xl bg-[var(--bg-main)] text-center text-[var(--text-muted)]">Arte técnica liberada ({{ $releasedMockupVersion->version_code }})</div>
                @endif
            @else
                <div class="p-4 rounded-xl bg-[var(--bg-main)] text-[var(--text-muted)]">Aguardando versão liberada para produção.</div>
            @endif
        </div>
    </div>

    <!-- Botões Grandes de Chão de Fábrica + Upload de Foto + Perda / Material (Seções 23 e 96) -->
    @if ($canExecute)
        <div class="card-v p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-xs font-black uppercase text-primary">Apontamento Individual — {{ auth()->user()->name }}</h2>
                <span class="text-[11px] text-[var(--text-muted)]">Cada operador mantém seu próprio tempo, foto e histórico</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <input wire:model="qtyProduced" type="number" min="0" placeholder="Qtd produzida (opcional)" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                <input wire:model="note" type="text" placeholder="Observação, perda ou material solicitado" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                <input type="file" wire:model="evidencePhoto" accept="image/*" capture="environment" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]">
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <button wire:click="recordAction('start')" class="min-h-[52px] rounded-xl bg-emerald-600 text-white font-black text-sm uppercase tracking-wider hover:opacity-90">▶ INICIAR</button>
                <button wire:click="recordAction('pause')" class="min-h-[52px] rounded-xl bg-amber-500 text-[#0B0F19] font-black text-sm uppercase tracking-wider hover:opacity-90">⏸ PAUSAR</button>
                <button wire:click="recordAction('finish')" class="min-h-[52px] rounded-xl bg-sky-600 text-white font-black text-sm uppercase tracking-wider hover:opacity-90">✓ CONCLUIR</button>
                <button wire:click="recordAction('issue')" class="min-h-[52px] rounded-xl bg-rose-600 text-white font-black text-sm uppercase tracking-wider hover:opacity-90">⚠ PROBLEMA</button>
            </div>

            <div class="flex flex-wrap gap-2 pt-2 border-t border-[var(--border-main)] text-xs">
                <button wire:click="recordAction('loss')" class="px-3.5 py-2 rounded-xl bg-rose-500/15 text-rose-400 font-bold">Registrar Perda Física</button>
                <button wire:click="recordAction('material_request')" class="px-3.5 py-2 rounded-xl bg-amber-500/15 text-amber-400 font-bold">Solicitar Material</button>
                <button wire:click="recordAction('photo')" class="px-3.5 py-2 rounded-xl bg-sky-500/15 text-sky-400 font-bold">Enviar Foto de Evidência</button>
            </div>
        </div>
    @endif

    <!-- Histórico Individual de Apontamentos -->
    <div class="card-v p-5 space-y-3">
        <h2 class="text-xs font-black uppercase text-[var(--text-muted)]">Apontamentos Registrados</h2>
        @forelse ($logs as $log)
            <div class="text-xs py-2.5 border-b border-[var(--border-main)] last:border-0 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <strong class="text-[var(--text-main)]">{{ $log->user?->name }}</strong>
                    <span class="px-2 py-0.5 rounded bg-primary/15 text-primary uppercase font-bold ml-1">{{ $log->action }}</span>
                    @if ($log->duration_seconds)
                        <span class="ml-1 font-mono text-emerald-400">({{ gmdate('H:i:s', $log->duration_seconds) }})</span>
                    @endif
                    @if ($log->quantity_produced)
                        <span class="ml-1 text-sky-400">· {{ $log->quantity_produced }} un</span>
                    @endif
                    @if ($log->notes || $log->loss_description)
                        <span class="text-[var(--text-muted)] ml-1">— {{ $log->notes ?: $log->loss_description }}</span>
                    @endif
                    @if ($log->photo_path)
                        <a href="{{ asset('storage/' . $log->photo_path) }}" target="_blank" class="ml-2 text-primary font-bold hover:underline">Ver Foto ↗</a>
                    @endif
                </div>
                <span class="text-[var(--text-muted)] whitespace-nowrap">{{ $log->created_at?->format('d/m H:i') }}</span>
            </div>
        @empty
            <p class="text-xs text-[var(--text-muted)]">Nenhum apontamento registrado nesta OS ainda.</p>
        @endforelse
    </div>
</div>
