<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SINAL — Gestão Industrial & Sinalização Vertical' }}</title>
    <meta name="theme-color" content="#0B0F19">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sinal.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-sinal.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sinal.png') }}">

    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-[var(--bg-main)] text-[var(--text-main)] min-h-screen flex flex-col" x-data="{ mobileMenu: false, userMenu: false }">
    @php
        $authUser = auth()->user();
        $navPillars = app(\App\Services\NavigationService::class)->pillarsForUser($authUser);
        $activePillar = collect($navPillars)->firstWhere('active', true) ?? ($navPillars[0] ?? null);
        $activeTabs = $activePillar['tabs'] ?? [];
    @endphp

    <!-- CAMADA 1: TOP NAVIGATION BAR FIXA (ZERO SIDEBAR — 100% ÁREA DE CONTEÚDO) -->
    <header class="sticky top-0 z-50 bg-[var(--bg-card)]/90 backdrop-blur-md border-b border-[var(--border-main)]">
        <div class="max-w-[1480px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <!-- Esquerda: Logo + Pilares Principais -->
            <div class="flex items-center gap-6 min-w-0">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5 shrink-0 group">
                    <div class="h-9 w-9 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] group-hover:border-primary flex items-center justify-center transition">
                        <img src="{{ asset('images/logo-sinal.png') }}" alt="SINAL" class="h-6 w-6 object-contain">
                    </div>
                    <div class="hidden sm:flex flex-col">
                        <span class="font-display font-bold text-base leading-none tracking-tight text-[var(--text-main)]">SINAL</span>
                        <span class="text-[9px] uppercase tracking-[0.22em] text-[var(--text-muted)] font-semibold">Gestão V3</span>
                    </div>
                </a>

                <!-- Pilares Desktop (máx. 6 itens limpos) -->
                <nav class="hidden lg:flex items-center gap-1" aria-label="Navegação Principal">
                    @foreach ($navPillars as $pillar)
                        <a href="{{ route($pillar['default_route']) }}" wire:navigate
                           class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5
                           {{ $pillar['active']
                                ? ($pillar['highlight'] ? 'bg-primary text-[#0B0F19] shadow-sm shadow-amber-500/20' : 'bg-[var(--bg-main)] text-primary border border-primary/30')
                                : ($pillar['highlight'] ? 'text-primary hover:bg-primary/10' : 'text-[var(--text-muted)] hover:text-[var(--text-main)] hover:bg-[var(--bg-main)]/70') }}">
                            @if ($pillar['highlight'])
                                <span>★</span>
                            @endif
                            <span>{{ $pillar['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Direita: Busca Ctrl+K, Ver Site, Tema, Perfil -->
            <div class="flex items-center gap-2 sm:gap-3">
                <livewire:global-search />

                <a href="{{ route('landing.home') }}" target="_blank" title="Abrir Landing Page Pública"
                   class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] hover:border-primary/60 text-xs font-semibold text-[var(--text-muted)] hover:text-[var(--text-main)] transition">
                    <span>Ver Site</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>

                <livewire:theme-toggle />

                <!-- Menu Usuário -->
                <div class="relative">
                    <button @click="userMenu = !userMenu" @click.away="userMenu = false" type="button"
                        class="flex items-center gap-2 pl-2 pr-2.5 py-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] hover:border-primary/60 transition">
                        <div class="w-7 h-7 rounded-lg bg-primary text-[#0B0F19] font-black text-xs flex items-center justify-center">
                            {{ strtoupper(mb_substr($authUser?->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="hidden xl:block text-left leading-tight max-w-[130px]">
                            <div class="text-xs font-bold text-[var(--text-main)] truncate">{{ $authUser?->name }}</div>
                            <div class="text-[10px] text-[var(--text-muted)] truncate">{{ $authUser?->job_title ?: 'Operação' }}</div>
                        </div>
                    </button>

                    <div x-show="userMenu" x-cloak
                        class="absolute right-0 mt-2 w-56 rounded-2xl bg-[var(--bg-card)] border border-[var(--border-main)] shadow-2xl p-2 space-y-1 z-50">
                        <div class="px-3 py-2 border-b border-[var(--border-main)]">
                            <div class="text-xs font-bold text-[var(--text-main)] truncate">{{ $authUser?->name }}</div>
                            <div class="text-[11px] text-[var(--text-muted)] truncate">{{ $authUser?->email }}</div>
                        </div>
                        <a href="{{ route('profile') }}" wire:navigate @click="userMenu = false"
                           class="block px-3 py-2 rounded-xl text-xs font-semibold text-[var(--text-main)] hover:bg-[var(--bg-main)]">
                            Meu Perfil & Senha
                        </a>
                        <a href="{{ route('landing.home') }}" target="_blank"
                           class="block px-3 py-2 rounded-xl text-xs font-semibold text-[var(--text-main)] hover:bg-[var(--bg-main)]">
                            Abrir Site Público ↗
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-xs font-bold text-rose-400 hover:bg-rose-500/10">
                                Sair do Sistema
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Botão Mobile (alvo de toque 44x44px) -->
                <button @click="mobileMenu = !mobileMenu" type="button"
                    class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] text-[var(--text-main)]" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- CAMADA 2: BARRA DE SUB-TABS CONTEXTUAL DO PILAR ATIVO -->
        @if (count($activeTabs) > 1)
            <div class="border-t border-[var(--border-main)] bg-[var(--bg-main)]/60">
                <div class="max-w-[1480px] mx-auto px-4 sm:px-6 flex items-center gap-1 overflow-x-auto no-scrollbar">
                    @foreach ($activeTabs as $tab)
                        <a href="{{ route($tab['route']) }}" wire:navigate
                           class="relative px-4 py-2.5 text-xs font-bold whitespace-nowrap transition-colors
                           {{ $tab['active']
                                ? 'text-primary'
                                : 'text-[var(--text-muted)] hover:text-[var(--text-main)]' }}">
                            {{ $tab['label'] }}
                            @if ($tab['active'])
                                <span class="absolute bottom-0 left-2 right-2 h-0.5 rounded-full bg-primary"></span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- DRAWER MOBILE -->
        <div x-show="mobileMenu" x-cloak class="lg:hidden border-t border-[var(--border-main)] bg-[var(--bg-card)] px-4 py-3 space-y-3 max-h-[75vh] overflow-y-auto">
            @foreach ($navPillars as $pillar)
                <div class="space-y-1">
                    <div class="text-[10px] font-black uppercase tracking-widest {{ $pillar['highlight'] ? 'text-primary' : 'text-[var(--text-muted)]' }} px-2">
                        {{ $pillar['highlight'] ? '★ ' : '' }}{{ $pillar['label'] }}
                    </div>
                    <div class="grid grid-cols-2 gap-1.5">
                        @foreach ($pillar['tabs'] as $tab)
                            <a href="{{ route($tab['route']) }}" wire:navigate @click="mobileMenu = false"
                               class="px-3 py-2.5 rounded-xl text-xs font-semibold {{ $tab['active'] ? 'bg-primary text-[#0B0F19] font-bold' : 'bg-[var(--bg-main)] text-[var(--text-main)]' }}">
                                {{ $tab['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </header>

    <!-- CANVAS FLUIDO 100% LARGURA -->
    <main class="flex-1 w-full max-w-[1480px] mx-auto px-4 sm:px-6 py-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
