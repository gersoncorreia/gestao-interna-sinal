<div class="flex flex-col h-full overflow-hidden">
    <div class="modal-sticky-header">
        <h3 class="text-xl font-bold text-[var(--text-main)]">{{ $isEdit ? 'Editar Ordem de Serviço' : 'Nova Ordem de Serviço' }}</h3>
        <button wire:click="$dispatch('close-modal')" class="text-[var(--text-muted)] hover:text-primary transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <form wire:submit="save" class="flex flex-col flex-grow overflow-hidden">
        <div class="modal-body overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Título -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1.5 tracking-wider font-medium">Título da OS</label>
                    <input wire:model="title" type="text" placeholder="Ex: Produção de Banner para Evento X"
                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition ring-offset-0 focus:ring-1 focus:ring-primary shadow-sm">
                    @error('title') <span class="text-danger text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- Tipo de Serviço -->
                <div>
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1.5 tracking-wider font-medium">Tipo de Serviço</label>
                    <select wire:model="service_type_id" class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition cursor-pointer shadow-sm">
                        <option value="">Selecione um tipo...</option>
                        @foreach($serviceTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('service_type_id') <span class="text-danger text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- Data Prevista -->
                <div>
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1.5 tracking-wider font-medium">Data de Conclusão</label>
                    <input wire:model="due_date" type="date"
                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition shadow-sm">
                    @error('due_date') <span class="text-danger text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- Descrição -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1.5 tracking-wider font-medium">Descrição Detalhada</label>
                    <textarea wire:model="description" rows="4" placeholder="Descreva os detalhes da solicitação..."
                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition resize-none shadow-sm"></textarea>
                    @error('description') <span class="text-danger text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- Upload de Arquivos -->
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1.5 tracking-wider font-medium">Anexar Documentos/Imagens</label>
                    <div class="relative">
                        <input type="file" wire:model="attachments" multiple class="hidden" id="attachments-input">
                        <label for="attachments-input" class="flex items-center justify-center w-full px-4 py-4 border-2 border-dashed border-[var(--border-main)] rounded-lg cursor-pointer hover:border-primary hover:bg-primary/5 transition-all group">
                            <div class="text-center">
                                <svg class="w-8 h-8 mx-auto text-[var(--text-muted)] group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                <p class="mt-2 text-sm text-[var(--text-muted)] group-hover:text-primary transition-colors font-medium">Clique para selecionar arquivos ou arraste e solte</p>
                                <p class="mt-1 text-xs text-[var(--text-muted)] uppercase tracking-widest font-bold opacity-50">Máximo 10MB por arquivo</p>
                            </div>
                        </label>
                    </div>

                    @error('attachments.*') <span class="text-danger text-xs mt-1 block font-medium">{{ $message }}</span> @enderror

                    <!-- Lista de arquivos selecionados -->
                    @if($attachments)
                    <div class="mt-4 space-y-2">
                        <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">Arquivos Selecionados:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($attachments as $index => $file)
                            <div class="flex items-center justify-between p-2 bg-[var(--bg-card)] border border-[var(--border-main)] rounded text-xs text-[var(--text-main)] transition-all hover:border-primary">
                                <span class="truncate flex-1 pr-4">{{ $file->getClientOriginalName() }}</span>
                                <button type="button" wire:click="unset('attachments.{{ $index }}')" class="text-danger hover:text-danger/80 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div wire:loading wire:target="attachments" class="mt-2">
                        <div class="flex items-center gap-2 text-primary text-xs font-bold animate-pulse">
                            <svg class="animate-spin h-3 w-3" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Enviando arquivos para o servidor...
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" wire:click="$dispatch('close-modal')" class="px-4 py-2 text-sm text-[var(--text-muted)] hover:text-[var(--text-main)] transition font-medium">Cancelar</button>
            <button type="submit" class="btn-primary flex items-center gap-2">
                <span wire:loading.remove wire:target="save">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </span>
                <svg wire:loading wire:target="save" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ $isEdit ? 'Salvar Alterações' : 'Criar Ordem de Serviço' }}
            </button>
        </div>
    </form>
</div>