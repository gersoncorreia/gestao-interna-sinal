<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-[var(--text-main)]">Dashboard Overview</h2>
        <p class="text-[var(--text-muted)]">Acompanhamento em tempo real das Ordens de Serviço.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <!-- Total OS -->
        <div class="card-v p-5 flex items-center gap-4">
            <div class="p-3 bg-primary/10 rounded-lg">
                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-[var(--text-muted)]">Total de OS</p>
                <h4 class="text-xl font-bold text-[var(--text-main)]">{{ $stats['total'] }}</h4>
            </div>
        </div>

        <!-- Pending Art -->
        <div class="card-v p-5 flex items-center gap-4">
            <div class="p-3 bg-warning/10 rounded-lg">
                <svg class="w-6 h-6 text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-[var(--text-muted)]">Arte Pendente</p>
                <h4 class="text-xl font-bold text-[var(--text-main)]">{{ $stats['pending_art'] }}</h4>
            </div>
        </div>

        <!-- In Production -->
        <div class="card-v p-5 flex items-center gap-4">
            <div class="p-3 bg-info/10 rounded-lg">
                <svg class="w-6 h-6 text-info" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-[var(--text-muted)]">Em Produção</p>
                <h4 class="text-xl font-bold text-[var(--text-main)]">{{ $stats['in_production'] }}</h4>
            </div>
        </div>

        <!-- Pending Gerencia -->
        <div class="card-v p-5 flex items-center gap-4">
            <div class="p-3 bg-danger/10 rounded-lg">
                <svg class="w-6 h-6 text-danger" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-[var(--text-muted)]">Aprovação Ger.</p>
                <h4 class="text-xl font-bold text-[var(--text-main)]">{{ $stats['pending_management'] }}</h4>
            </div>
        </div>

        <!-- Completed -->
        <div class="card-v p-5 flex items-center gap-4">
            <div class="p-3 bg-success/10 rounded-lg">
                <svg class="w-6 h-6 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-[var(--text-muted)]">Concluídas</p>
                <h4 class="text-xl font-bold text-[var(--text-main)]">{{ $stats['completed'] }}</h4>
            </div>
        </div>
    </div>

    <!-- Recent OS Table -->
    <div class="card-v">
        <div class="p-5 border-b border-[var(--border-main)] flex justify-between items-center transition-colors">
            <h4 class="text-lg font-bold text-[var(--text-main)]">Ordens de Serviço Recentes</h4>
            <button wire:click="openCreateModal" class="btn-primary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nova OS
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[var(--bg-main)] text-[var(--text-muted)] text-xs uppercase font-medium transition-colors">
                    <tr>
                        <th class="px-6 py-4">Título</th>
                        <th class="px-6 py-4">Tipo</th>
                        <th class="px-6 py-4">Solicitante</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Data</th>
                        <th class="px-6 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)] transition-colors">
                    @forelse($recentOs as $os)
                    <tr class="hover:bg-[var(--bg-main)]/50 transition duration-150">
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
                        <td colspan="6" class="px-6 py-8 text-center text-[var(--text-muted)]">Nenhuma ordem de serviço encontrada.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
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
                <div class="overflow-y-auto">
                    <livewire:service-orders.show :id="$selectedOsId" :key="'os-show-'.$selectedOsId" :isModal="true" />
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>