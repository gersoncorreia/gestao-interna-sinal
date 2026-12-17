<div class="space-y-6">
    <!-- Cabeçalho Dinâmico por Pessoa -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">
                {{ $user->job_title ?: ($user->isOwner() ? 'Proprietário / Diretoria' : 'Operação SINAL') }}
            </span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Olá, {{ $user->name }}</h1>
            <p class="text-sm text-[var(--text-muted)]">
                @if ($isRestricted)
                    Painel Técnico (Seção 110): somente suas tarefas atribuídas, Folha de Figuras, Mockups e OS sem valores.
                @else
                    Painel consolidado conforme suas permissões efetivas.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($user->isOwner())
                <a href="{{ route('team-permissions.index') }}" wire:navigate class="px-4 py-2 rounded-lg bg-amber-500 text-black text-xs font-black uppercase tracking-wider hover:opacity-90">
                    ★ Equipe e Permissões
                </a>
            @endif
            @if ($user->hasPermission('mockups.create'))
                <a href="{{ route('design.workspace') }}" wire:navigate class="px-4 py-2 rounded-lg bg-sky-600 text-white text-xs font-bold">
                    🎨 Abrir Bancada de Artes
                </a>
            @endif
            @if ($user->hasPermission('command_center.view'))
                <a href="{{ route('command-center.index') }}" wire:navigate class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">
                    Command Center
                </a>
            @endif
            @if ($user->hasPermission('reports.financial.view'))
                <a href="{{ route('reports.index') }}" wire:navigate class="px-4 py-2 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-main)] text-xs font-bold">
                    Relatórios Completos
                </a>
            @endif
        </div>
    </div>

    <!-- VISÃO DONO & GERÊNCIA (Não restritos) -->
    @if (!$isRestricted)
        <!-- KPIs -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
                <div class="text-xs text-[var(--text-muted)] uppercase font-bold">Pedidos em Produção</div>
                <div class="text-2xl font-black text-primary mt-1">{{ $metrics['orders_in_production'] ?? 0 }}</div>
                <div class="text-[11px] text-[var(--text-muted)]">Total: {{ $metrics['orders_total'] ?? 0 }} pedido(s)</div>
            </div>
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
                <div class="text-xs text-[var(--text-muted)] uppercase font-bold">Obras de Sinalização</div>
                <div class="text-2xl font-black text-[var(--text-main)] mt-1">{{ $metrics['projects_count'] ?? 0 }}</div>
                <div class="text-[11px] text-[var(--text-muted)]">Pendências de código: {{ $metrics['bindings_pending'] ?? 0 }}</div>
            </div>
            @if ($canSeeFinancials)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
                    <div class="text-xs text-[var(--text-muted)] uppercase font-bold">Faturamento em Carteira</div>
                    <div class="text-2xl font-black text-emerald-400 mt-1">R$ {{ number_format($metrics['total_revenue'] ?? 0, 2, ',', '.') }}</div>
                    <div class="text-[11px] text-[var(--text-muted)]">Custo est.: R$ {{ number_format($metrics['total_cost'] ?? 0, 2, ',', '.') }}</div>
                </div>
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
                    <div class="text-xs text-[var(--text-muted)] uppercase font-bold">Margem Bruta</div>
                    <div class="text-2xl font-black text-emerald-400 mt-1">{{ $metrics['gross_margin_pct'] ?? 0 }}%</div>
                    <div class="text-[11px] text-[var(--text-muted)]">Orçamentos abertos: {{ $metrics['quotes_pending'] ?? 0 }}</div>
                </div>
            @endif
        </div>

        <!-- Central de Pendências (Seção 85) -->
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-3">
            <h2 class="text-sm font-black uppercase tracking-wider text-amber-400">O que precisa da minha atenção</h2>
            @forelse ($attentionItems as $item)
                <a href="{{ route($item['route']) }}" wire:navigate class="flex items-center justify-between p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] hover:border-primary transition text-xs">
                    <span class="font-semibold text-[var(--text-main)]">{{ $item['label'] }}</span>
                    <span class="text-primary font-bold">Abrir →</span>
                </a>
            @empty
                <p class="text-xs text-emerald-400">Nenhuma pendência crítica no momento.</p>
            @endforelse
        </div>
    @endif

    <!-- VISÃO TÉCNICA / INDIVIDUAL (Produção 1, Produção 2, Designer — ou qualquer tarefa atribuída) -->
    <div class="space-y-4">
        <h2 class="text-sm font-black uppercase tracking-wider text-primary">
            {{ $isRestricted ? 'Minhas Ordens de Serviço (Sem Valores)' : 'Minhas Tarefas Atribuídas' }}
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($myServiceOrders as $os)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-mono font-black text-primary">{{ $os->code ?: 'OS-' . $os->id }}</span>
                        <span class="px-2 py-0.5 rounded text-xs font-bold uppercase bg-amber-500/15 text-amber-400">{{ $os->priority }}</span>
                    </div>
                    <div class="font-bold text-[var(--text-main)]">{{ $os->title }}</div>
                    <p class="text-xs text-[var(--text-muted)]">{{ $os->description }}</p>
                    <div class="text-xs text-[var(--text-muted)]">
                        Prazo: <strong>{{ $os->due_date?->format('d/m/Y') ?? '—' }}</strong> · Destino: {{ $os->destination_summary ?: '—' }}
                    </div>
                    <div class="flex flex-wrap gap-2 pt-2 border-t border-[var(--border-main)]">
                        <a href="{{ route('technical.os.show', $os->id) }}" wire:navigate class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">
                            Abrir OS (Modo Produção)
                        </a>
                        @if ($os->project_id)
                            <a href="{{ route('documents.figure-sheet', $os->project_id) }}" target="_blank" class="px-3 py-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-semibold text-primary">
                                Folha de Figuras
                            </a>
                        @endif
                        @foreach ($os->mockups as $mk)
                            <a href="{{ route('documents.mockup', $mk->id) }}" target="_blank" class="px-3 py-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-semibold text-sky-400">
                                Mockup {{ $mk->code }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="col-span-full p-6 rounded-xl bg-[var(--bg-card)] border border-[var(--border-main)] text-sm text-[var(--text-muted)]">
                    Nenhuma ordem de serviço atribuída à sua fila neste momento.
                </div>
            @endforelse
        </div>
    </div>
</div>
