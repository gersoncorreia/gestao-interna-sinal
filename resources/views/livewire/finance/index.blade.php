<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-400">Fase 5 — Financeiro, PIX, DRE & BI (Seção 110)</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Gestão Financeira & BI</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['contas' => 'Contas & PIX', 'dre' => 'DRE & Caixa', 'abc' => 'Curva ABC', 'comissoes' => 'Comissões'] as $k => $lbl)
                <button wire:click="$set('activeTab', '{{ $k }}')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === $k ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">{{ $lbl }}</button>
            @endforeach
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    @if ($activeTab === 'contas')
        @if ($canWriteFinance)
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 grid grid-cols-1 md:grid-cols-5 gap-3 text-xs">
                <select wire:model="newType" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                    <option value="receivable">Conta a Receber</option>
                    <option value="payable">Conta a Pagar</option>
                </select>
                <input wire:model="newDescription" type="text" placeholder="Descrição do lançamento" class="md:col-span-2 rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <input wire:model="newAmount" type="number" step="0.01" placeholder="Valor (R$)" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <button wire:click="createTx" class="px-4 py-2 rounded-lg bg-primary text-white font-bold">+ Lançar (PIX)</button>
            </div>
        @else
            <div class="p-3 rounded-lg bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs">
                Modo Consulta Gerencial (Seção 110): você visualiza todos os valores e relatórios financeiros; dar baixa ou lançar pagamentos exige delegação específica do Proprietário.
            </div>
        @endif

        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[var(--border-main)] uppercase text-[var(--text-muted)]">
                    <tr>
                        <th class="p-3">Código / Tipo</th>
                        <th class="p-3">Descrição</th>
                        <th class="p-3">Vencimento</th>
                        <th class="p-3">Valor</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @foreach ($transactions as $tx)
                        <tr>
                            <td class="p-3 font-mono font-bold {{ $tx->type === 'receivable' ? 'text-emerald-400' : 'text-rose-400' }}">
                                {{ $tx->code }} ({{ $tx->type === 'receivable' ? 'Receber' : 'Pagar' }})
                            </td>
                            <td class="p-3">
                                <div class="font-semibold text-[var(--text-main)]">{{ $tx->description }}</div>
                                @if ($tx->pix_payload)
                                    <div class="text-[10px] font-mono text-[var(--text-muted)] truncate max-w-xs" title="{{ $tx->pix_payload }}">PIX: {{ $tx->pix_payload }}</div>
                                @endif
                            </td>
                            <td class="p-3">{{ $tx->due_date?->format('d/m/Y') }}</td>
                            <td class="p-3 font-bold">R$ {{ number_format((float) $tx->amount, 2, ',', '.') }}</td>
                            <td class="p-3 uppercase font-bold">{{ $tx->status }}</td>
                            <td class="p-3 text-right">
                                @if ($canWriteFinance && $tx->status !== 'pago')
                                    <button wire:click="markAsPaid({{ $tx->id }})" class="px-3 py-1 rounded bg-emerald-600 text-white font-bold">Confirmar Baixa</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($activeTab === 'dre')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
                <div class="text-xs text-[var(--text-muted)] uppercase font-bold">Receitas Previstas</div>
                <div class="text-2xl font-black text-emerald-400 mt-1">R$ {{ number_format($dre['receitas_previstas'], 2, ',', '.') }}</div>
                <div class="text-[11px] text-[var(--text-muted)]">Recebido: R$ {{ number_format($dre['receitas_recebidas'], 2, ',', '.') }}</div>
            </div>
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
                <div class="text-xs text-[var(--text-muted)] uppercase font-bold">Despesas Previstas</div>
                <div class="text-2xl font-black text-rose-400 mt-1">R$ {{ number_format($dre['despesas_previstas'], 2, ',', '.') }}</div>
                <div class="text-[11px] text-[var(--text-muted)]">Pago: R$ {{ number_format($dre['despesas_pagas'], 2, ',', '.') }}</div>
            </div>
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
                <div class="text-xs text-[var(--text-muted)] uppercase font-bold">EBITDA Gerencial</div>
                <div class="text-2xl font-black text-primary mt-1">R$ {{ number_format($dre['ebitda_gerencial'], 2, ',', '.') }}</div>
                <div class="text-[11px] text-[var(--text-muted)]">Comissões: R$ {{ number_format($dre['comissoes'], 2, ',', '.') }}</div>
            </div>
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4">
                <div class="text-xs text-[var(--text-muted)] uppercase font-bold">Saldo de Caixa Realizado</div>
                <div class="text-2xl font-black text-[var(--text-main)] mt-1">R$ {{ number_format($dre['saldo_caixa'], 2, ',', '.') }}</div>
            </div>
        </div>
    @endif

    @if ($activeTab === 'abc')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-2">
                <h3 class="font-bold text-sm text-primary uppercase">Curva ABC — Clientes (Faturamento)</h3>
                @foreach ($abc['customers'] as $row)
                    <div class="flex justify-between text-xs py-1.5 border-b border-[var(--border-main)]/50">
                        <span><strong>[{{ $row['class'] }}]</strong> {{ $row['name'] }}</span>
                        <span>R$ {{ number_format($row['total'], 2, ',', '.') }} ({{ $row['share_pct'] }}%)</span>
                    </div>
                @endforeach
            </div>
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-2">
                <h3 class="font-bold text-sm text-primary uppercase">Curva ABC — Estoque (Valor)</h3>
                @foreach ($abc['stock'] as $row)
                    <div class="flex justify-between text-xs py-1.5 border-b border-[var(--border-main)]/50">
                        <span><strong>[{{ $row['class'] }}]</strong> {{ $row['name'] }}</span>
                        <span>R$ {{ number_format($row['total'], 2, ',', '.') }} ({{ $row['share_pct'] }}%)</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($activeTab === 'comissoes')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-2 text-xs">
            @forelse ($commissions as $cm)
                <div class="flex justify-between py-2 border-b border-[var(--border-main)]">
                    <span><strong>{{ $cm->seller?->name }}</strong> · Pedido {{ $cm->order?->code }} ({{ $cm->rate_pct }}%)</span>
                    <span class="font-bold text-emerald-400">R$ {{ number_format((float) $cm->commission_amount, 2, ',', '.') }} ({{ $cm->status }})</span>
                </div>
            @empty
                <div class="text-[var(--text-muted)]">Nenhuma comissão liberada ainda (calculada automaticamente ao confirmar recebimentos).</div>
            @endforelse
        </div>
    @endif
</div>
