<div class="w-full max-w-md space-y-5">
    <div class="bg-[#111827]/95 backdrop-blur-md border border-white/10 rounded-3xl p-8 shadow-2xl space-y-7">
        <div class="flex flex-col items-center text-center">
            <div class="h-20 w-20 rounded-2xl bg-[#0B0F19] border border-white/10 flex items-center justify-center shadow-lg mb-4">
                <img src="{{ asset('images/logo-sinal.png') }}" alt="SINAL" class="h-14 w-14 object-contain">
            </div>
            <span class="text-[10px] font-black uppercase tracking-[0.35em] text-[#FABB18]">Sistema Operacional Gráfico</span>
            <h1 class="text-3xl font-display font-bold text-white mt-1">SINAL</h1>
            <p class="text-xs text-slate-400 mt-1">Sinalização Vertical · Comunicação Visual · Implantação</p>
        </div>

        <form wire:submit="login" class="space-y-4">
            <div>
                <label for="email" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">E-mail corporativo</label>
                <input wire:model="email" type="email" id="email" required autofocus
                    class="w-full bg-[#0B0F19] border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-[#FABB18] focus:ring-1 focus:ring-[#FABB18] transition outline-none"
                    placeholder="dono@demo.sinal.local">
                @error('email') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Senha</label>
                <input wire:model="password" type="password" id="password" required
                    class="w-full bg-[#0B0F19] border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-[#FABB18] focus:ring-1 focus:ring-[#FABB18] transition outline-none"
                    placeholder="••••••••">
                @error('password') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-slate-400 cursor-pointer">
                    <input wire:model="remember" type="checkbox" class="rounded border-white/20 bg-[#0B0F19] text-[#FABB18] focus:ring-[#FABB18]">
                    <span>Manter conectado</span>
                </label>
                <a href="{{ route('landing.home') }}" class="text-[#FABB18] font-semibold hover:underline">← Voltar ao site</a>
            </div>

            <button type="submit" class="w-full btn-primary py-3.5 text-sm">
                <span wire:loading.remove wire:target="login">Entrar no Painel</span>
                <span wire:loading wire:target="login">Autenticando...</span>
            </button>
        </form>
    </div>

    <div class="text-center text-[11px] text-slate-500">
        Acesso individual monitorado · RBAC & Auditoria SINAL V3
    </div>
</div>
