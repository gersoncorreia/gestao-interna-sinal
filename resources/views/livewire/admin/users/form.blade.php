<div>
    <div class="modal-sticky-header">
        <h3 class="text-xl font-bold text-[var(--text-main)]">
            {{ $userId ? 'Editar Usuário' : 'Novo Usuário' }}
        </h3>
        <button wire:click="$dispatch('close-modal')" class="text-[var(--text-muted)] hover:text-primary transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <form wire:submit="save">
        <div class="modal-body space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Nome Completo</label>
                    <input wire:model="name" type="text" placeholder="Nome do colaborador"
                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition @error('name') border-danger @enderror">
                    @error('name') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">E-mail</label>
                    <input wire:model="email" type="email" placeholder="email@empresa.com"
                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition @error('email') border-danger @enderror">
                    @error('email') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            @if(Auth::user()->isMaster())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Perfil (Role)</label>
                    <select wire:model="profile_id"
                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition cursor-pointer @error('profile_id') border-danger @enderror">
                        <option value="">Selecione um perfil...</option>
                        @foreach($profiles as $profile)
                        <option value="{{ $profile->id }}">{{ $profile->name }}</option>
                        @endforeach
                    </select>
                    @error('profile_id') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">Departamento</label>
                    <select wire:model="department_id"
                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition cursor-pointer @error('department_id') border-danger @enderror">
                        <option value="">Selecione um departamento...</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[var(--bg-main)]/50 p-3 rounded-lg border border-[var(--border-main)] border-dashed text-center">
                <div class="space-y-1">
                    <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-widest">Perfil Atual</p>
                    <p class="text-sm font-semibold text-[var(--text-main)]">{{ $profiles->find($profile_id)->name ?? '---' }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-widest">Departamento</p>
                    <p class="text-sm font-semibold text-[var(--text-main)]">{{ $departments->find($department_id)->name ?? '---' }}</p>
                </div>
            </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-[var(--text-muted)] uppercase mb-1">
                    Senha {{ $userId ? '(Deixe em branco para manter)' : '' }}
                </label>
                <input wire:model="password" type="password" placeholder="******"
                    class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-md px-4 py-2 text-[var(--text-main)] text-sm focus:border-primary outline-none transition @error('password') border-danger @enderror">
                @error('password') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            @if(Auth::user()->isMaster())
            <div class="flex items-center gap-2">
                <input wire:model="active" type="checkbox" id="user-active" class="w-4 h-4 text-primary bg-[var(--bg-main)] border-[var(--border-main)] rounded focus:ring-primary">
                <label for="user-active" class="text-sm text-[var(--text-main)] cursor-pointer">Usuário Ativo</label>
            </div>
            @endif
        </div>

        <div class="p-6 border-t border-[var(--border-main)] bg-[var(--bg-main)]/30 flex justify-end gap-3 rounded-b-xl">
            <button type="button" wire:click="$dispatch('close-modal')" class="px-6 py-2 text-sm font-semibold text-[var(--text-muted)] hover:text-[var(--text-main)] transition">
                Cancelar
            </button>
            <button type="submit" class="btn-primary">
                {{ $userId ? 'Salvar Alterações' : 'Criar Usuário' }}
            </button>
        </div>
    </form>
</div>