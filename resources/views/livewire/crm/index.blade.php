<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Funil Comercial</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">CRM — Pipeline de Oportunidades</h1>
        </div>
        @if (auth()->user()->hasPermission('crm.create'))
            <button wire:click="$set('showCreateModal', true)" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold">+ Novo Lead</button>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    <div class="flex gap-4 overflow-x-auto pb-4">
        @foreach ($stages as $stageKey => $stageLabel)
            @php $colLeads = $leadsByStage->get($stageKey, collect()); @endphp
            <div class="min-w-[270px] w-[270px] shrink-0 bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-3 space-y-3">
                <div class="flex items-center justify-between border-b border-[var(--border-main)] pb-2">
                    <span class="text-xs font-black uppercase text-[var(--text-main)]">{{ $stageLabel }}</span>
                    <span class="px-2 py-0.5 rounded bg-[var(--bg-main)] text-xs font-bold text-primary">{{ $colLeads->count() }}</span>
                </div>
                <div class="space-y-2">
                    @forelse ($colLeads as $lead)
                        <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-2">
                            <div class="font-bold text-xs text-[var(--text-main)]">{{ $lead->name }}</div>
                            @if ($lead->company_name)
                                <div class="text-[11px] text-[var(--text-muted)]">{{ $lead->company_name }} ({{ $lead->uf ?: '—' }})</div>
                            @endif
                            @if ($lead->estimated_value)
                                <div class="text-xs font-bold text-emerald-400">R$ {{ number_format((float) $lead->estimated_value, 2, ',', '.') }}</div>
                            @endif
                            @if ($lead->origin)
                                <div class="text-[10px] text-primary font-semibold uppercase">Origem: {{ $lead->origin }}</div>
                            @endif
                            @if ($canConvert && !in_array($lead->stage, ['ganho', 'perdido']))
                                <button wire:click="convertLeadToQuote({{ $lead->id }})" class="w-full py-1.5 rounded-lg bg-primary text-[#0B0F19] font-bold text-[11px] hover:opacity-90 transition">
                                    Gerar Orçamento →
                                </button>
                            @endif
                            @if (auth()->user()->hasPermission('crm.edit'))
                                <select wire:change="moveStage({{ $lead->id }}, $event.target.value)" class="w-full rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1 text-[11px] text-[var(--text-main)]">
                                    @foreach ($stages as $k => $lbl)
                                        <option value="{{ $k }}" @selected($lead->stage === $k)>Mover: {{ $lbl }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    @empty
                        <div class="text-[11px] text-[var(--text-muted)] text-center py-4">Vazio</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>

    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-md w-full p-6 space-y-3">
                <h3 class="font-bold text-lg text-[var(--text-main)]">Novo Lead</h3>
                <input wire:model="name" type="text" placeholder="Nome do contato / oportunidade" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <input wire:model="company_name" type="text" placeholder="Empresa / Construtora" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <div class="grid grid-cols-3 gap-2">
                    <input wire:model="whatsapp" type="text" placeholder="WhatsApp" class="col-span-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="uf" type="text" maxlength="2" placeholder="UF" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm uppercase text-[var(--text-main)]">
                </div>
                <input wire:model="estimated_value" type="number" step="0.01" placeholder="Valor potencial (R$)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <textarea wire:model="interest" rows="2" placeholder="Interesse / briefing inicial" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]"></textarea>
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('showCreateModal', false)" class="px-4 py-2 text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="createLead" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Salvar</button>
                </div>
            </div>
        </div>
    @endif
</div>
