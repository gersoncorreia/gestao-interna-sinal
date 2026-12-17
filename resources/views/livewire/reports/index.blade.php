<div class="space-y-6">
    <div>
        <span class="text-xs font-bold uppercase tracking-widest text-emerald-400">Seção 110 — Acesso Integral para Diretoria e Gerência</span>
        <h1 class="text-2xl font-black text-[var(--text-main)]">Catálogo Completo de Relatórios</h1>
        <p class="text-sm text-[var(--text-muted)]">Relatórios financeiros, comerciais, de obras por UF e operacionais com todos os valores e margens.</p>
    </div>

    <!-- Resumo Financeiro e Margens -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
            <div class="text-xs uppercase text-[var(--text-muted)] font-bold">Faturamento Total</div>
            <div class="text-2xl font-black text-emerald-400 mt-1">R$ {{ number_format($totalRevenue, 2, ',', '.') }}</div>
        </div>
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
            <div class="text-xs uppercase text-[var(--text-muted)] font-bold">Custo Total Estimado</div>
            <div class="text-2xl font-black text-amber-400 mt-1">R$ {{ number_format($totalCost, 2, ',', '.') }}</div>
        </div>
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
            <div class="text-xs uppercase text-[var(--text-muted)] font-bold">Lucro Bruto / Margem</div>
            <div class="text-2xl font-black text-primary mt-1">R$ {{ number_format($grossProfit, 2, ',', '.') }} ({{ $marginPct }}%)</div>
        </div>
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
            <div class="text-xs uppercase text-[var(--text-muted)] font-bold">Taxa de Conversão</div>
            <div class="text-2xl font-black text-[var(--text-main)] mt-1">{{ $conversionRate }}%</div>
        </div>
    </div>

    <!-- Relatório de Obras por UF -->
    <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-3">
        <h2 class="text-sm font-black uppercase text-primary">Avanço de Sinalização Vertical por UF</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @forelse ($byUf as $uf => $info)
                <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs space-y-1">
                    <div class="text-base font-black text-primary">{{ $uf }}</div>
                    <div>Previstas: <strong>{{ $info['placas'] }}</strong> · Produzidas: <strong>{{ $info['produzidas'] }}</strong> · Implantadas: <strong>{{ $info['implantadas'] }}</strong></div>
                    <div class="text-[var(--text-muted)]">Área total: {{ $info['area_m2'] }} m²</div>
                </div>
            @empty
                <div class="text-xs text-[var(--text-muted)]">Sem itens de obra cadastrados.</div>
            @endforelse
        </div>
    </div>

    <!-- Relatório Financeiro de Pedidos e Orçamentos -->
    <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
        <div class="p-4 border-b border-[var(--border-main)] font-bold text-sm text-[var(--text-main)]">Rentabilidade por Pedido (Valores Comerciais e Financeiros)</div>
        <table class="w-full text-left text-xs">
            <thead class="border-b border-[var(--border-main)] uppercase text-[var(--text-muted)]">
                <tr>
                    <th class="p-3">Pedido</th>
                    <th class="p-3">Cliente</th>
                    <th class="p-3">UF</th>
                    <th class="p-3">Venda</th>
                    <th class="p-3">Custo</th>
                    <th class="p-3">Margem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border-main)]">
                @foreach ($orders as $o)
                    <tr>
                        <td class="p-3 font-mono font-bold text-primary">{{ $o->code }}</td>
                        <td class="p-3 text-[var(--text-main)]">{{ $o->customer?->displayName() }}</td>
                        <td class="p-3">{{ $o->destination_uf ?: '—' }}</td>
                        <td class="p-3 font-bold text-emerald-400">R$ {{ number_format((float) $o->total_amount, 2, ',', '.') }}</td>
                        <td class="p-3">R$ {{ number_format((float) $o->total_cost, 2, ',', '.') }}</td>
                        <td class="p-3 font-bold">{{ number_format((float) $o->margin_pct, 1, ',', '.') }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
