<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Fase 4 — Entrega & Campo Interestadual</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Expedição, Entregas & Implantação por Ponto</h1>
        </div>
        <div class="flex gap-2">
            <button wire:click="$set('activeTab', 'expedicao')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === 'expedicao' ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">Expedição & Comprovantes</button>
            <button wire:click="$set('activeTab', 'implantacao')" class="px-3 py-2 rounded-lg text-xs font-bold {{ $activeTab === 'implantacao' ? 'bg-primary text-white' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)]' }}">Implantação em Campo</button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    @if ($activeTab === 'expedicao')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 grid grid-cols-1 md:grid-cols-5 gap-3 text-xs">
            <select wire:model="projectId" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <option value="">Obra / Projeto</option>
                @foreach ($projects as $p) <option value="{{ $p->id }}">{{ $p->code }} — {{ $p->name }}</option> @endforeach
            </select>
            <select wire:model="modality" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
                <option value="transportadora">Transportadora</option>
                <option value="entrega_propria">Entrega Própria</option>
                <option value="retirada">Retirada</option>
                <option value="instalacao">Equipe de Instalação</option>
            </select>
            <input wire:model="destinationUf" type="text" maxlength="2" placeholder="UF" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 uppercase">
            <input wire:model="destinationCity" type="text" placeholder="Cidade destino" class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2">
            <button wire:click="createShipment" class="px-4 py-2 rounded-lg bg-primary text-white font-bold">+ Criar Expedição</button>
        </div>

        <div class="space-y-3">
            @foreach ($shipments as $s)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div>
                        <div class="font-mono font-black text-primary">{{ $s->code }} · {{ $s->destination_uf }} {{ $s->destination_city ? '- ' . $s->destination_city : '' }}</div>
                        <div class="text-[var(--text-main)] font-semibold">{{ $s->project?->name ?? 'Entrega Avulsa' }} · {{ $s->volumes }} volume(s) · {{ $s->modality }}</div>
                        @if ($s->delivered_at)
                            <div class="text-emerald-400">Entregue em {{ $s->delivered_at->format('d/m/Y H:i') }} — Recebido por: {{ $s->receiver_name }}</div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 rounded uppercase font-bold bg-[var(--bg-main)]">{{ $s->status }}</span>
                        @if ($s->status !== 'entregue')
                            <button wire:click="confirmDelivery({{ $s->id }})" class="px-3 py-1.5 rounded bg-emerald-600 text-white font-bold">Registrar Comprovante</button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($activeTab === 'implantacao')
        <div class="space-y-3">
            @foreach ($installations as $inst)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-4 flex flex-col md:flex-row md:items-center justify-between gap-3 text-xs">
                    <div>
                        <div class="font-mono font-black text-primary">{{ $inst->code }} · UF: {{ $inst->uf }} · Ponto: {{ $inst->point?->point_code ?? '—' }}</div>
                        <div class="font-bold text-[var(--text-main)]">{{ $inst->location_description }}</div>
                        <div class="text-[var(--text-muted)]">
                            Checklist: Antes {{ $inst->checklist_before ? '✓' : '○' }} · Durante {{ $inst->checklist_during ? '✓' : '○' }} · Depois {{ $inst->checklist_after ? '✓' : '○' }}
                            · Implantadas: <strong>{{ $inst->qty_installed }}</strong>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-1">
                            @if ($inst->photo_before_path) <a href="{{ asset('storage/' . $inst->photo_before_path) }}" target="_blank" class="text-primary font-bold hover:underline">Foto Antes ↗</a> @endif
                            @if ($inst->photo_during_path) <a href="{{ asset('storage/' . $inst->photo_during_path) }}" target="_blank" class="text-primary font-bold hover:underline">Foto Durante ↗</a> @endif
                            @if ($inst->photo_after_path) <a href="{{ asset('storage/' . $inst->photo_after_path) }}" target="_blank" class="text-emerald-400 font-bold hover:underline">Foto Depois ↗</a> @endif
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-1 rounded uppercase font-bold bg-primary/15 text-primary">{{ $inst->status }}</span>
                        <button wire:click="$set('photoInstId', {{ $inst->id }})" class="px-3 py-1.5 rounded bg-[var(--bg-main)] border border-[var(--border-main)] font-bold">Fotos A/D/D</button>
                        @if ($inst->status !== 'aceita')
                            <button wire:click="completeInstallation({{ $inst->id }}, 'concluida')" class="px-3 py-1.5 rounded bg-sky-600 text-white font-bold">Concluir Campo</button>
                            <button wire:click="completeInstallation({{ $inst->id }}, 'aceita')" class="px-3 py-1.5 rounded bg-emerald-600 text-white font-bold">Registrar Aceite Final</button>
                        @endif
                    </div>
                </div>
                @if ($photoInstId === $inst->id)
                    <div class="p-4 rounded-xl bg-[var(--bg-main)] border border-primary/40 grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                        <div><label class="text-[var(--text-muted)]">Foto Antes</label><input type="file" wire:model="photoBefore" accept="image/*" class="w-full mt-1"></div>
                        <div><label class="text-[var(--text-muted)]">Foto Durante</label><input type="file" wire:model="photoDuring" accept="image/*" class="w-full mt-1"></div>
                        <div><label class="text-[var(--text-muted)]">Foto Depois</label><input type="file" wire:model="photoAfter" accept="image/*" class="w-full mt-1"></div>
                        <div class="flex flex-col justify-end gap-2">
                            <input wire:model="fieldOccurrence" type="text" placeholder="Ocorrência / pendência (opcional)" class="rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1.5">
                            <button wire:click="saveFieldPhotos({{ $inst->id }})" class="btn-primary text-xs">Salvar Evidências</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
