<div class="space-y-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-[var(--text-main)]">Perfis e Permissões</h2>
            <p class="text-[var(--text-muted)]">Defina os níveis de acesso para cada cargo.</p>
        </div>
        <button wire:click="openCreateModal" class="btn-primary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Novo Perfil
        </button>
    </div>

    <!-- Table -->
    <div class="card-v">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[var(--bg-main)] text-[var(--text-muted)] text-xs uppercase font-medium">
                    <tr>
                        <th class="px-6 py-4">Nome do Perfil</th>
                        <th class="px-6 py-4">Permissões GFX/Admin</th>
                        <th class="px-6 py-4">Status de Uso</th>
                        <th class="px-6 py-4">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @foreach($profiles as $profile)
                    <tr class="hover:bg-[var(--bg-main)]/50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-[var(--text-main)] font-bold">{{ $profile->name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @php $permCount = count($profile->permissions ?? []); @endphp
                                @if($permCount > 0)
                                <span class="px-2 py-0.5 rounded bg-primary/10 text-primary text-[10px] font-bold">
                                    {{ $permCount }} Permissões Ativas
                                </span>
                                @else
                                <span class="text-[10px] text-[var(--text-muted)] italic">Nenhuma permissão</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[var(--text-muted)]">
                            {{ $profile->users->count() }} Usuários Associados
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm flex gap-3">
                            <button wire:click="openEditModal({{ $profile->id }})" class="text-[var(--text-muted)] hover:text-primary transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Container -->
    <div x-data="{ open: @entangle('showModal') }"
        x-show="open"
        x-on:close-modal.window="open = false"
        class="fixed inset-0 z-[300] flex items-center justify-center p-4 sm:p-6"
        style="display: none;">

        <div x-show="open" class="modal-overlay" wire:click="showModal = false"></div>

        <div x-show="open" class="modal-content !max-w-3xl">
            <div class="modal-sticky-header">
                <h3 class="text-xl font-bold text-[var(--text-main)]">
                    {{ $selectedId ? 'Configurar Perfil' : 'Novo Perfil' }}
                </h3>
                <button wire:click="showModal = false" class="text-[var(--text-muted)] hover:text-primary transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form wire:submit="save">
                <div class="modal-body space-y-6">
                    <div>
                        <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Nome do Perfil</label>
                        <input wire:model="name" type="text" placeholder="Ex: Gerente de Arte..."
                            class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition @error('name') border-danger @enderror">
                        @error('name') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-[var(--text-main)] border-b border-[var(--border-main)] pb-2">Permissões de Acesso</h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($allPermissions as $group => $perms)
                            <div class="space-y-3">
                                <p class="text-[10px] font-bold text-primary uppercase tracking-widest">{{ $group === 'os' ? 'Ordens de Serviço' : 'Administração' }}</p>
                                @foreach($perms as $key => $label)
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="checkbox" wire:model="permissions" value="{{ $key }}"
                                        class="w-4 h-4 text-primary bg-[var(--bg-main)] border-[var(--border-main)] rounded focus:ring-primary">
                                    <span class="text-sm text-[var(--text-muted)] group-hover:text-[var(--text-main)] transition">{{ $label }}</span>
                                </label>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-[var(--border-main)] bg-[var(--bg-main)]/30 flex justify-end gap-3 rounded-b-xl">
                    <button type="button" wire:click="showModal = false" class="px-6 py-2 text-sm font-semibold text-[var(--text-muted)] hover:text-[var(--text-main)] transition">
                        Cancelar
                    </button>
                    <button type="submit" class="btn-primary">
                        {{ $selectedId ? 'Salvar Configurações' : 'Criar Perfil' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>