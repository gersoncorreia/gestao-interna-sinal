<div class="w-full max-w-md">
    <div class="card-v p-8 shadow-2xl">
        <div class="flex flex-col items-center mb-12">
            <div class="mb-10 relative group">
                <div class="h-32 w-32 bg-[var(--bg-main)] rounded-3xl flex items-center justify-center shadow-2xl border border-[var(--border-main)] group-hover:border-primary transition-all duration-700 hover:rotate-3">
                    <img src="{{ asset('images/logo-sinal.png') }}" alt="Sinal" class="h-24 w-24 object-contain">
                    <div class="absolute inset-0 bg-primary/5 rounded-3xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
            </div>
            <h1 class="text-5xl font-black text-white tracking-tighter uppercase mb-1">SINAL</h1>
            <p class="text-[var(--text-muted)] text-[11px] font-black mt-1 text-center uppercase tracking-[0.6em] opacity-50">Gestão Interna</p>
        </div>

        <form wire:submit="login" class="space-y-6">
            <div>
                <label for="email" class="block text-xs font-semibold text-[#8692d0] uppercase tracking-wider mb-2">E-mail</label>
                <input wire:model="email" type="email" id="email" required
                    class="w-full bg-[#25293c] border border-[#434968] rounded-md px-4 py-2 text-white focus:border-[#7367F0] focus:ring-1 focus:ring-[#7367F0] transition duration-150 outline-none"
                    placeholder="admin@fluxos.com">
                @error('email') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label for="password" class="block text-xs font-semibold text-[#8692d0] uppercase tracking-wider">Senha</label>
                    <a href="#" class="text-xs text-[#7367F0] hover:underline">Esqueceu a senha?</a>
                </div>
                <input wire:model="password" type="password" id="password" required
                    class="w-full bg-[#25293c] border border-[#434968] rounded-md px-4 py-2 text-white focus:border-[#7367F0] focus:ring-1 focus:ring-[#7367F0] transition duration-150 outline-none"
                    placeholder="••••••••">
                @error('password') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center">
                <input wire:model="remember" type="checkbox" id="remember" class="rounded border-[#434968] bg-[#25293c] text-[#7367F0] focus:ring-[#7367F0]">
                <label for="remember" class="ml-2 text-sm text-[#8692d0]">Lembrar-me</label>
            </div>

            <button type="submit" class="w-full btn-primary py-3 flex justify-center items-center gap-2">
                <span>Entrar</span>
                <svg wire:loading.remove wire:target="login" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
                <!-- Loading Spinner -->
                <svg wire:loading wire:target="login" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>

        <div class="mt-8 text-center text-sm text-[#8692d0]">
            Novo na plataforma? <a href="#" class="text-[#7367F0] hover:underline">Peça acesso à gerência</a>
        </div>
    </div>
</div>