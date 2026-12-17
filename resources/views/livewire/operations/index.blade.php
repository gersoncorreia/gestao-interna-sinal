<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Fase 3 — Operações & Qualidade</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Estoque, Compras, QC & Retrabalhos</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <button wire:click="$set('activeTab', 'estoque')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === 'estoque' ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">Estoque & Reservas</button>
            @if ($canSeeCosts)
                <button wire:click="$set('activeTab', 'compras')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === 'compras' ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">Compras & Fornecedores</button>
            @endif
            @if ($canInspect)
                <button wire:click="$set('activeTab', 'qc')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === 'qc' ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">Controle de Qualidade (QC)</button>
                <button wire:click="$set('activeTab', 'retrabalhos')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === 'retrabalhos' ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">Retrabalhos & Perdas</button>
            @endif
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="p-3 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-400 text-sm">{{ session('error') }}</div>
    @endif

    @if ($activeTab === 'estoque')
        @if (auth()->user()->hasPermission('inventory.move') || auth()->user()->isOwner())
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                <select wire:model="selectedItemId" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                    <option value="">Insumo / Material</option>
                    @foreach ($items as $it)
                        <option value="{{ $it->id }}">{{ $it->name }} (Disp: {{ $it->availableQty() }} {{ $it->unit }})</option>
                    @endforeach
                </select>
                <select wire:model="selectedOpId" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                    <option value="">OP de Destino</option>
                    @foreach ($ops as $op)
                        <option value="{{ $op->id }}">{{ $op->code }} — {{ $op->title }}</option>
                    @endforeach
                </select>
                <input wire:model="moveQty" type="number" step="0.5" placeholder="Quantidade" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <button wire:click="reserveStock" class="px-4 py-2 rounded-lg bg-primary text-white font-bold">Reservar para OP</button>
            </div>
        @endif

        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[var(--border-main)] uppercase text-[var(--text-muted)]">
                    <tr>
                        <th class="p-3">SKU / Insumo</th>
                        <th class="p-3">Físico</th>
                        <th class="p-3">Reservado</th>
                        <th class="p-3">Disponível</th>
                        <th class="p-3">Lote / Validade</th>
                        @if ($canSeeCosts) <th class="p-3">Custo Unit.</th> @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @foreach ($items as $it)
                        <tr>
                            <td class="p-3">
                                <div class="font-bold text-[var(--text-main)]">{{ $it->name }}</div>
                                <div class="text-[11px] font-mono text-[var(--text-muted)]">{{ $it->sku }} · {{ $it->category }}</div>
                            </td>
                            <td class="p-3">{{ $it->qty_on_hand }} {{ $it->unit }}</td>
                            <td class="p-3 text-amber-400 font-semibold">{{ $it->qty_reserved }} {{ $it->unit }}</td>
                            <td class="p-3 font-black {{ $it->isBelowMinimum() ? 'text-rose-400' : 'text-emerald-400' }}">
                                {{ $it->availableQty() }} {{ $it->unit }}
                                @if ($it->isBelowMinimum()) <span class="ml-1 text-[10px] uppercase">(Crítico)</span> @endif
                            </td>
                            <td class="p-3 text-[var(--text-muted)]">{{ $it->lot_number ?: '—' }} {{ $it->expires_at ? '· ' . $it->expires_at->format('d/m/Y') : '' }}</td>
                            @if ($canSeeCosts) <td class="p-3">R$ {{ number_format((float) $it->unit_cost, 2, ',', '.') }}</td> @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($activeTab === 'compras' && $canSeeCosts)
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[var(--border-main)] uppercase text-[var(--text-muted)]">
                    <tr>
                        <th class="p-3">Pedido Compra</th>
                        <th class="p-3">Fornecedor</th>
                        <th class="p-3">Descrição</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @foreach ($purchaseOrders as $po)
                        <tr>
                            <td class="p-3 font-mono font-bold text-primary">{{ $po->code }}</td>
                            <td class="p-3">{{ $po->supplier?->name }}</td>
                            <td class="p-3">{{ $po->description }} ({{ $po->quantity }})</td>
                            <td class="p-3 font-bold">R$ {{ number_format((float) $po->total_amount, 2, ',', '.') }}</td>
                            <td class="p-3 uppercase font-bold">{{ $po->status }}</td>
                            <td class="p-3 text-right">
                                @if ($po->status !== 'recebido')
                                    <button wire:click="receivePo({{ $po->id }})" class="px-3 py-1 rounded bg-emerald-600 text-white font-bold">Receber no Estoque</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($activeTab === 'qc' && $canInspect)
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 max-w-2xl space-y-3 text-xs">
            <h3 class="font-bold text-sm text-[var(--text-main)]">Inspeção de Controle de Qualidade (QC)</h3>
            <select wire:model="qcOpId" class="w-full rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <option value="">Selecione a OP para inspecionar</option>
                @foreach ($ops as $op)
                    <option value="{{ $op->id }}">{{ $op->code }} — {{ $op->title }} ({{ $op->pcp_stage }})</option>
                @endforeach
            </select>
            <input wire:model="qcNotes" type="text" placeholder="Observações da inspeção / defeito encontrado" class="w-full rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
            <div class="grid grid-cols-2 gap-2">
                <select wire:model="qcClassification" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                    <option value="impressao">Falha de Impressão</option>
                    <option value="arte">Falha de Arte</option>
                    <option value="acabamento">Falha de Acabamento</option>
                    <option value="maquina">Falha de Máquina</option>
                </select>
                <input wire:model="qcLostQty" type="number" step="0.5" placeholder="Material perdido (m²/un)" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
            </div>
            <div class="flex gap-3 pt-2">
                <button wire:click="submitQc(true)" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-bold">APROVAR (Liberar Expedição)</button>
                <button wire:click="submitQc(false)" class="px-4 py-2 rounded-lg bg-rose-600 text-white font-bold">REPROVAR (Gerar Retrabalho)</button>
            </div>
        </div>
    @endif

    @if ($activeTab === 'retrabalhos' && $canInspect)
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[var(--border-main)] uppercase text-[var(--text-muted)]">
                    <tr>
                        <th class="p-3">OP</th>
                        <th class="p-3">Classificação</th>
                        <th class="p-3">Motivo</th>
                        <th class="p-3">Perda</th>
                        @if ($canSeeCosts) <th class="p-3">Custo Est.</th> @endif
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @forelse ($reworks as $rw)
                        <tr>
                            <td class="p-3 font-mono font-bold text-primary">{{ $rw->productionOrder?->code }}</td>
                            <td class="p-3 uppercase">{{ $rw->classification }}</td>
                            <td class="p-3">{{ $rw->reason }}</td>
                            <td class="p-3">{{ $rw->material_lost_qty }}</td>
                            @if ($canSeeCosts) <td class="p-3 text-rose-400 font-bold">R$ {{ number_format((float) $rw->estimated_cost, 2, ',', '.') }}</td> @endif
                            <td class="p-3 font-bold uppercase">{{ $rw->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-4 text-center text-[var(--text-muted)]">Nenhum retrabalho registrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
