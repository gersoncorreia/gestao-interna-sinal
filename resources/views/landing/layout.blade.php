@php
    $pageKey = $pageKey ?? 'home';
    $seoTitle = $setting->resolvedSeoTitle($pageKey);
    $seoDesc = $setting->resolvedSeoDescription($pageKey);
    $ogImage = $setting->resolvedOgImageUrl();
    $faviconUrl = $setting->resolvedFaviconUrl();
    $canonicalUrl = match ($pageKey) {
        'sinalizacao' => route('landing.sinalizacao'),
        'grafica' => route('landing.grafica'),
        default => url('/'),
    };

    $localBusinessSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        '@id' => url('/') . '#localbusiness',
        'name' => $setting->brand_name . ' — ' . $setting->brand_tagline,
        'description' => $seoDesc,
        'url' => $canonicalUrl,
        'logo' => asset('images/logo-sinal.png'),
        'image' => $ogImage,
        'telephone' => $setting->phone ?: $setting->whatsapp_number,
        'email' => $setting->email,
        'areaServed' => 'BR',
    ];

    $faqsCollection = $faqs ?? collect();
    $faqSchema = ($setting->featureEnabled('show_faq') && $faqsCollection->count()) ? [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqsCollection->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f->title,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->description],
        ])->values()->all(),
    ] : null;
