<div class="space-y-5" x-data @keydown.escape.window="$wire.closeLeadModal()">
    {{-- Cabeçalho + Busca + KPIs compactos --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Funil Comercial</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">CRM — Pipeline de Oportunidades</h1>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
            <div class="relative w-full sm:w-64">
                <input
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="Buscar lead, empresa, UF..."
                    class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] pl-3 pr-8 py-2 text-xs text-[var(--text-main)] focus:outline-none focus:border-primary"
                >
                @if ($search !== '')
                    <button wire:click="$set('search', '')" type="button" class="absolute right-2.5 top-2 text-xs text-[var(--text-muted)] hover:text-[var(--text-main)]">✕</button>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <div class="px-3 py-1.5 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)]">
                    <span class="text-[var(--text-muted)]">Em aberto:</span>
                    <strong class="text-[var(--text-main)] ml-1">{{ $metrics['open_count'] }}</strong>
                    <span class="text-emerald-400 font-bold ml-1.5">R$ {{ number_format($metrics['open_value'], 2, ',', '.') }}</span>
                </div>
                <div class="px-3 py-1.5 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)]">
                    <span class="text-[var(--text-muted)]">Ganhos:</span>
                    <strong class="text-emerald-400 ml-1">{{ $metrics['won_count'] }}</strong>
                </div>
            </div>

            @if (auth()->user()->hasPermission('crm.create'))
                <button wire:click="$set('showCreateModal', true)" class="px-4 py-2 rounded-lg bg-primary text-[#0B0F19] text-xs font-black hover:opacity-90 transition cursor-pointer">
                    + Novo Lead
                </button>
            @endif
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    @php
        $stageAccents = [
            'novo_lead' => 'border-t-sky-500',
            'primeiro_contato' => 'border-t-indigo-500',
            'briefing' => 'border-t-violet-500',
            'orcamento' => 'border-t-amber-500',
            'proposta_enviada' => 'border-t-orange-500',
            'negociacao' => 'border-t-primary',
            'aguardando_decisao' => 'border-t-cyan-500',
            'ganho' => 'border-t-emerald-500',
        ];
    @endphp

    {{-- Grade 4 etapas por linha (2 linhas × 4 colunas = 100% visível sem rolagem horizontal) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ($activeStages as $stageKey => $stageLabel)
            @php
                $colLeads = $leadsByStage->get($stageKey, collect());
                $colTotal = (float) $colLeads->sum('estimated_value');
                $accent = $stageAccents[$stageKey] ?? 'border-t-primary';
            @endphp
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] border-t-2 {{ $accent }} rounded-lg p-3 flex flex-col">
                {{-- Cabeçalho da etapa --}}
                <div class="flex items-start justify-between gap-2 border-b border-[var(--border-main)] pb-2.5 mb-2.5">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-mono text-[var(--text-muted)]">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-xs font-black uppercase tracking-wide text-[var(--text-main)] truncate">{{ $stageLabel }}</span>
                        </div>
                        <div class="text-[11px] font-semibold mt-0.5 {{ $colTotal > 0 ? 'text-emerald-400' : 'text-[var(--text-muted)]' }}">
                            R$ {{ number_format($colTotal, 2, ',', '.') }}
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-black text-primary shrink-0">
                        {{ $colLeads->count() }}
                    </span>
                </div>

                {{-- Lista rolável interna com cards enxutos --}}
                <div class="crm-scroll h-[240px] overflow-y-auto pr-1 space-y-2">
                    @forelse ($colLeads as $lead)
                        <button
                            type="button"
                            wire:click="openLeadModal({{ $lead->id }})"
                            class="w-full text-left p-2.5 rounded-md bg-[var(--bg-main)] border border-[var(--border-main)] hover:border-primary/70 hover:bg-[var(--bg-main)]/80 transition group cursor-pointer"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-xs text-[var(--text-main)] group-hover:text-primary transition truncate">
                                    {{ $lead->name }}
                                </span>
                                <span class="text-[10px] text-[var(--text-muted)] shrink-0">↗</span>
                            </div>

                            @if ($lead->company_name || $lead->uf)
                                <div class="text-[11px] text-[var(--text-muted)] truncate mt-0.5">
                                    {{ $lead->company_name ?: 'Pessoa Física' }}@if($lead->uf) · {{ $lead->uf }}@endif
                                </div>
                            @endif

                            <div class="flex items-center justify-between gap-2 mt-2 pt-1.5 border-t border-[var(--border-main)]/60">
                                <span class="text-[11px] font-bold {{ $lead->estimated_value ? 'text-emerald-400' : 'text-[var(--text-muted)]' }}">
                                    {{ $lead->estimated_value ? 'R$ ' . number_format((float) $lead->estimated_value, 2, ',', '.') : 'A estimar' }}
                                </span>
                                @if ($lead->origin)
                                    <span class="text-[9px] uppercase font-bold px-1.5 py-0.5 rounded bg-primary/10 text-primary truncate max-w-[110px]">
                                        {{ $lead->origin }}
                                    </span>
                                @endif
                            </div>
                        </button>
                    @empty
                        <div class="h-full flex items-center justify-center text-[11px] text-[var(--text-muted)]/70">
                            Nenhuma oportunidade
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>

    {{-- Gaveta discreta para Leads Perdidos (mantém o grid principal simétrico 4×2) --}}
    <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-lg overflow-hidden">
        <button
            type="button"
            wire:click="$toggle('showLostDrawer')"
            class="w-full px-4 py-2.5 flex items-center justify-between text-left hover:bg-[var(--bg-main)]/40 transition cursor-pointer"
        >
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                <span class="text-xs font-black uppercase tracking-wide text-[var(--text-main)]">Oportunidades Perdidas</span>
                <span class="px-2 py-0.5 rounded bg-rose-500/15 text-rose-400 text-[11px] font-bold">{{ $lostLeads->count() }}</span>
            </div>
            <span class="text-xs text-[var(--text-muted)]">{{ $showLostDrawer ? 'Ocultar ▲' : 'Visualizar ▼' }}</span>
        </button>

        @if ($showLostDrawer)
            <div class="border-t border-[var(--border-main)] p-3">
                @if ($lostLeads->isEmpty())
                    <p class="text-xs text-[var(--text-muted)] text-center py-3">Nenhuma oportunidade marcada como perdida.</p>
                @else
                    <div class="crm-scroll max-h-[180px] overflow-y-auto grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-2.5 pr-1">
                        @foreach ($lostLeads as $lead)
                            <button
                                type="button"
                                wire:click="openLeadModal({{ $lead->id }})"
                                class="text-left p-2.5 rounded-md bg-[var(--bg-main)] border border-rose-500/25 hover:border-rose-400 transition cursor-pointer"
                            >
                                <div class="font-bold text-xs text-[var(--text-main)] truncate">{{ $lead->name }}</div>
                                <div class="text-[11px] text-[var(--text-muted)] truncate">{{ $lead->company_name ?: '—' }}</div>
                                @if ($lead->loss_reason)
                                    <div class="text-[10px] text-rose-400 truncate mt-1">Motivo: {{ $lead->loss_reason }}</div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- Modal de Detalhes e Ações do Lead --}}
    @if ($selectedLead)
        @php
            $waDigits = preg_replace('/\D+/', '', (string) $selectedLead->whatsapp);
            if ($waDigits !== '' && strlen($waDigits) <= 11) {
                $waDigits = '55' . $waDigits;
            }
        @endphp
        <div class="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4" wire:click.self="closeLeadModal">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto crm-scroll shadow-2xl">
                {{-- Header do Modal --}}
                <div class="flex items-start justify-between gap-4 p-5 border-b border-[var(--border-main)]">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-primary/15 text-primary text-[10px] font-black uppercase">
                                {{ $stages[$selectedLead->stage] ?? $selectedLead->stage }}
                            </span>
                            @if ($selectedLead->origin)
                                <span class="text-[11px] text-[var(--text-muted)]">Origem: <strong class="text-[var(--text-main)]">{{ $selectedLead->origin }}</strong></span>
                            @endif
                            <span class="text-[11px] text-[var(--text-muted)]">· Criado em {{ $selectedLead->created_at?->format('d/m/Y H:i') }}</span>
                        </div>
                        <h3 class="text-lg font-black text-[var(--text-main)] mt-1.5">{{ $selectedLead->name }}</h3>
                        <p class="text-xs text-[var(--text-muted)]">
                            {{ $selectedLead->company_name ?: 'Contato Individual' }}
                            @if ($selectedLead->owner)
                                · Responsável: <strong class="text-[var(--text-main)]">{{ $selectedLead->owner->name }}</strong>
                            @endif
                        </p>
                    </div>
                    <button wire:click="closeLeadModal" type="button" class="px-2.5 py-1 rounded-md text-sm text-[var(--text-muted)] hover:text-[var(--text-main)] hover:bg-[var(--bg-main)] cursor-pointer">✕</button>
                </div>

                {{-- Corpo do Modal --}}
                <div class="p-5 space-y-4">
                    {{-- Barra de Ações Rápidas --}}
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($waDigits !== '')
                            <a
                                href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Olá ' . $selectedLead->name . ', tudo bem? Aqui é da SINAL Engenharia Visual sobre sua oportunidade.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition"
                            >
                                Abrir WhatsApp ↗
                            </a>
                        @endif

                        @if ($canConvert && ! in_array($selectedLead->stage, ['ganho', 'perdido']))
                            <button
                                wire:click="convertLeadToQuote({{ $selectedLead->id }})"
                                type="button"
                                class="px-4 py-2 rounded-lg bg-primary text-[#0B0F19] text-xs font-black hover:opacity-90 transition cursor-pointer"
                            >
                                Gerar Orçamento →
                            </button>
                        @endif

                        @if ($selectedLead->customer)
                            <span class="px-3 py-1.5 rounded-lg bg-sky-500/15 border border-sky-500/30 text-sky-300 text-xs font-semibold">
                                Cliente vinculado: {{ $selectedLead->customer->code }} — {{ $selectedLead->customer->trade_name }}
                            </span>
                        @endif
                    </div>

                    {{-- Formulário de Detalhes / Atualização --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Etapa do Funil</label>
                            <select wire:model="editStage" @disabled(! $canEdit) class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                                @foreach ($stages as $k => $lbl)
                                    <option value="{{ $k }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Valor Potencial (R$)</label>
                            <input wire:model="editEstimatedValue" @disabled(! $canEdit) type="number" step="0.01" placeholder="0,00" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">WhatsApp</label>
                            <input wire:model="editWhatsapp" @disabled(! $canEdit) type="text" placeholder="(68) 99999-0000" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">E-mail</label>
                            <input wire:model="editEmail" @disabled(! $canEdit) type="email" placeholder="contato@empresa.com.br" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Cidade</label>
                            <input wire:model="editCity" @disabled(! $canEdit) type="text" placeholder="Rio Branco" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">UF</label>
                            <input wire:model="editUf" @disabled(! $canEdit) type="text" maxlength="2" placeholder="AC" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs uppercase text-[var(--text-main)]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Briefing / Interesse Detalhado</label>
                        <textarea wire:model="editInterest" @disabled(! $canEdit) rows="3" placeholder="Detalhes do pedido, medidas, quantidade de placas, prazo..." class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Próxima Atividade (Data/Hora)</label>
                            <input wire:model="editNextActivityAt" @disabled(! $canEdit) type="datetime-local" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Anotação da Próxima Atividade</label>
                            <input wire:model="editNextActivityNotes" @disabled(! $canEdit) type="text" placeholder="Ex.: Retornar ligação com proposta V2" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        </div>
                    </div>

                    @if ($editStage === 'perdido')
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-rose-400 mb-1">Motivo da Perda</label>
                            <input wire:model="editLossReason" @disabled(! $canEdit) type="text" placeholder="Ex.: Preço, prazo, licitação cancelada..." class="w-full rounded-lg bg-[var(--bg-main)] border border-rose-500/40 px-3 py-2 text-xs text-[var(--text-main)]">
                        </div>
                    @endif

                    @if ($selectedLead->last_contact_at)
                        <div class="text-[11px] text-[var(--text-muted)]">
                            Última interação registrada em: <strong class="text-[var(--text-main)]">{{ $selectedLead->last_contact_at->format('d/m/Y H:i') }}</strong>
                        </div>
                    @endif
                </div>

                {{-- Rodapé do Modal --}}
                <div class="flex items-center justify-end gap-2 px-5 py-3.5 border-t border-[var(--border-main)] bg-[var(--bg-main)]/40">
                    <button wire:click="closeLeadModal" type="button" class="px-4 py-2 rounded-lg text-xs text-[var(--text-muted)] hover:text-[var(--text-main)] cursor-pointer">
                        Fechar
                    </button>
                    @if ($canEdit)
                        <button wire:click="updateSelectedLead" type="button" class="px-4 py-2 rounded-lg bg-primary text-[#0B0F19] text-xs font-black hover:opacity-90 transition cursor-pointer">
                            Salvar Alterações
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Modal de Criação de Novo Lead --}}
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-4" wire:click.self="$set('showCreateModal', false)">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-md w-full p-6 space-y-3 shadow-2xl">
                <h3 class="font-bold text-lg text-[var(--text-main)]">Novo Lead</h3>
                <input wire:model="name" type="text" placeholder="Nome do contato / oportunidade *" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                @error('name') <span class="text-xs text-rose-400">{{ $message }}</span> @enderror
                <input wire:model="company_name" type="text" placeholder="Empresa / Construtora" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <div class="grid grid-cols-3 gap-2">
                    <input wire:model="whatsapp" type="text" placeholder="WhatsApp" class="col-span-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="uf" type="text" maxlength="2" placeholder="UF" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm uppercase text-[var(--text-main)]">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input wire:model="email" type="email" placeholder="E-mail" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="city" type="text" placeholder="Cidade" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                </div>
                <input wire:model="estimated_value" type="number" step="0.01" placeholder="Valor potencial (R$)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <textarea wire:model="interest" rows="2" placeholder="Interesse / briefing inicial" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('showCreateModal', false)" type="button" class="px-4 py-2 text-xs text-[var(--text-muted)] cursor-pointer">Cancelar</button>
                    <button wire:click="createLead" type="button" class="px-4 py-2 rounded-lg bg-primary text-[#0B0F19] text-xs font-black cursor-pointer">Salvar</button>
                </div>
            </div>
        </div>
    @endif
</div>
