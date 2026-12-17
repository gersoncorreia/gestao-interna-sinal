<div class="space-y-6">
    <!-- Cabeçalho 360° -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs">
                <a href="{{ route('orders.index') }}" wire:navigate class="text-primary font-bold hover:underline">← Pedidos</a>
                <span class="text-[var(--text-muted)]">/</span>
                <span class="font-mono font-bold text-[var(--text-main)]">{{ $order->code }}</span>
            </div>
            <h1 class="text-2xl font-display font-bold text-[var(--text-main)] mt-1">
                Ficha 360° — {{ $order->customer?->displayName() }}
            </h1>
            <p class="text-xs text-[var(--text-muted)]">
                Status: <strong class="text-primary">{{ \App\Models\Order::STATUS_LABELS[$order->status] ?? $order->status }}</strong> ·
                Prazo: <strong>{{ $order->due_date?->format('d/m/Y') ?? 'A definir' }}</strong> ·
                Destino: <strong>{{ $order->destination_uf ?: '—' }}</strong>
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if ($order->tracking_token)
                <a href="{{ route('portal.order.track', $order->tracking_token) }}" target="_blank" class="btn-secondary text-xs">
                    Link Rastreamento Cliente ↗
                </a>
            @endif
            @if ($canConfirmPayment && !$order->down_payment_confirmed)
                <button wire:click="confirmDownPayment" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Confirmar Entrada</button>
            @endif
            @if ($canConfirmPayment)
                <button wire:click="generatePixCharge" class="px-4 py-2 rounded-xl bg-[var(--bg-card)] border border-emerald-500/40 text-emerald-400 text-xs font-bold">+ Gerar PIX</button>
            @endif
            @if (auth()->user()->hasPermission('projects.create') && $order->projects->isEmpty())
                <button wire:click="createLinkedProject" class="btn-primary text-xs">+ Criar Obra Vinculada</button>
            @endif
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 text-sm">{{ session('error') }}</div>
    @endif

    <!-- BARRA VISUAL DA JORNADA (REGRA DE OURO SEÇÃO 102) -->
    <div class="card-v p-5">
        <div class="text-xs font-bold uppercase text-[var(--text-muted)] mb-3">Jornada do Pedido (Rastreabilidade Total)</div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach ($journeySteps as $idx => $step)
                <div class="p-3 rounded-xl border {{ $step['done'] ? 'bg-emerald-500/10 border-emerald-500/40 text-emerald-400' : 'bg-[var(--bg-main)] border-[var(--border-main)] text-[var(--text-muted)]' }} text-xs font-bold flex items-center gap-2">
                    <span>{{ $step['done'] ? '✅' : ($idx + 1) . '.' }}</span>
                    <span>{{ $step['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- MESA DE DESPACHO (DONO & GERENTE) -->
    @if ($canAssign)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Despachar para Designer -->
            <div class="card-v p-5 space-y-3 text-xs">
                <h2 class="font-display font-bold text-sm text-sky-400">1. Enviar Briefing / Tarefa para Designer</h2>
                <select wire:model="designerId" class="w-full rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]">
                    <option value="">Selecionar Designer...</option>
                    @foreach ($teamMembers as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->job_title ?: 'Equipe' }} · {{ $m->open_os_count }} aberta(s))</option>
                    @endforeach
                </select>
                <input wire:model="mockupTitle" type="text" placeholder="Título do Mockup/Arte" class="w-full rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]">
                <textarea wire:model="mockupBriefing" rows="2" placeholder="Briefing técnico (medidas, cores, textos, códigos — SEM PREÇOS)" class="w-full rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]"></textarea>
                <button wire:click="dispatchToDesigner" class="btn-primary text-xs">Enviar para Bancada do Designer →</button>
            </div>

            <!-- Despachar para Produção 1 / Produção 2 -->
            <div class="card-v p-5 space-y-3 text-xs">
                <h2 class="font-display font-bold text-sm text-primary">2. Despachar OS Técnica para Produção (1 ou 2)</h2>
                @if (!$order->canStartProduction())
                    <div class="p-2.5 rounded-lg bg-amber-500/10 border border-amber-500/30 text-amber-300">
                        Bloqueio automático (Seção 90): {{ implode(' | ', $order->productionBlockers()) }}
                    </div>
                @endif
                <select wire:model="operatorId" class="w-full rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]">
                    <option value="">Selecionar Operador (com carga atual)...</option>
                    @foreach ($teamMembers as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} — {{ $m->open_os_count }} OS aberta(s)</option>
                    @endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <input wire:model="osTitle" type="text" placeholder="Título da OS" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]">
                    <input wire:model="osStage" type="text" placeholder="Etapa (ex: Corte ACM)" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]">
                </div>
                <textarea wire:model="osInstructions" rows="2" placeholder="Instruções técnicas para chão de fábrica (SEM PREÇOS)" class="w-full rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]"></textarea>
                <button wire:click="dispatchToProduction" class="btn-primary text-xs">Gerar & Atribuir OS Sem Valores →</button>
            </div>
        </div>
    @endif

    <!-- ARTES/MOCKUPS + OS TÉCNICAS + FINANCEIRO -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">
        <div class="card-v p-5 space-y-3">
            <h3 class="font-bold text-sm text-[var(--text-main)]">Artes & Mockups ({{ $mockups->count() }})</h3>
            @forelse ($mockups as $mk)
                <div class="p-3 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] space-y-1.5">
                    <div class="font-mono font-bold text-sky-400">{{ $mk->code }} (V{{ $mk->current_version }}) · {{ $mk->status }}</div>
                    <div class="font-semibold text-[var(--text-main)]">{{ $mk->title }}</div>
                    <div class="text-[var(--text-muted)]">Designer: {{ $mk->designer?->name ?? '—' }}</div>
                    <div class="flex gap-2 pt-1">
                        <a href="{{ route('documents.mockup', $mk->id) }}" target="_blank" class="text-primary font-bold hover:underline">Ver Mockup</a>
                        @if ($mk->public_token)
                            <a href="{{ route('portal.art.show', $mk->public_token) }}" target="_blank" class="text-emerald-400 font-bold hover:underline">Link Aprovação Cliente ↗</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-[var(--text-muted)]">Nenhuma arte criada ainda.</div>
            @endforelse
        </div>

        <div class="card-v p-5 space-y-3">
            <h3 class="font-bold text-sm text-[var(--text-main)]">OS Técnicas Ativas ({{ $order->serviceOrders->count() }})</h3>
            @forelse ($order->serviceOrders as $os)
                <div class="p-3 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] space-y-1">
                    <div class="font-mono font-bold text-primary">{{ $os->code }} · {{ $os->status }}</div>
                    <div class="font-semibold text-[var(--text-main)]">{{ $os->title }}</div>
                    <div class="text-[var(--text-muted)]">Equipe: {{ $os->assignments->pluck('user.name')->implode(', ') ?: 'Sem atribuição' }}</div>
                    <a href="{{ route('technical.os.show', $os->id) }}" wire:navigate class="inline-block text-primary font-bold hover:underline pt-1">Abrir OS (Modo Produção) →</a>
                </div>
            @empty
                <div class="text-[var(--text-muted)]">Nenhuma OS gerada ainda.</div>
            @endforelse
        </div>

        @if ($canSeeValues)
            <div class="card-v p-5 space-y-3">
                <h3 class="font-bold text-sm text-emerald-400">Resumo Financeiro do Pedido</h3>
                <div class="p-3 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] space-y-1">
                    <div>Total Venda: <strong class="text-emerald-400">R$ {{ number_format((float) $order->total_amount, 2, ',', '.') }}</strong></div>
                    <div>Custo Estimado: <strong>R$ {{ number_format((float) $order->total_cost, 2, ',', '.') }}</strong></div>
                    <div>Margem: <strong>{{ number_format((float) $order->margin_pct, 1, ',', '.') }}%</strong></div>
                </div>
                @foreach ($transactions as $tx)
                    <div class="p-2.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] flex justify-between">
                        <span class="font-mono font-bold">{{ $tx->code }} ({{ $tx->status }})</span>
                        <span class="font-bold">R$ {{ number_format((float) $tx->amount, 2, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