@endphp
<!DOCTYPE html>
<html lang="pt-BR" class="overflow-x-clip">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    @if ($setting->seo_keywords)
        <meta name="keywords" content="{{ $setting->seo_keywords }}">
    @endif
    <meta name="robots" content="{{ $setting->seo_robots ?: 'index, follow' }}">
    <meta name="theme-color" content="#0B0C0F">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Favicon & Apple Touch Icon -->
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

    <!-- Open Graph (WhatsApp, Telegram, Facebook, LinkedIn) -->
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $setting->brand_name }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $seoTitle }}">

    <!-- Twitter / X Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Dados Estruturados JSON-LD (anti-XSS via JSON_HEX_TAG) -->
    <script type="application/ld+json">{!! json_encode($localBusinessSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @if ($faqSchema)
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endif

    @if ($setting->google_analytics_id)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $setting->google_analytics_id }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $setting->google_analytics_id }}');</script>
    @endif

    @if ($setting->meta_pixel_id)
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $setting->meta_pixel_id }}');fbq('track','PageView');</script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0B0C0F] text-[#0D0E12] font-sans antialiased selection:bg-[#FABB18] selection:text-[#0B0C0F] overflow-x-hidden">

    <!-- BARRA DE PROGRESSO DE LEITURA -->
    <div id="scroll-progress" class="fixed top-0 left-0 h-[2px] bg-[#FABB18] z-[70] transition-all duration-75" style="width: 0%;"></div>

    <!-- NAVBAR EDITORIAL ENXUTA (2 LINKS PRINCIPAIS: SINALIZAÇÃO | GRÁFICA) -->
    <header id="main-nav" class="fixed top-0 inset-x-0 z-50 transition-all duration-300 bg-[#0B0C0F]/80 backdrop-blur-md border-b border-white/10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 py-3.5 flex items-center justify-between gap-6">
            <a href="{{ route('landing.home') }}" class="flex items-center gap-3 group">
                <div class="h-10 w-10 rounded-md bg-white/5 border border-white/15 group-hover:border-[#FABB18] flex items-center justify-center transition-colors">
                    <img src="{{ asset('images/logo-sinal.png') }}" alt="{{ $setting->brand_name }}" class="h-6 w-6 object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-lg leading-none text-white tracking-tight">{{ $setting->brand_name }}</span>
                    <span class="text-[9px] font-mono uppercase tracking-[0.26em] text-zinc-400">Sinalização &amp; Gráfica</span>
                </div>
            </a>

            <!-- MENU PRINCIPAL: INÍCIO | 01. SINALIZAÇÃO | 02. GRÁFICA -->
            <nav class="hidden md:flex items-center gap-1.5 bg-white/[0.03] border border-white/10 rounded-md p-1">
                <a href="{{ route('landing.home') }}"
                   class="px-4 py-2 rounded text-xs font-bold uppercase tracking-[0.14em] transition-all {{ $pageKey === 'home' ? 'bg-[#FABB18] text-[#0B0C0F] shadow-sm' : 'text-zinc-200 hover:text-[#FABB18] hover:bg-white/5' }}">
                    Início
                </a>
                <a href="{{ route('landing.sinalizacao') }}"
                   class="px-5 py-2 rounded text-xs font-bold uppercase tracking-[0.14em] transition-all {{ $pageKey === 'sinalizacao' ? 'bg-[#FABB18] text-[#0B0C0F] shadow-sm' : 'text-zinc-200 hover:text-[#FABB18] hover:bg-white/5' }}">
                    01. Sinalização
                </a>
                <a href="{{ route('landing.grafica') }}"
                   class="px-5 py-2 rounded text-xs font-bold uppercase tracking-[0.14em] transition-all {{ $pageKey === 'grafica' ? 'bg-[#FABB18] text-[#0B0C0F] shadow-sm' : 'text-zinc-200 hover:text-[#FABB18] hover:bg-white/5' }}">
                    02. Gráfica
                </a>
            </nav>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-md bg-[#FABB18] text-[#0B0C0F] text-xs font-bold uppercase tracking-wider hover:bg-[#e7a90a] transition">
                        Acessar Painel →
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-md border border-white/15 text-xs font-semibold uppercase tracking-wider text-zinc-200 hover:border-white/40 hover:text-white transition">
                        Área Restrita
                    </a>
                    <a href="#contato" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#FABB18] text-[#0B0C0F] text-xs font-bold uppercase tracking-wider hover:bg-[#e7a90a] transition group">
                        <span>Orçamento</span>
                        <span class="transition-transform duration-200 group-hover:translate-x-0.5">→</span>
                    </a>
                @endauth
            </div>
        </div>

        <!-- BARRA MOBILE COMPACTA COM OS 3 LINKS -->
        <div class="md:hidden border-t border-white/10 px-4 py-2 flex items-center justify-center gap-1.5 bg-[#0B0C0F]/95">
            <a href="{{ route('landing.home') }}"
               class="px-3 py-2 rounded text-[11px] font-bold uppercase tracking-wider {{ $pageKey === 'home' ? 'bg-[#FABB18] text-[#0B0C0F]' : 'bg-white/5 text-zinc-200' }}">
                Início
            </a>
            <a href="{{ route('landing.sinalizacao') }}"
               class="flex-1 text-center py-2 rounded text-[11px] font-bold uppercase tracking-wider {{ $pageKey === 'sinalizacao' ? 'bg-[#FABB18] text-[#0B0C0F]' : 'bg-white/5 text-zinc-200' }}">
                01. Sinalização
            </a>
            <a href="{{ route('landing.grafica') }}"
               class="flex-1 text-center py-2 rounded text-[11px] font-bold uppercase tracking-wider {{ $pageKey === 'grafica' ? 'bg-[#FABB18] text-[#0B0C0F]' : 'bg-white/5 text-zinc-200' }}">
                02. Gráfica
            </a>
        </div>
    </header>

    <main class="overflow-x-clip">
        @yield('content')
    </main>

    <!-- RODAPÉ EDITORIAL (COM RESPIRO EXTRA NO MOBILE PARA O BOTÃO WHATSAPP) -->
    <footer class="bg-[#0B0C0F] text-zinc-500 border-t border-white/10 pt-10 pb-24 sm:pb-10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex flex-wrap items-center gap-3 text-center md:text-left">
                <strong class="text-white font-display">{{ $setting->brand_name }}</strong>
                <span>·</span>
                <span>{{ $setting->brand_tagline }}</span>
                @if ($setting->cnpj) <span>· CNPJ {{ $setting->cnpj }}</span> @endif
            </div>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('landing.home') }}" class="hover:text-[#FABB18] transition {{ $pageKey === 'home' ? 'text-[#FABB18] font-bold' : 'text-zinc-400' }}">Início</a>
                <a href="{{ route('landing.sinalizacao') }}" class="hover:text-[#FABB18] transition {{ $pageKey === 'sinalizacao' ? 'text-[#FABB18] font-bold' : 'text-zinc-400' }}">Sinalização</a>
                <a href="{{ route('landing.grafica') }}" class="hover:text-[#FABB18] transition {{ $pageKey === 'grafica' ? 'text-[#FABB18] font-bold' : 'text-zinc-400' }}">Gráfica</a>
                <span>© {{ date('Y') }}</span>
                <a href="{{ route('login') }}" class="text-zinc-300 hover:text-[#FABB18] font-semibold transition">Acesso Colaboradores →</a>
            </div>
        </div>
    </footer>

    <!-- BOTÃO FLUTUANTE WHATSAPP (ÍCONE OFICIAL PULSANTE — COMPACTO NO MOBILE) -->
    @if ($setting->featureEnabled('show_whatsapp_float') && $setting->whatsapp_number)
        <a href="{{ $setting->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" aria-label="Falar no WhatsApp"
           title="Falar no WhatsApp"
           class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 group flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-[#25D366] text-white shadow-[0_10px_30px_rgba(37,211,102,0.55)] hover:scale-110 active:scale-95 transition-transform duration-300">
            <span class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-40 pointer-events-none"></span>
            <span class="absolute -inset-1.5 rounded-full border-2 border-[#25D366]/45 animate-pulse pointer-events-none"></span>
            <svg class="relative w-7 h-7 sm:w-8 sm:h-8 fill-current" viewBox="0 0 32 32" aria-hidden="true">
                <path d="M16.002 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.26.59 4.46 1.71 6.4L3.2 28.8l6.58-1.73a12.74 12.74 0 0 0 6.22 1.62h.01c7.06 0 12.8-5.74 12.8-12.8 0-3.42-1.33-6.63-3.75-9.05A12.72 12.72 0 0 0 16.002 3.2zm0 23.33h-.01a10.6 10.6 0 0 1-5.41-1.48l-.39-.23-3.9 1.02 1.04-3.8-.25-.4a10.56 10.56 0 0 1-1.63-5.64c0-5.85 4.76-10.61 10.61-10.61 2.83 0 5.5 1.1 7.5 3.1a10.55 10.55 0 0 1 3.11 7.51c0 5.85-4.76 10.61-10.61 10.61zm5.82-7.95c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.15 3.09 1.31 3.3c.16.21 2.26 3.45 5.48 4.84.77.33 1.36.53 1.83.68.77.24 1.47.21 2.02.13.62-.09 1.89-.77 2.16-1.52.27-.75.27-1.39.19-1.52-.08-.13-.29-.21-.61-.37z"/>
            </svg>
        </a>
    @endif

    <!-- MOTOR 60FPS: PROGRESSO + SCROLL REVEAL + HERO CAROUSEL + SIMULADOR DIA/NOITE -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Barra de progresso de leitura
            const progressBar = document.getElementById('scroll-progress');
            window.addEventListener('scroll', () => {
                const h = document.documentElement;
                const pct = (h.scrollTop / Math.max(1, h.scrollHeight - h.clientHeight)) * 100;
                if (progressBar) progressBar.style.width = pct.toFixed(1) + '%';
            }, { passive: true });

            // 2. Coreografia inicial da Hero
            setTimeout(() => {
                document.querySelectorAll('.hero-reveal').forEach((el) => el.classList.add('is-visible'));
            }, 160);

            // 3. Staged Scroll Reveal Direcional
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.14, rootMargin: '0px 0px -60px 0px' });

            document.querySelectorAll('.reveal:not(.hero-reveal), .reveal-up:not(.hero-reveal), .reveal-left:not(.hero-reveal), .reveal-right:not(.hero-reveal), .reveal-scale:not(.hero-reveal)')
                .forEach((el) => observer.observe(el));

            // 4. Motor do Hero Slider / Carrossel (com setas, dots, contador e autoplay com pausa no hover)
            document.querySelectorAll('[data-hero-slider]').forEach((root) => {
                const textSlides = root.querySelectorAll('[data-slide-text]');
                const imgSlides = root.querySelectorAll('[data-slide-img]');
                const dots = root.querySelectorAll('[data-slide-dot]');
                const counter = root.querySelector('[data-slide-counter]');
                const prevBtn = root.querySelector('[data-slide-prev]');
                const nextBtn = root.querySelector('[data-slide-next]');
                const total = textSlides.length;
                if (total <= 1) return;

                let current = 0;
                let timer = null;

                function goTo(index) {
                    current = (index + total) % total;

                    textSlides.forEach((el, i) => {
                        const active = i === current;
                        el.classList.toggle('opacity-100', active);
                        el.classList.toggle('translate-y-0', active);
                        el.classList.toggle('visible', active);
                        el.classList.toggle('opacity-0', !active);
                        el.classList.toggle('translate-y-3', !active);
                        el.classList.toggle('invisible', !active);
                        el.classList.toggle('pointer-events-none', !active);
                    });

                    imgSlides.forEach((el, i) => {
                        const active = i === current;
                        el.classList.toggle('opacity-100', active);
                        el.classList.toggle('scale-100', active);
                        el.classList.toggle('opacity-0', !active);
                        el.classList.toggle('scale-105', !active);
                        el.classList.toggle('pointer-events-none', !active);
                    });

                    dots.forEach((dot, i) => {
                        const active = i === current;
                        dot.classList.toggle('w-8', active);
                        dot.classList.toggle('bg-[#FABB18]', active);
                        dot.classList.toggle('w-2.5', !active);
                        dot.classList.toggle('bg-white/25', !active);
                    });

                    if (counter) {
                        counter.textContent = String(current + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
                    }
                }

                function startAuto() {
                    stopAuto();
                    timer = setInterval(() => goTo(current + 1), 4200);
                }

                function stopAuto() {
                    if (timer) {
                        clearInterval(timer);
                        timer = null;
                    }
                }

                prevBtn?.addEventListener('click', () => { goTo(current - 1); startAuto(); });
                nextBtn?.addEventListener('click', () => { goTo(current + 1); startAuto(); });
                dots.forEach((dot, i) => dot.addEventListener('click', () => { goTo(i); startAuto(); }));

                // Pausa apenas ao passar o mouse sobre os controles ou botões CTA (nunca trava pelo cursor parado na tela)
                root.querySelectorAll('[data-slider-pause]').forEach((zone) => {
                    zone.addEventListener('mouseenter', stopAuto);
                    zone.addEventListener('mouseleave', startAuto);
                });

                // Suporte a gesto Touch Swipe (arrastar esquerda/direita no celular e tablet)
                let touchStartX = 0;
                root.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });
                root.addEventListener('touchend', (e) => {
                    const diff = e.changedTouches[0].screenX - touchStartX;
                    if (Math.abs(diff) > 45) {
                        goTo(diff < 0 ? current + 1 : current - 1);
                        startAuto();
                    }
                }, { passive: true });

                goTo(0);
                startAuto();
            });

            // 5. Simulador Interativo Dia vs. Farol Noturno (presente na página Sinalização)
            const slider = document.getElementById('headlight-slider');
            const pctLabel = document.getElementById('headlight-pct');
            const stage = document.getElementById('sim-stage');
            const signR1 = document.getElementById('sign-r1');
            const signR19 = document.getElementById('sign-r19');
            const signA2b = document.getElementById('sign-a2b');
            const statusLbl = document.getElementById('sim-status-label');
            const btnDay = document.getElementById('btn-mode-day');
            const btnNight = document.getElementById('btn-mode-night');

            function applySim(isNight, intensity) {
                if (!stage) return;
                const factor = intensity / 100;
                if (pctLabel) pctLabel.textContent = intensity + '%';

                if (isNight) {
                    stage.style.background = `radial-gradient(circle at 50% 45%, rgba(250,187,24,${(0.06 + factor * 0.24).toFixed(2)}), #06070A 74%)`;
                    if (signR1) signR1.style.filter = `brightness(${(0.7 + factor * 0.55).toFixed(2)}) drop-shadow(0 0 ${Math.round(8 + factor * 28)}px rgba(220,38,38,${(0.25 + factor * 0.55).toFixed(2)}))`;
                    if (signR19) signR19.style.filter = `brightness(${(0.7 + factor * 0.55).toFixed(2)}) drop-shadow(0 0 ${Math.round(8 + factor * 28)}px rgba(255,255,255,${(0.2 + factor * 0.45).toFixed(2)}))`;
                    if (signA2b) signA2b.style.filter = `brightness(${(0.7 + factor * 0.58).toFixed(2)}) drop-shadow(0 0 ${Math.round(8 + factor * 28)}px rgba(245,184,0,${(0.25 + factor * 0.55).toFixed(2)}))`;
                    if (statusLbl) statusLbl.textContent = intensity > 40 ? 'MODO NOTURNO · INCIDÊNCIA DE FAROL ALTO' : 'MODO NOTURNO · BAIXA ILUMINAÇÃO';
                    btnNight?.classList.add('bg-[#FABB18]', 'text-[#0B0C0F]');
                    btnNight?.classList.remove('bg-white/10', 'text-white');
                    btnDay?.classList.remove('bg-[#FABB18]', 'text-[#0B0C0F]');
                    btnDay?.classList.add('bg-white/10', 'text-white');
                } else {
                    stage.style.background = 'linear-gradient(180deg, #93C5FD 0%, #DBEAFE 55%, #374151 56%, #1F2937 100%)';
                    if (signR1) signR1.style.filter = 'drop-shadow(0 12px 18px rgba(0,0,0,0.3))';
                    if (signR19) signR19.style.filter = 'drop-shadow(0 12px 18px rgba(0,0,0,0.3))';
                    if (signA2b) signA2b.style.filter = 'drop-shadow(0 12px 18px rgba(0,0,0,0.3))';
                    if (statusLbl) statusLbl.textContent = 'MODO DIURNO · LUZ SOLAR DIRETA';
                    btnDay?.classList.add('bg-[#FABB18]', 'text-[#0B0C0F]');
                    btnDay?.classList.remove('bg-white/10', 'text-white');
                    btnNight?.classList.remove('bg-[#FABB18]', 'text-[#0B0C0F]');
                    btnNight?.classList.add('bg-white/10', 'text-white');
                }
            }

            slider?.addEventListener('input', (e) => applySim(true, Number(e.target.value)));
            btnDay?.addEventListener('click', () => applySim(false, 100));
            btnNight?.addEventListener('click', () => applySim(true, Number(slider?.value || 85)));

            // 6. Motor da Galeria Editorial + Filtro por Categoria + Lightbox em Tela Cheia
            document.querySelectorAll('[data-gallery-root]').forEach((gal) => {
                const filterBtns = gal.querySelectorAll('[data-gallery-filter]');
                const cards = Array.from(gal.querySelectorAll('[data-gallery-card]'));
                const lightbox = gal.querySelector('[data-gallery-lightbox]');
                const lbImg = gal.querySelector('[data-lb-img]');
                const lbBadge = gal.querySelector('[data-lb-badge]');
                const lbLoc = gal.querySelector('[data-lb-loc]');
                const lbTitle = gal.querySelector('[data-lb-title]');
                const lbDesc = gal.querySelector('[data-lb-desc]');
                const lbCounter = gal.querySelector('[data-lb-counter]');
                const lbPrev = gal.querySelector('[data-lb-prev]');
                const lbNext = gal.querySelector('[data-lb-next]');
                const lbClose = gal.querySelectorAll('[data-lb-close]');

                let visibleCards = cards;
                let currentIdx = 0;

                filterBtns.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const cat = btn.dataset.galleryFilter;
                        filterBtns.forEach((b) => {
                            const active = b === btn;
                            b.classList.toggle('bg-[#FABB18]', active);
                            b.classList.toggle('text-[#0B0C0F]', active);
                            b.classList.toggle('border-[#FABB18]', active);
                            b.classList.toggle('bg-white/[0.04]', !active);
                            b.classList.toggle('text-zinc-300', !active);
                            b.classList.toggle('border-white/15', !active);
                        });

                        visibleCards = [];
                        cards.forEach((card) => {
                            const show = cat === 'all' || card.dataset.galleryCat === cat;
                            card.classList.toggle('hidden', !show);
                            if (show) visibleCards.push(card);
                        });
                    });
                });

                function openLightbox(idx) {
                    if (!lightbox || !visibleCards.length) return;
                    currentIdx = (idx + visibleCards.length) % visibleCards.length;
                    const c = visibleCards[currentIdx];
                    if (lbImg) { lbImg.src = c.dataset.img || ''; lbImg.alt = c.dataset.title || ''; }
                    if (lbBadge) lbBadge.textContent = c.dataset.catLabel || '';
                    if (lbLoc) lbLoc.textContent = c.dataset.loc || '';
                    if (lbTitle) lbTitle.textContent = c.dataset.title || '';
                    if (lbDesc) lbDesc.textContent = c.dataset.desc || '';
                    if (lbCounter) lbCounter.textContent = String(currentIdx + 1).padStart(2, '0') + ' / ' + String(visibleCards.length).padStart(2, '0');
                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                }

                function closeLightbox() {
                    if (!lightbox) return;
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                    document.body.style.overflow = '';
                }

                cards.forEach((card) => {
                    card.addEventListener('click', () => {
                        const idx = visibleCards.indexOf(card);
                        openLightbox(idx >= 0 ? idx : 0);
                    });
                });

                lbPrev?.addEventListener('click', () => openLightbox(currentIdx - 1));
                lbNext?.addEventListener('click', () => openLightbox(currentIdx + 1));
                lbClose.forEach((el) => el.addEventListener('click', closeLightbox));
                lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });

                // Touch Swipe no Lightbox para navegar entre fotos no celular/tablet
                let lbTouchStartX = 0;
                lightbox?.addEventListener('touchstart', (e) => {
                    lbTouchStartX = e.changedTouches[0].screenX;
                }, { passive: true });
                lightbox?.addEventListener('touchend', (e) => {
                    const diff = e.changedTouches[0].screenX - lbTouchStartX;
                    if (Math.abs(diff) > 45) {
                        openLightbox(diff < 0 ? currentIdx + 1 : currentIdx - 1);
                    }
                }, { passive: true });
                document.addEventListener('keydown', (e) => {
                    if (!lightbox || lightbox.classList.contains('hidden')) return;
                    if (e.key === 'Escape') closeLightbox();
                    if (e.key === 'ArrowLeft') openLightbox(currentIdx - 1);
                    if (e.key === 'ArrowRight') openLightbox(currentIdx + 1);
                });
            });
        });
    </script>
</body>
</html>
