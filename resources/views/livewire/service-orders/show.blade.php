<div class="flex flex-col h-full overflow-hidden">
    @if($isModal)
    <div class="modal-sticky-header">
        <h3 class="text-xl font-bold text-[var(--text-main)]">Detalhes da Ordem de Serviço #{{ $os->id }}</h3>
        <button wire:click="$dispatch('close-modal')" class="text-[var(--text-muted)] hover:text-primary transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    @else
    <div class="p-6">
        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('service-orders.index') }}" wire:navigate class="p-2 bg-[var(--bg-card)] border border-[var(--border-main)] rounded text-[var(--text-muted)] hover:text-primary transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-[var(--text-main)]">OS #{{ $os->id }}</h2>
                    <p class="text-[var(--text-muted)]">{{ $os->title }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="modal-body overflow-y-auto space-y-8">
        <!-- Section: General Information -->
        <section>
            <h3 class="text-lg font-bold text-[var(--text-main)] mb-6 border-b border-[var(--border-dark)] pb-3">Informações Gerais</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div>
                    <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider mb-1">Solicitante</p>
                    <p class="text-sm font-semibold text-[var(--text-main)]">{{ $os->creator->name }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider mb-1">Tipo de Serviço</p>
                    <p class="text-sm font-semibold text-[var(--text-main)]">{{ $os->serviceType->name }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider mb-1">Data de Criação</p>
                    <p class="text-sm font-semibold text-[var(--text-main)]">{{ $os->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider mb-1">Previsão</p>
                    <p class="text-sm font-semibold text-[var(--text-main)]">{{ $os->due_date ? $os->due_date->format('d/m/Y') : '---' }}</p>
                </div>
            </div>
            <div class="mt-8">
                <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider mb-3">Descrição do Serviço</p>
                <div class="bg-[var(--bg-main)] p-4 rounded-lg text-sm text-[var(--text-main)] whitespace-pre-line leading-relaxed border border-[var(--border-main)] shadow-inner">
                    {{ $os->description }}
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pt-8 border-t border-[var(--border-dark)]">
            <!-- Section: Approval Flow -->
            <section>
                <h3 class="text-lg font-bold text-[var(--text-main)] mb-6">Fluxo de Aprovação</h3>
                <livewire:service-orders.approval-flow :os="$os" />
            </section>

            <!-- Section: History & Attachments -->
            <div class="space-y-8">
                <section>
                    <h3 class="text-lg font-bold text-[var(--text-main)] mb-6">Histórico</h3>
                    <div class="space-y-6">
                        @foreach($os->history as $log)
                        <div class="relative pl-6 border-l-2 border-[var(--border-main)]">
                            <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-primary border-2 border-[var(--bg-card)]"></div>
                            <div>
                                <p class="text-sm font-bold text-[var(--text-main)]">{{ $log->action_type }}</p>
                                <p class="text-xs text-[var(--text-muted)]">{{ $log->action_date->format('d/m/Y H:i') }} • {{ $log->user->name }}</p>
                                @if($log->notes)
                                <p class="text-xs text-[var(--text-muted)] mt-2 italic">"{{ $log->notes }}"</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                <section>
                    <h3 class="text-lg font-bold text-[var(--text-main)] mb-6">Anexos</h3>
                    <div class="space-y-3">
                        @forelse($os->attachments as $attachment)
                        <div class="flex items-center justify-between p-2 bg-[var(--bg-main)] rounded hover:bg-primary/10 transition border border-[var(--border-main)]">
                            <span class="text-sm truncate text-[var(--text-main)] flex-1 pr-2">{{ $attachment->file_name }}</span>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-[var(--text-muted)]">{{ $attachment->uploader->name }}</span>
                                <button wire:click="download({{ $attachment->id }})" class="text-primary hover:text-primary/80 transition" title="Baixar Arquivo">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-[var(--text-muted)] text-center italic">Nenhum anexo disponível.</p>
                        @endforelse

                        <div class="mt-4 relative">
                            <input type="file" wire:model="newAttachments" multiple class="hidden" id="details-upload-input">
                            <label for="details-upload-input" class="w-full inline-flex items-center justify-center gap-2 py-2 border-2 border-dashed border-[var(--border-main)] rounded text-[var(--text-muted)] text-xs hover:border-primary hover:text-primary transition cursor-pointer font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Adicionar Anexos
                            </label>

                            <div wire:loading wire:target="newAttachments" class="mt-2 text-center">
                                <div class="flex items-center justify-center gap-2 text-primary text-[10px] font-bold animate-pulse">
                                    <svg class="animate-spin h-3 w-3" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Sincronizando arquivos...
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>