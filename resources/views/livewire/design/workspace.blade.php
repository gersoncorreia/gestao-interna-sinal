<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Estação de Trabalho — Artes & Mockups (Sem Valores)</span>
            <h1 class="text-2xl font-display font-bold text-[var(--text-main)]">Bancada de Artes</h1>
            <p class="text-xs text-[var(--text-muted)]">Briefing técnico, Folha de Figuras, envio de versões imutáveis (V1, V2...) e link de aprovação digital do cliente.</p>
        </div>
        <div class="flex flex-wrap gap-1.5 text-xs">
            @foreach ([
                'all' => 'Todas',
                'in_creation' => 'Em Criação',
                'revision_requested' => 'Alteração Solicitada',
                'awaiting_approval' => 'Aguardando Cliente',
                'released_for_production' => 'Liberadas',
            ] as $stKey => $stLbl)
                <button wire:click="$set('statusFilter', '{{ $stKey }}')"
                    class="px-3 py-1.5 rounded-xl font-bold transition {{ $statusFilter === $stKey ? 'bg-primary text-[#0B0F19]' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">
                    {{ $stLbl }}
                </button>
            @endforeach
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Fila de Artes -->
        <div class="card-v p-4 space-y-2 max-h-[640px] overflow-y-auto">
            <div class="text-xs font-bold uppercase text-[var(--text-muted)] px-1 mb-2">Fila de Trabalhos ({{ $mockups->count() }})</div>
            @forelse ($mockups as $mk)
                <button wire:click="selectMockup({{ $mk->id }})"
                    class="w-full text-left p-3.5 rounded-xl border transition space-y-1 {{ $selected && $selected->id === $mk->id ? 'border-primary bg-primary/10' : 'border-[var(--border-main)] bg-[var(--bg-main)] hover:border-primary/40' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-bold text-primary">{{ $mk->code }} (V{{ $mk->current_version }})</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-[var(--bg-card)] text-[var(--text-muted)]">{{ $mk->status }}</span>
                    </div>
                    <div class="font-bold text-sm text-[var(--text-main)]">{{ $mk->title }}</div>
                    <div class="text-[11px] text-[var(--text-muted)]">Designer: {{ $mk->designer?->name ?? 'Não atribuído' }}</div>
                </button>
            @empty
                <div class="p-6 text-center text-xs text-[var(--text-muted)]">Nenhuma arte nesta fila.</div>
            @endforelse
        </div>

        <!-- Detalhe & Envio de Versão -->
        <div class="lg:col-span-2 space-y-5">
            @if ($selected)
                <div class="card-v p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[var(--border-main)] pb-4">
                        <div>
                            <span class="font-mono text-xs font-bold text-sky-400">{{ $selected->code }} · Situação: {{ $selected->status }}</span>
                            <h2 class="text-xl font-display font-bold text-[var(--text-main)]">{{ $selected->title }}</h2>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @if ($selected->project_id)
                                <a href="{{ route('documents.figure-sheet', $selected->project_id) }}" target="_blank" class="btn-secondary text-xs">Folha de Figuras</a>
                            @endif
                            @if ($selected->service_order_id)
                                <a href="{{ route('technical.os.show', $selected->service_order_id) }}" wire:navigate class="btn-secondary text-xs">OS sem Valores</a>
                            @endif
                            @if ($selected->public_token)
                                <a href="{{ route('portal.art.show', $selected->public_token) }}" target="_blank" class="px-3 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Link Aprovação Cliente ↗</a>
                            @endif
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] text-xs space-y-1">
                        <div class="font-bold uppercase text-primary">Briefing Técnico</div>
                        <p class="text-[var(--text-main)] leading-relaxed">{{ $selected->technical_notes ?: 'Seguir especificações técnicas da Folha de Figuras.' }}</p>
                    </div>

                    @if ($canUpload)
                        <div class="p-4 rounded-xl bg-[var(--bg-main)] border border-dashed border-primary/50 space-y-3 text-xs">
                            <div class="font-bold uppercase text-primary">Enviar Nova Versão de Mockup (Nunca sobrescreve versões anteriores)</div>
                            <input type="file" wire:model="mockupFile" accept=".jpg,.jpeg,.png,.pdf,.webp" class="text-xs text-[var(--text-main)]">
                            <textarea wire:model="versionNotes" rows="2" placeholder="Observações técnicas desta versão (ex: ajuste de fonte, cor refletiva — SEM VALORES)" class="w-full rounded-xl bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]"></textarea>
                            <button wire:click="submitNewVersion" class="btn-primary text-xs">Enviar Nova Versão para Aprovação →</button>
                        </div>
                    @endif

                    <!-- Histórico Imutável de Versões -->
                    <div class="space-y-2">
                        <div class="text-xs font-bold uppercase text-[var(--text-muted)]">Versões Registradas ({{ $selected->versions->count() }})</div>
                        @forelse ($selected->versions as $ver)
                            <div class="p-3.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono font-bold text-primary">{{ $ver->version_code }}</span>
                                        <span class="px-2 py-0.5 rounded uppercase text-[10px] font-bold {{ in_array($ver->status, ['approved', 'released']) ? 'bg-emerald-500/15 text-emerald-400' : 'bg-amber-500/15 text-amber-400' }}">{{ $ver->status }}</span>
                                    </div>
                                    <div class="text-[var(--text-muted)]">{{ $ver->notes }}</div>
                                    @if ($ver->approved_at)
                                        <div class="text-emerald-400 text-[11px]">✓ Aprovado por {{ $ver->approved_by_name }} em {{ $ver->approved_at->format('d/m/Y H:i') }} (IP {{ $ver->approved_ip ?: 'interno' }})</div>
                                    @endif
                                </div>
                                @if ($ver->preview_path)
                                    <a href="{{ asset('storage/' . $ver->preview_path) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] font-bold text-primary shrink-0">
                                        Abrir Prova ↗
                                    </a>
                                @endif
                            </div>
                        @empty
                            <div class="text-xs text-[var(--text-muted)]">Nenhuma versão enviada ainda.</div>
                        @endforelse
                    </div>
                </div>
            @else
                <div class="card-v p-8 text-center text-sm text-[var(--text-muted)]">Selecione um trabalho na fila ao lado.</div>
            @endif
        </div>
    </div>
</div>
