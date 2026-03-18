<div x-data="{ tab: 'personal' }">
    <!-- Cover Section (Velzon Style) -->
    <div class="relative -mx-4 md:-mx-6 -mt-6 mb-8 transform-gpu">
        <!-- Cover Photo -->
        <div class="h-48 md:h-64 w-full bg-gradient-to-r from-[#312e81] via-[#4338ca] to-[#7367f0] relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://themesbrand.com/velzon/html/default/assets/images/profile-bg.jpg')] bg-cover bg-center mix-blend-overlay opacity-30"></div>
            <!-- Decorative Pattern Over -->
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <svg width="100%" height="100%" viewBox="0 0 100 100" preserveAspectRatio="none" fill="white">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" opacity="0.1" />
                    <path d="M100 0 C 80 100 50 100 0 0 Z" opacity="0.1" />
                </svg>
            </div>
        </div>

        <!-- Profile Header Section (Overlapping) -->
        <div class="max-w-[1400px] mx-auto px-4 md:px-6">
            <div class="relative -mt-16 md:-mt-20 flex flex-col md:flex-row items-center md:items-end gap-6 pb-6 border-b border-[var(--border-main)]">
                <!-- Avatar -->
                <div class="relative group">
                    <div class="h-32 w-32 md:h-40 md:w-40 rounded-full border-4 border-[var(--bg-card)] shadow-2xl overflow-hidden bg-[var(--bg-card)]">
                        <div class="h-full w-full bg-primary flex items-center justify-center text-white text-5xl font-black italic shadow-inner">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                    <div class="absolute bottom-2 right-2 h-8 w-8 bg-success rounded-full border-4 border-[var(--bg-card)] shadow-lg" title="Online"></div>
                </div>

                <!-- Info -->
                <div class="flex-1 text-center md:text-left mb-2">
                    <h1 class="text-3xl font-black text-[var(--text-main)] tracking-tight">{{ Auth::user()->name }}</h1>
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 mt-2">
                        <span class="flex items-center gap-2 text-sm font-bold text-[var(--text-muted)] opacity-80 uppercase tracking-widest">
                            <i class="fas fa-id-badge text-primary"></i>
                            {{ Auth::user()->profile->name }}
                        </span>
                        <span class="h-1 w-1 bg-[var(--border-main)] rounded-full hidden md:block"></span>
                        <span class="flex items-center gap-2 text-sm font-bold text-[var(--text-muted)] opacity-80 uppercase tracking-widest">
                            <i class="fas fa-building text-primary"></i>
                            {{ Auth::user()->department->name }}
                        </span>
                    </div>
                </div>

                <!-- Action Button in Header (Optional like Velzon) -->
                <div class="mb-2">
                    <button @click="tab = 'personal'" class="px-6 py-2.5 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-main)] text-xs font-black uppercase tracking-widest hover:bg-[var(--bg-main)] transition-all flex items-center gap-2 shadow-sm">
                        <i class="fas fa-edit text-primary"></i>
                        Editar Perfil
                    </button>
                </div>
            </div>

            <!-- Velzon Style Horizontal Tabs -->
            <div class="flex items-center gap-8 mt-4 overflow-x-auto no-scrollbar">
                <button @click="tab = 'personal'"
                    :class="tab === 'personal' ? 'text-primary border-b-2 border-primary' : 'text-[var(--text-muted)] hover:text-[var(--text-main)]'"
                    class="pb-4 pt-2 text-xs font-black uppercase tracking-[0.15em] transition-all whitespace-nowrap">
                    Detalhes Pessoais
                </button>
                <button @click="tab = 'security'"
                    :class="tab === 'security' ? 'text-primary border-b-2 border-primary' : 'text-[var(--text-muted)] hover:text-[var(--text-main)]'"
                    class="pb-4 pt-2 text-xs font-black uppercase tracking-[0.15em] transition-all whitespace-nowrap">
                    Segurança & Senha
                </button>
                <button class="pb-4 pt-2 text-xs font-black uppercase tracking-[0.15em] text-[var(--text-muted)] opacity-40 cursor-not-allowed whitespace-nowrap">
                    Atividades
                </button>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="max-w-[1400px] mx-auto px-0 md:px-0">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Sidebar Info (Left Column) -->
            <div class="lg:col-span-4 xl:col-span-3 space-y-6">
                <!-- Profile Completion -->
                <div class="card-v p-6 bg-[var(--bg-card)] border border-[var(--border-main)] rounded-2xl shadow-xl">
                    <h5 class="text-[10px] font-black text-[var(--text-muted)] uppercase tracking-[0.2em] mb-4">Completar Perfil</h5>
                    <div class="space-y-3">
                        <div class="h-2 w-full bg-[var(--bg-main)] rounded-full overflow-hidden">
                            <div class="h-full bg-primary w-[30%] shadow-[0_0_10px_rgba(115,103,240,0.5)]"></div>
                        </div>
                        <div class="flex justify-between text-[10px] font-black uppercase tracking-tighter text-[var(--text-muted)]">
                            <span>Progresso</span>
                            <span class="text-primary">30%</span>
                        </div>
                    </div>
                </div>

                <!-- Personal Info Overview -->
                <div class="card-v p-6 bg-[var(--bg-card)] border border-[var(--border-main)] rounded-2xl shadow-lg">
                    <h5 class="text-[10px] font-black text-[var(--text-muted)] uppercase tracking-[0.2em] mb-4">Informações Gerais</h5>
                    <div class="space-y-4">
                        <div>
                            <p class="text-[9px] font-black text-[var(--text-muted)] uppercase mb-1">Membro desde</p>
                            <p class="text-sm font-bold text-[var(--text-main)]">{{ Auth::user()->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-[var(--text-muted)] uppercase mb-1">Status da Conta</p>
                            <span class="px-2 py-0.5 rounded-full bg-success/10 text-success text-[10px] font-black uppercase tracking-wider border border-success/20">
                                Ativa
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Account Badge/QR (Velzon Style Extra Card) -->
                <div class="card-v p-6 bg-gradient-to-br from-[#7367f0] to-[#9e95f5] rounded-2xl shadow-lg shadow-primary/20 relative overflow-hidden group">
                    <div class="relative z-10 text-white">
                        <h5 class="text-[10px] font-black uppercase tracking-[0.2em] mb-2 opacity-80">Corporativo</h5>
                        <p class="text-lg font-black leading-tight">FluxOS Digital Identity</p>
                        <p class="text-[10px] mt-2 opacity-70">Sua conta está integrada aos protocolos de segurança da empresa.</p>
                    </div>
                    <div class="absolute -right-8 -bottom-8 opacity-20 transition-transform group-hover:scale-110 duration-700">
                        <i class="fas fa-shield-alt text-8xl text-white"></i>
                    </div>
                </div>
            </div>

            <!-- Form Content (Right Column) -->
            <div class="lg:col-span-8 xl:col-span-9">
                <div class="card-v bg-[var(--bg-card)] border border-[var(--border-main)] rounded-2xl shadow-2xl relative">

                    @if (session()->has('message'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                        class="mx-8 mt-8 p-4 bg-success/10 border border-success/20 rounded-xl text-success flex items-center gap-4 transition-all duration-500 shadow-sm ring-4 ring-success/5">
                        <div class="h-10 w-10 shrink-0 bg-success/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-xl animate-bounce"></i>
                        </div>
                        <span class="text-sm font-black tracking-tight">{{ session('message') }}</span>
                    </div>
                    @endif

                    <form wire:submit="updateProfile" class="p-8 md:p-10 space-y-10">
                        <!-- TAB: Personal Details -->
                        <div x-show="tab === 'personal'" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-10">
                            <div>
                                <h3 class="text-xl font-black text-[var(--text-main)] mb-1">Configurações de Perfil</h3>
                                <p class="text-xs text-[var(--text-muted)] font-medium">Os campos abaixo definem como você é identificado no sistema.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                                <div class="space-y-2">
                                    <label class="block text-[11px] font-black text-[var(--text-muted)] uppercase tracking-[0.2em] mb-1.5 pl-1">Nome Completo</label>
                                    <div class="group relative">
                                        <input wire:model="name" type="text"
                                            class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-xl px-5 py-4 text-[var(--text-main)] text-sm font-bold focus:border-primary outline-none transition-all ring-offset-0 focus:ring-4 focus:ring-primary/5 shadow-sm">
                                        <div class="absolute inset-y-0 right-4 flex items-center opacity-40 group-focus-within:opacity-100 transition-opacity">
                                            <i class="fas fa-user text-xs"></i>
                                        </div>
                                    </div>
                                    @error('name') <span class="text-danger text-[10px] font-black mt-1 block pl-1 tracking-tight">{{ $message }}</span> @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-[11px] font-black text-[var(--text-muted)] uppercase tracking-[0.2em] mb-1.5 pl-1">Endereço de E-mail</label>
                                    <div class="group relative">
                                        <input wire:model="email" type="email"
                                            class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-xl px-5 py-4 text-[var(--text-main)] text-sm font-bold focus:border-primary outline-none transition-all shadow-sm ring-offset-0 focus:ring-4 focus:ring-primary/5">
                                        <div class="absolute inset-y-0 right-4 flex items-center opacity-40 group-focus-within:opacity-100 transition-opacity">
                                            <i class="fas fa-envelope text-xs"></i>
                                        </div>
                                    </div>
                                    @error('email') <span class="text-danger text-[10px] font-black mt-1 block pl-1 tracking-tight">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- TAB: Change Password -->
                        <div x-show="tab === 'security'" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;" class="space-y-10">
                            <div>
                                <h3 class="text-xl font-black text-[var(--text-main)] mb-1">Segurança da Conta</h3>
                                <p class="text-xs text-[var(--text-muted)] font-medium">Altere sua senha periodicamente para manter sua conta protegida.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                                <div class="space-y-2">
                                    <label class="block text-[11px] font-black text-[var(--text-muted)] uppercase tracking-[0.2em] mb-1.5 pl-1">Nova Senha</label>
                                    <input wire:model="password" type="password" placeholder="••••••••"
                                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-xl px-5 py-4 text-[var(--text-main)] text-sm font-bold focus:border-primary outline-none transition-all shadow-sm ring-offset-0 focus:ring-4 focus:ring-primary/5">
                                    @error('password') <span class="text-danger text-[10px] font-black mt-1 block pl-1 tracking-tight">{{ $message }}</span> @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-[11px] font-black text-[var(--text-muted)] uppercase tracking-[0.2em] mb-1.5 pl-1">Confirmar Nova Senha</label>
                                    <input wire:model="password_confirmation" type="password" placeholder="••••••••"
                                        class="w-full bg-[var(--bg-main)] border border-[var(--border-main)] rounded-xl px-5 py-4 text-[var(--text-main)] text-sm font-bold focus:border-primary outline-none transition-all shadow-sm ring-offset-0 focus:ring-4 focus:ring-primary/5">
                                </div>
                            </div>
                        </div>

                        <!-- Footer Actions -->
                        <div class="pt-10 flex border-t border-[var(--border-main)] justify-end gap-3">
                            <button type="submit"
                                class="group relative overflow-hidden bg-primary hover:bg-primary-dark text-white px-10 py-4 rounded-xl shadow-xl shadow-primary/20 text-xs font-black uppercase tracking-[0.2em] transition-all duration-500 hover:scale-[1.02] active:scale-[0.98] focus:ring-4 focus:ring-primary/20 disabled:opacity-80 disabled:cursor-not-allowed min-w-[240px] h-[52px] flex items-center justify-center overflow-hidden"
                                wire:loading.attr="disabled">

                                <!-- Content Stack -->
                                <div class="relative w-full h-full flex items-center justify-center">
                                    <!-- Normal State -->
                                    <div class="flex items-center gap-3 transition-all duration-300 group-hover:gap-5"
                                        wire:loading.class="opacity-0 translate-y-2" wire:target="updateProfile">
                                        <span class="relative">Atualizar Dados</span>
                                        <i class="fas fa-arrow-right text-[10px] transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </div>

                                    <!-- Loading State -->
                                    <div class="absolute inset-0 flex items-center justify-center gap-3 transition-all duration-300 translate-y-4 opacity-0"
                                        wire:loading.class="!opacity-100 !translate-y-0" wire:target="updateProfile">
                                        <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="animate-pulse tracking-widest">Sincronizando</span>
                                    </div>
                                </div>

                                <!-- Premium Shine Effect -->
                                <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-[150%] group-hover:translate-x-[150%] transition-transform duration-1000 ease-in-out"></div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>