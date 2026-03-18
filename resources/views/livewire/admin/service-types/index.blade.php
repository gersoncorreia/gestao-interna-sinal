<div class="space-y-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-[var(--text-main)]">Tipos de Serviço</h2>
            <p class="text-[var(--text-muted)]">Gerencie o catálogo de serviços oferecidos.</p>
        </div>
        <button wire:click="openCreateModal" class="btn-primary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Novo Tipo de Serviço
        </button>
    </div>

    <!-- Filters -->
    <div class="card-v p-5 mb-6">
        <div class="max-w-md">
            <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Buscar Serviço</label>
            <input wire:model.live="search" type="text" placeholder="Nome..."
                class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition">
        </div>
    </div>

    <!-- Table -->
    <div class="card-v">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[var(--bg-main)] text-[var(--text-muted)] text-xs uppercase font-medium">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Nome</th>
                        <th class="px-6 py-4">Descrição</th>
                        <th class="px-6 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @forelse($serviceTypes as $type)
                    <tr class="hover:bg-[var(--bg-main)]/50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-primary">#{{ $type->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-[var(--text-main)] font-medium">{{ $type->name }}</td>
                        <td class="px-6 py-4 text-sm text-[var(--text-muted)] max-w-xs truncate">
                            {{ $type->description }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm flex gap-3">
                            <button wire:click="openEditModal({{ $type->id }})" class="text-[var(--text-muted)] hover:text-primary transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-[var(--text-muted)]">Nenhum serviço encontrado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[var(--border-main)]">
            {{ $serviceTypes->links() }}
        </div>
    </div>

    <!-- Modal Container -->
    <div x-data="{ open: @entangle('showModal') }"
        x-show="open"
        x-on:close-modal.window="open = false"
        class="fixed inset-0 z-[300] flex items-center justify-center p-4 sm:p-6"
        style="display: none;">

        <div x-show="open" class="modal-overlay" wire:click="showModal = false"></div>

        <div x-show="open" class="modal-content !max-w-md">
            <div class="modal-sticky-header">
                <h3 class="text-xl font-bold text-[var(--text-main)]">
                    {{ $selectedId ? 'Editar Serviço' : 'Novo Serviço' }}
                </h3>
                <button wire:click="showModal = false" class="text-[var(--text-muted)] hover:text-primary transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form wire:submit="save">
                <div class="modal-body space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Nome do Serviço</label>
                        <input wire:model="name" type="text" placeholder="Ex: Banner, Adesivo..."
                            class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition @error('name') border-danger @enderror">
                        @error('name') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Descrição</label>
                        <textarea wire:model="description" rows="3" placeholder="Detalhes do serviço..."
                            class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition @error('description') border-danger @enderror"></textarea>
                        @error('description') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="p-6 border-t border-[var(--border-main)] bg-[var(--bg-main)]/30 flex justify-end gap-3 rounded-b-xl">
                    <button type="button" wire:click="showModal = false" class="px-6 py-2 text-sm font-semibold text-[var(--text-muted)] hover:text-[var(--text-main)] transition">
                        Cancelar
                    </button>
                    <button type="submit" class="btn-primary">
                        {{ $selectedId ? 'Salvar Alterações' : 'Criar Serviço' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>