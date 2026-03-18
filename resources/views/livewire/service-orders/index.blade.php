<div>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-[var(--text-main)]">Ordens de Serviço</h2>
            <p class="text-[var(--text-muted)]">Gerencie todas as ordens de serviço internas.</p>
        </div>
        <button wire:click="openCreateModal" class="btn-primary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nova OS
        </button>
    </div>

    <!-- Filters Card -->
    <div class="card-v p-5 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Buscar</label>
                <input wire:model.live="search" type="text" placeholder="ID ou Título..."
                    class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Status</label>
                <select wire:model.live="status"
                    class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition cursor-pointer">
                    <option value="">Todos os Status</option>
                    <option value="Em Criação">Em Criação</option>
                    <option value="Aguardando Aprovação da Arte">Aguardando Aprovação da Arte</option>
                    <option value="Em Produção">Em Produção</option>
                    <option value="Aguardando Aprovação da Gerência">Aguardando Aprovação da Gerência</option>
                    <option value="Concluída">Concluída</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card-v">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[var(--bg-main)] text-[var(--text-muted)] text-xs uppercase font-medium transition-colors">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Título</th>
                        <th class="px-6 py-4">Tipo</th>
                        <th class="px-6 py-4">Solicitante</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Criado em</th>
                        <th class="px-6 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)] transition-colors">
                    @forelse($serviceOrders as $os)
                    <tr class="hover:bg-[var(--bg-main)]/50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-primary">#{{ $os->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-[var(--text-main)] font-medium">{{ $os->title }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[var(--text-muted)]">{{ $os->serviceType->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[var(--text-muted)]">{{ $os->creator->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $os->status === 'Concluída' ? 'bg-success/10 text-success' : 
                                       ($os->status === 'Em Produção' ? 'bg-info/10 text-info' : 'bg-warning/10 text-warning') }}">
                                {{ $os->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[var(--text-muted)]">{{ $os->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm flex gap-3">
                            <button wire:click="openShowModal({{ $os->id }})" class="text-[var(--text-muted)] hover:text-primary transition" title="Ver Detalhes">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                            <button wire:click="openEditModal({{ $os->id }})" class="text-[var(--text-muted)] hover:text-success transition" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-[var(--text-muted)]">Nenhuma ordem de serviço encontrada.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[var(--border-main)] transition-colors">
            {{ $serviceOrders->links() }}
        </div>
    </div>

    <!-- Modal Container -->
    <div x-data="{ open: @entangle('showModal') }"
        x-show="open"
        x-on:close-modal.window="open = false"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
        style="display: none;">

        <!-- Overlay -->
        <div x-show="open"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="modal-overlay"
            wire:click="closeModal"></div>

        <!-- Modal Content -->
        <div x-show="open"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="modal-content">

            @if($showModal)
            <div class="flex flex-col h-full overflow-hidden">
                @if($modalMode === 'form')
                <livewire:service-orders.form :osId="$selectedOsId" :key="'os-form-'.$selectedOsId" />
                @else
                <livewire:service-orders.show :id="$selectedOsId" :key="'os-show-'.$selectedOsId" :isModal="true" />
                @endif
            </div>
            @endif
        </div>
    </div>
</div>