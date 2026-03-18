<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SINAL') }}</title>

    <!-- Theme Script to avoid FOUT -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Horizontal Navigation -->
        <nav class="bg-[var(--bg-card)] border-b border-[var(--border-main)] sticky top-0 z-50 shadow-sm transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center gap-3 group px-2">
                            <div class="relative h-14 w-14 bg-[var(--bg-main)] rounded-xl flex items-center justify-center shadow-lg border border-[var(--border-main)] group-hover:border-primary transition-all duration-300">
                                <img src="{{ asset('images/logo-sinal.png') }}" alt="Sinal" class="h-10 w-10 object-contain">
                                <div class="absolute inset-0 bg-primary/5 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xl font-black text-white leading-none tracking-tighter uppercase">SINAL</span>
                                <span class="text-[9px] text-[var(--text-muted)] font-black tracking-[0.25em] uppercase opacity-80">Gestão Interna</span>
                            </div>
                        </div>
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <a href="{{ route('dashboard') }}" wire:navigate class="{{ request()->routeIs('dashboard') ? 'text-primary border-primary' : 'text-[var(--text-muted)] border-transparent' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition hover:text-primary">Dashboard</a>
                            <a href="{{ route('service-orders.index') }}" wire:navigate class="{{ request()->routeIs('service-orders.*') ? 'text-primary border-primary' : 'text-[var(--text-muted)] border-transparent' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition hover:text-primary">Ordens de Serviço</a>

                            <!-- Administração Dropdown -->
                            <div class="relative group inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium">
                                <button class="flex items-center gap-1 text-[var(--text-muted)] group-hover:text-primary transition h-full">
                                    Administração
                                    <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div class="absolute left-0 top-full mt-0 w-48 bg-[var(--bg-card)] border border-[var(--border-main)] rounded-b shadow-xl hidden group-hover:block z-[60] py-2 transition-all">
                                    <a href="{{ route('admin.users.index') }}" wire:navigate class="block px-4 py-2 text-sm text-[var(--text-muted)] hover:text-primary hover:bg-[var(--bg-main)] transition-colors">Usuários</a>
                                    <a href="{{ route('admin.departments.index') }}" wire:navigate class="block px-4 py-2 text-sm text-[var(--text-muted)] hover:text-primary hover:bg-[var(--bg-main)] transition-colors">Departamentos</a>
                                    <a href="{{ route('admin.service-types.index') }}" wire:navigate class="block px-4 py-2 text-sm text-[var(--text-muted)] hover:text-primary hover:bg-[var(--bg-main)] transition-colors">Tipos de Serviço</a>
                                    <div class="border-t border-[var(--border-main)] my-1"></div>
                                    <a href="{{ route('admin.profiles.index') }}" wire:navigate class="block px-4 py-2 text-sm text-[var(--text-muted)] hover:text-primary hover:bg-[var(--bg-main)] transition-colors text-xs font-bold uppercase tracking-wider">Perfis & Permissões</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hidden sm:flex sm:items-center sm:ml-6 gap-2">
                        <!-- Theme Toggle -->
                        <livewire:theme-toggle />

                        <!-- Search & Notifications Placeholder -->
                        <button class="p-2 text-[var(--text-muted)] hover:text-primary transition flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>

                        <!-- User Profile Dropdown -->
                        <div class="flex items-center gap-3 relative group">
                            <div class="text-right hidden md:block">
                                <p class="text-sm font-semibold text-[var(--text-main)] leading-none">{{ Auth::user()->name ?? 'Usuário Master' }}</p>
                                <p class="text-xs text-[var(--text-muted)] mt-1">{{ Auth::user()->profile->name ?? 'Administrador' }}</p>
                            </div>
                            <div class="h-10 w-10 rounded-full bg-primary flex items-center justify-center text-white font-bold border-2 border-[var(--border-main)] cursor-pointer shadow-sm">
                                {{ substr(Auth::user()->name ?? 'M', 0, 1) }}
                            </div>

                            <!-- Simple Dropdown Logout -->
                            <div class="absolute right-0 top-full pt-2 w-48 hidden group-hover:block z-[100] transition-all duration-300">
                                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded shadow-xl transform origin-top-right transition-all">
                                    <div class="px-4 py-3 border-b border-[var(--border-main)] md:hidden">
                                        <p class="text-sm font-semibold text-[var(--text-main)] leading-none">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-[var(--text-muted)] mt-1">{{ Auth::user()->profile->name }}</p>
                                    </div>
                                    <a href="{{ route('profile') }}" wire:navigate class="block px-4 py-2 text-sm text-[var(--text-muted)] hover:text-primary hover:bg-[var(--bg-main)] transition-colors">
                                        Meu Perfil
                                    </a>
                                    <div class="border-t border-[var(--border-main)]"></div>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-danger hover:bg-[var(--bg-main)] transition-colors">
                                            Sair do Sistema
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </nav>

        <!-- Page Content -->
        <!-- Main Content -->
        <main class="flex-grow w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-10"
            x-data="{ ready: false }"
            x-init="setTimeout(() => ready = true, 50)"
            :class="{ 'opacity-0': !ready, 'opacity-100 transition-opacity duration-500 ease-out': ready }">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-[var(--bg-card)] border-t border-[var(--border-main)] py-6 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center text-sm text-[var(--text-muted)] gap-4">
                <p>&copy; {{ date('Y') }} SINAL. Sistema de Gestão Interna.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-primary transition">Suporte</a>
                    <a href="#" class="hover:text-primary transition">Documentação</a>
                </div>
            </div>
        </footer>
    </div>

    @livewireScripts
</body>

</html>