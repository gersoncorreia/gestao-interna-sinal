<div class="space-y-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-[var(--text-main)]">Gestão de Usuários</h2>
            <p class="text-[var(--text-muted)]">Gerencie os colaboradores e seus perfis de acesso.</p>
        </div>
        <button wire:click="openCreateModal" class="btn-primary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Novo Usuário
        </button>
    </div>

    <!-- Filters -->
    <div class="card-v p-5 mb-6">
        <div class="max-w-md">
            <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Buscar Usuário</label>
            <input wire:model.live="search" type="text" placeholder="Nome ou email..."
                class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition">
        </div>
    </div>

    <!-- Table -->
    <div class="card-v">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[var(--bg-main)] text-[var(--text-muted)] text-xs uppercase font-medium">
                    <tr>
                        <th class="px-6 py-4">Nome / Email</th>
                        <th class="px-6 py-4">Perfil</th>
                        <th class="px-6 py-4">Departamento</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @forelse($users as $user)
                    <tr class="hover:bg-[var(--bg-main)]/50 transition duration-150">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-[var(--text-main)]">{{ $user->name }}</span>
                                <span class="text-xs text-[var(--text-muted)]">{{ $user->email }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-primary/10 text-primary">
                                {{ $user->profile->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[var(--text-muted)]">
                            {{ $user->department->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button wire:click="toggleUserStatus({{ $user->id }})"
                                class="px-2 py-1 rounded text-xs font-bold transition
                                {{ $user->active ? 'bg-success/10 text-success' : 'bg-danger/10 text-danger' }}">
                                {{ $user->active ? 'Ativo' : 'Inativo' }}
                            </button>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm flex gap-3">
                            <button wire:click="openEditModal({{ $user->id }})" class="text-[var(--text-muted)] hover:text-primary transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-[var(--text-muted)]">Nenhum usuário encontrado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[var(--border-main)]">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Modal Container -->
    <div x-data="{ open: @entangle('showModal') }"
        x-show="open"
        x-on:close-modal.window="open = false"
        class="fixed inset-0 z-[300] flex items-center justify-center p-4 sm:p-6"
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
            class="modal-content !max-w-2xl">

            @if($showModal)
            <livewire:admin.users.form :userId="$selectedUserId" :key="'user-form-'.$selectedUserId" />
            @endif
        </div>
    </div>
</div>