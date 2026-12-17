<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Fase 6 — Inteligência, Automações & Pós-venda</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">IA Gerencial, Automações, WhatsApp & NPS</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['ia' => 'IA Gerencial', 'automacoes' => 'Automações', 'whatsapp' => 'WhatsApp & Logs', 'posvenda' => 'Pós-venda / NPS', 'previsao' => 'Previsão Demanda'] as $k => $lbl)
                <button wire:click="$set('activeTab', '{{ $k }}')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === $k ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">{{ $lbl }}</button>
            @endforeach
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    @if ($activeTab === 'ia')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4 max-w-3xl">
            <h3 class="font-bold text-[var(--text-main)]">Assistente IA Gerencial (Consulta apenas dados permitidos ao seu perfil)</h3>
            <div class="flex gap-2">
                <input wire:model="question" type="text" placeholder="Ex: Quais pedidos estão atrasados? Qual produto dá maior margem? Quanto ACM preciso comprar?" class="flex-1 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                <button wire:click="askAi" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Consultar</button>
            </div>
            @if ($answer)
                <div class="p-4 rounded-lg bg-primary/10 border border-primary/30 text-sm text-[var(--text-main)]">{{ $answer }}</div>
            @endif
        </div>
    @endif

    @if ($activeTab === 'automacoes')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
            <input wire:model="ruleName" type="text" placeholder="Nome da regra (QUANDO -> SE -> ENTÃO)" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
            <select wire:model="ruleTrigger" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <option value="quote.stale_2d">QUANDO orçamento sem resposta 2d</option>
                <option value="artwork.approved">QUANDO arte aprovada</option>
                <option value="stock.below_min">QUANDO estoque abaixo do mínimo</option>
                <option value="delivery.completed">QUANDO entrega concluída</option>
            </select>
            <select wire:model="ruleAction" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <option value="create_task">ENTÃO criar tarefa follow-up</option>
                <option value="release_prepress">ENTÃO liberar pré-impressão</option>
                <option value="send_whatsapp_template">ENTÃO enfileirar template WhatsApp</option>
            </select>
            <button wire:click="createAutomation" class="px-4 py-2 rounded-lg bg-primary text-white font-bold">+ Criar Regra</button>
        </div>
        <div class="space-y-2">
            @foreach ($rules as $r)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-[var(--text-main)]">{{ $r->name }}</div>
                        <div class="text-[var(--text-muted)]">Gatilho: <code>{{ $r->trigger_event }}</code> → Ação: <code>{{ $r->action_type }}</code> · Execuções: {{ $r->executions_count }}</div>
                    </div>
                    <button wire:click="executeAutomation({{ $r->id }})" class="px-3 py-1.5 rounded bg-primary/20 text-primary font-bold">Testar Regra</button>
                </div>
            @endforeach
        </div>
    @endif

    @if ($activeTab === 'whatsapp')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-2 text-xs">
            <div class="text-[var(--text-muted)] mb-2">Fila segura de templates WhatsApp Business API (modo demonstração — sem disparos externos pagos).</div>
            @forelse ($messages as $m)
                <div class="py-2 border-b border-[var(--border-main)] flex justify-between">
                    <div><strong>[{{ $m->channel }}]</strong> {{ $m->body }}</div>
                    <span class="text-[var(--text-muted)]">{{ $m->status }} · {{ $m->created_at?->format('d/m H:i') }}</span>
                </div>
            @empty
                <div class="text-[var(--text-muted)]">Nenhuma mensagem enfileirada.</div>
            @endforelse
        </div>
    @endif

    @if ($activeTab === 'posvenda')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-3">
                <h3 class="font-bold text-sm text-primary">Registrar Avaliação NPS (0 a 10)</h3>
                <select wire:model="npsCustomerId" class="w-full rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                    <option value="">Selecione o Cliente</option>
                    @foreach ($customers as $c) <option value="{{ $c->id }}">{{ $c->displayName() }}</option> @endforeach
                </select>
                <input wire:model="npsScore" type="number" min="0" max="10" class="w-full rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <input wire:model="npsComment" type="text" placeholder="Comentário do cliente" class="w-full rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <button wire:click="recordNps" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-bold">Salvar NPS</button>
            </div>
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 space-y-3">
                <h3 class="font-bold text-sm text-rose-400">Abrir Protocolo de Reclamação</h3>
                <input wire:model="complaintTitle" type="text" placeholder="Descrição da ocorrência pós-venda" class="w-full rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <button wire:click="openComplaint" class="px-4 py-2 rounded-lg bg-rose-600 text-white font-bold">Abrir Protocolo</button>
                <div class="pt-2 space-y-1">
                    @foreach ($complaints as $comp)
                        <div class="p-2 rounded bg-[var(--bg-main)]"><strong>{{ $comp->protocol }}</strong> — {{ $comp->title }} ({{ $comp->status }})</div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if ($activeTab === 'previsao')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-3 text-xs">
            <div class="font-bold text-sm text-primary">Previsão de Demanda (Obras abertas: {{ $forecast['open_signage_m2'] }} m² pendentes)</div>
            @foreach ($forecast['items'] as $row)
                <div class="flex justify-between py-2 border-b border-[var(--border-main)]">
                    <span class="font-semibold text-[var(--text-main)]">{{ $row['name'] }}</span>
                    <span>Disp: {{ $row['available'] }} {{ $row['unit'] }} · Necessidade est.: {{ $row['projected_need'] }} · <strong class="{{ $row['suggested_purchase'] > 0 ? 'text-amber-400' : 'text-emerald-400' }}">Comprar: {{ $row['suggested_purchase'] }} {{ $row['unit'] }}</strong></span>
                </div>
            @endforeach
        </div>
    @endif
</div>
