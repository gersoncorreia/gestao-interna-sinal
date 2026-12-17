<div class="space-y-6">
    <div>
        <span class="text-xs font-bold uppercase tracking-widest text-primary">Seção 84 — Visão Consolidada Diretoria & Gerência</span>
        <h1 class="text-2xl font-black text-[var(--text-main)]">Command Center</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5">
            <div class="text-xs font-black uppercase text-sky-400">ENTRADAS</div>
            <div class="text-3xl font-black text-[var(--text-main)] mt-1">{{ $entradas->count() }}</div>
            <p class="text-xs text-[var(--text-muted)]">Novos pedidos em conferência ou aguardando entrada.</p>
        </div>
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5">
            <div class="text-xs font-black uppercase text-indigo-400">PRÉ-PRODUÇÃO</div>
            <div class="text-3xl font-black text-[var(--text-main)] mt-1">{{ $preProducao->count() }}</div>
            <p class="text-xs text-[var(--text-muted)]">Pedidos aguardando arte, aprovação ou pré-impressão.</p>
        </div>
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5">
            <div class="text-xs font-black uppercase text-primary">PRODUÇÃO</div>
            <div class="text-3xl font-black text-[var(--text-main)] mt-1">{{ $emProducao->count() }}</div>
            <p class="text-xs text-[var(--text-muted)]">{{ $osCount }} OS técnica(s) ativa(s) no chão de fábrica.</p>
        </div>
        <div class="bg-[var(--bg-card)] border border-rose-500/40 rounded-xl p-5">
            <div class="text-xs font-black uppercase text-rose-400">GARGALOS</div>
            <div class="text-3xl font-black text-rose-400 mt-1">{{ $gargalos->count() }}</div>
            <p class="text-xs text-[var(--text-muted)]">Itens atrasados ou bloqueados por aprovação/sinal.</p>
        </div>
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5">
            <div class="text-xs font-black uppercase text-emerald-400">SAÍDAS</div>
            <div class="text-3xl font-black text-[var(--text-main)] mt-1">{{ $saidas->count() }}</div>
            <p class="text-xs text-[var(--text-muted)]">Pedidos prontos, expedidos ou em implantação.</p>
        </div>
        <div class="bg-[var(--bg-card)] border border-emerald-500/40 rounded-xl p-5">
            <div class="text-xs font-black uppercase text-emerald-400">FINANCEIRO PREVISTO</div>
            <div class="text-2xl font-black text-emerald-400 mt-1">R$ {{ number_format($financeiroPrevisto, 2, ',', '.') }}</div>
            <p class="text-xs text-[var(--text-muted)]">Custo previsto: R$ {{ number_format($custoPrevisto, 2, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-3">
        <div class="text-xs font-black uppercase text-primary">Obras por UF — Saldo Pendente de Produção</div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach ($byUf as $uf => $d)
                <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs">
                    <div class="font-black text-primary text-base">{{ $uf }}</div>
                    <div>Total: <strong>{{ $d['placas'] }}</strong> · Pendente: <strong class="text-amber-400">{{ $d['pendentes'] }}</strong></div>
                </div>
            @endforeach
        </div>
    </div>
</div>
