@php
    $seoTitle = $setting->resolvedSeoTitle();
    $seoDesc = $setting->resolvedSeoDescription();
    $ogImage = $setting->resolvedOgImageUrl();
    $faviconUrl = $setting->resolvedFaviconUrl();
    $canonicalUrl = url('/');

    $localBusinessSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        '@id' => $canonicalUrl . '#localbusiness',
        'name' => $setting->brand_name . ' — ' . $setting->brand_tagline,
        'description' => $seoDesc,
        'url' => $canonicalUrl,
        'logo' => asset('images/logo-sinal.png'),
        'image' => $ogImage,
        'telephone' => $setting->phone ?: $setting->whatsapp_number,
        'email' => $setting->email,
        'areaServed' => 'BR',
    ];

    $faqSchema = ($setting->featureEnabled('show_faq') && $faqs->count()) ? [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f->title,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->description],
        ])->values()->all(),
    ] : null;
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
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

    <!-- Dados Estruturados JSON-LD (Google & AI Search — com JSON_HEX_TAG anti-XSS) -->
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

    <!-- BARRA DE PROGRESSO DE LEITURA (HAIRLINE SINALIZAÇÃO) -->
    <div id="scroll-progress" class="fixed top-0 left-0 h-[2px] bg-[#FABB18] z-[70] transition-all duration-75" style="width: 0%;"></div>

    <!-- NAVBAR EDITORIAL MINIMALISTA -->
    <header id="main-nav" class="fixed top-0 inset-x-0 z-50 transition-all duration-300 bg-[#0B0C0F]/70 backdrop-blur-md border-b border-white/10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 h-18 py-3.5 flex items-center justify-between gap-6">
            <a href="{{ route('landing.home') }}" class="flex items-center gap-3 group">
                <div class="h-10 w-10 rounded-md bg-white/5 border border-white/15 group-hover:border-[#FABB18] flex items-center justify-center transition-colors">
                    <img src="{{ asset('images/logo-sinal.png') }}" alt="{{ $setting->brand_name }}" class="h-6 w-6 object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-lg leading-none text-white tracking-tight">{{ $setting->brand_name }}</span>
                    <span class="text-[9px] font-mono uppercase tracking-[0.26em] text-zinc-400">Engenharia Visual</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-8 text-xs font-semibold tracking-wide text-zinc-300">
                <a href="#solucoes" class="hover:text-[#FABB18] transition-colors">01. Soluções</a>
                <a href="#refletividade" class="hover:text-[#FABB18] transition-colors">02. Refletividade</a>
                @if ($setting->featureEnabled('show_materials_matrix'))
                    <a href="#materiais" class="hover:text-[#FABB18] transition-colors">03. Engenharia</a>
                @endif
                <a href="#processo" class="hover:text-[#FABB18] transition-colors">04. Processo</a>
                @if ($setting->featureEnabled('show_portfolio'))
                    <a href="#obras" class="hover:text-[#FABB18] transition-colors">05. Obras</a>
                @endif
                <a href="#contato" class="hover:text-[#FABB18] transition-colors">06. Contato</a>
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
    </header>

    <!-- HERO EDITORIAL CINEMATOGRÁFICO (CARBONO + FOTO REAL) -->
    <section class="relative bg-[#0B0C0F] text-white pt-24 lg:pt-28 pb-0 overflow-hidden">
        <!-- Linhas Sutis de Prancha Técnica -->
        <div class="pointer-events-none absolute inset-0 max-w-[1400px] mx-auto border-x border-white/[0.06]"></div>

        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center pb-12 lg:pb-14">
                <!-- Coluna Tipográfica Monumental (Entra suavemente da esquerda em cascata) -->
                <div class="lg:col-span-7 space-y-5">
                    <div class="hero-reveal reveal-left inline-flex items-center gap-3 text-[11px] font-mono uppercase tracking-[0.22em] text-[#FABB18]">
                        <span class="w-8 h-[1px] bg-[#FABB18]"></span>
                        <span>{{ $setting->hero_badge }}</span>
                    </div>

                    <h1 class="hero-reveal reveal-left stagger-1 font-display font-bold text-3xl sm:text-5xl lg:text-[54px] leading-[1.05] tracking-[-0.03em] text-white">
                        {{ $setting->hero_title }}
                    </h1>

                    <p class="hero-reveal reveal-up stagger-2 text-sm sm:text-base text-zinc-400 max-w-xl leading-relaxed font-normal">
                        {{ $setting->hero_subtitle }}
                    </p>

                    <div class="hero-reveal reveal-up stagger-3 flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="#contato" class="btn-landing-primary inline-flex items-center gap-3 px-7 py-3.5 rounded-md bg-[#FABB18] text-[#0B0C0F] text-xs font-bold uppercase tracking-wider group">
                            <span>{{ $setting->hero_cta_primary }}</span>
                            <span class="transition-transform duration-300 group-hover:translate-x-1.5">→</span>
                        </a>
                        <a href="{{ $setting->whatsappUrl() }}" target="_blank"
                           class="btn-landing-outline inline-flex items-center gap-2 px-7 py-3.5 rounded-md border border-white/20 text-white text-xs font-semibold uppercase tracking-wider group">
                            <span>{{ $setting->hero_cta_secondary }}</span>
                            <span class="text-[#FABB18] transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">↗</span>
                        </a>
                    </div>
                </div>

                <!-- Coluna Fotográfica Editorial Compacta (Entra suavemente da direita) -->
                <div class="lg:col-span-5 hero-reveal reveal-right stagger-2">
                    <div class="relative rounded-md overflow-hidden border border-white/15 group aspect-[4/3] max-h-[360px] w-full bg-zinc-900 shadow-2xl">
                        <img src="{{ asset('images/landing/hero-signage.jpg') }}"
                             alt="Sinalização Vertical Industrial SINAL"
                             class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0F] via-transparent to-transparent opacity-80"></div>
                        <div class="absolute bottom-5 left-5 right-5 flex items-end justify-between gap-4">
                            <div>
                                <div class="text-[10px] font-mono uppercase tracking-[0.2em] text-[#FABB18]">Padrão Normativo</div>
                                <div class="text-sm font-semibold text-white mt-0.5">ACM 3mm · Película Retrorrefletiva Prismática</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-sm bg-white/10 backdrop-blur-md text-[10px] font-mono text-zinc-200 shrink-0">BR · MULTI-UF</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAIXA INFERIOR DE MÉTRICAS ARQUITETÔNICAS (SWISS GRID 1PX) -->
            @if (!empty($setting->hero_stats))
                <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-white/10">
                    @foreach ($setting->hero_stats as $idx => $stat)
                        <div class="reveal stagger-{{ ($idx % 4) + 1 }} py-7 pr-6 {{ $idx > 0 ? 'lg:pl-8 lg:border-l border-white/10' : '' }}">
                            <div class="font-display font-bold text-2xl sm:text-3xl text-[#FABB18] tracking-tight">{{ $stat['value'] ?? '' }}</div>
                            <div class="text-xs text-zinc-400 mt-1 leading-snug">{{ $stat['label'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- MARQUEE TIPOGRÁFICO CONTÍNUO (SINALIZAÇÃO VIVA) -->
    <div class="bg-[#FABB18] text-[#0B0C0F] py-3.5 overflow-hidden border-y border-[#0B0C0F]/10 select-none">
        <div class="marquee-track font-mono text-xs font-bold uppercase tracking-[0.22em]">
            @for ($i = 0; $i < 2; $i++)
                <div class="flex items-center gap-8 pr-8">
                    <span>ABNT NBR 14644</span><span>✦</span>
                    <span>DNIT & CONTRAN</span><span>✦</span>
                    <span>PLACAS EM ACM 3MM & AÇO GALVANIZADO</span><span>✦</span>
                    <span>PELÍCULAS REFLETIVAS TIPO I · III · X</span><span>✦</span>
                    <span>CORTE CNC DE PRECISÃO</span><span>✦</span>
                    <span>EXPEDIÇÃO & IMPLANTAÇÃO MULTI-UF</span><span>✦</span>
                    <span>RASTREABILIDADE POR QR CODE</span><span>✦</span>
                </div>
            @endfor
        </div>
    </div>

    <!-- SEC. 01 — SOLUÇÕES (FUNDO OFF-WHITE ARQUITETÔNICO + INVERSÃO TÁTIL NO HOVER) -->
    <section id="solucoes" class="bg-[#F5F4F0] text-[#0D0E12] py-24 lg:py-32">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end border-b border-black/10 pb-10">
                <div class="lg:col-span-7 reveal-left">
                    <span class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-zinc-500">01 / Soluções & Escopos</span>
                    <h2 class="font-display font-bold text-3xl sm:text-5xl text-[#0D0E12] mt-3 leading-[1.08]">
                        Da impressão avulsa à rodovia sinalizada.
                    </h2>
                </div>
                <div class="lg:col-span-5 reveal-right stagger-1">
                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                        Cada obra exige um formato diferente. Atuamos sob medida desde a impressão em vinil refletivo até a fabricação completa e implantação ponto a ponto com aceite técnico.
                    </p>
                </div>
            </div>

            <!-- Swiss Grid com Entradas Direcionais (Esquerda/Direita) e Inversão Mecânica -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 border-t border-l border-black/10">
                @foreach ($services as $idx => $srv)
                    <div class="{{ $idx < 2 ? 'reveal-left' : 'reveal-right' }} stagger-{{ ($idx % 4) + 1 }} card-lift group relative p-8 border-r border-b border-black/10 bg-[#F5F4F0] hover:bg-[#0B0C0F] flex flex-col justify-between min-h-[300px]">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs font-bold text-zinc-400 group-hover:text-[#FABB18] transition-colors">
                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                @if ($srv->badge)
                                    <span class="px-2.5 py-1 rounded-sm text-[10px] font-mono font-bold uppercase border border-black/15 text-zinc-700 group-hover:border-[#FABB18]/40 group-hover:text-[#FABB18] transition-colors">
                                        {{ $srv->badge }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-display font-bold text-xl text-[#0D0E12] group-hover:text-white transition-colors leading-snug">
                                {{ $srv->title }}
                            </h3>

                            <p class="text-xs sm:text-sm text-zinc-600 group-hover:text-zinc-400 transition-colors leading-relaxed">
                                {{ $srv->description }}
                            </p>
                        </div>

                        <div class="pt-8">
                            <a href="#contato" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#0D0E12] group-hover:text-[#FABB18] transition-colors">
                                <span>Cotar escopo</span>
                                <span class="transition-transform duration-200 group-hover:translate-x-1.5">→</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SEC. 02 — SIMULADOR INTERATIVO DIA VS. FAROL NOTURNO (MICRO-INTERAÇÃO EXCLUSIVA SINAL) -->
    <section id="refletividade" class="bg-[#0B0C0F] text-white py-24 lg:py-32 border-y border-white/10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 space-y-6 reveal-left">
                    <span class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-[#FABB18]">02 / Experiência Técnica</span>
                    <h2 class="font-display font-bold text-3xl sm:text-4xl text-white leading-[1.1]">
                        Teste a retrorrefletividade das nossas películas.
                    </h2>
                    <p class="text-sm text-zinc-400 leading-relaxed">
                        A segurança viária depende do desempenho noturno sob incidência de faróis. Alterne entre luz solar e farol noturno para visualizar o comportamento de uma placa produzida dentro da norma ABNT NBR 14644.
                    </p>

                    <div class="space-y-4 pt-2">
                        <div class="flex items-center gap-2">
                            <button type="button" id="btn-mode-day" class="px-4 py-2 rounded-md text-xs font-bold uppercase tracking-wider border border-white/15 bg-white/10 text-white transition">
                                ☀ Luz do Dia
                            </button>
                            <button type="button" id="btn-mode-night" class="px-4 py-2 rounded-md text-xs font-bold uppercase tracking-wider bg-[#FABB18] text-[#0B0C0F] transition">
                                ☾ Farol Noturno (Ativo)
                            </button>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex justify-between text-[11px] font-mono text-zinc-400">
                                <span>Intensidade do Farol</span>
                                <span id="headlight-pct" class="text-[#FABB18] font-bold">85%</span>
                            </div>
                            <input id="headlight-slider" type="range" min="0" max="100" value="85" class="w-full accent-[#FABB18] cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- Palco Visual do Simulador -->
                <div class="lg:col-span-7 reveal-right stagger-1">
                    <div id="sim-stage" class="relative rounded-md border border-white/15 overflow-hidden p-8 sm:p-12 min-h-[360px] flex flex-col items-center justify-center transition-all duration-500"
                         style="background: radial-gradient(circle at 50% 45%, rgba(250,187,24,0.22), #06070A 72%);">
                        <div class="absolute top-5 left-5 font-mono text-[10px] uppercase tracking-[0.2em] text-zinc-400">
                            <span id="sim-status-label">MODO NOTURNO · INCIDÊNCIA DE FAROL ALTO</span>
                        </div>

                        <!-- Placas Vetoriais Reagindo ao Farol -->
                        <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-14 my-4">
                            <!-- R-1 Octogonal -->
                            <div id="sign-r1" class="relative flex flex-col items-center transition-all duration-300" style="filter: drop-shadow(0 0 28px rgba(239,68,68,0.65));">
                                <svg viewBox="0 0 140 140" class="w-32 h-32 sm:w-40 sm:h-40">
                                    <polygon points="42,6 98,6 134,42 134,98 98,134 42,134 6,98 6,42" fill="#DC2626" stroke="#FFFFFF" stroke-width="5"/>
                                    <text x="70" y="79" text-anchor="middle" fill="#FFFFFF" font-family="Space Grotesk, sans-serif" font-weight="800" font-size="28" letter-spacing="2">PARE</text>
                                </svg>
                                <span class="mt-3 font-mono text-[11px] text-zinc-300">R-1 · 800×800mm</span>
                            </div>

                            <!-- R-19 Circular -->
                            <div id="sign-r19" class="relative flex flex-col items-center transition-all duration-300" style="filter: drop-shadow(0 0 28px rgba(255,255,255,0.45));">
                                <svg viewBox="0 0 140 140" class="w-32 h-32 sm:w-40 sm:h-40">
                                    <circle cx="70" cy="70" r="64" fill="#FFFFFF" stroke="#DC2626" stroke-width="14"/>
                                    <text x="70" y="72" text-anchor="middle" fill="#0B0C0F" font-family="Space Grotesk, sans-serif" font-weight="800" font-size="38">80</text>
                                    <text x="70" y="98" text-anchor="middle" fill="#0B0C0F" font-family="Plus Jakarta Sans, sans-serif" font-weight="700" font-size="14">km/h</text>
                                </svg>
                                <span class="mt-3 font-mono text-[11px] text-zinc-300">R-19 · Ø 600 / 800mm</span>
                            </div>
                        </div>

                        <div class="w-full pt-6 mt-4 border-t border-white/10 flex flex-wrap justify-between gap-2 text-[11px] font-mono text-zinc-400">
                            <span>Película: Grau Técnico Prismático / Tipo III</span>
                            <span class="text-emerald-400">● Leitura Noturna Garantida</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SEC. 03 — FÁBRICA & ENGENHARIA DE MATERIAIS (OFF-WHITE + FOTO REAL CNC) -->
    @if ($setting->featureEnabled('show_materials_matrix') && $materials->count())
        <section id="materiais" class="bg-[#F5F4F0] text-[#0D0E12] py-24 lg:py-32">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-14">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-6 reveal-left">
                        <div class="rounded-md overflow-hidden border border-black/15 group aspect-[4/3] bg-zinc-200 relative">
                            <img src="{{ asset('images/landing/factory-precision.jpg') }}"
                                 alt="Produção Industrial CNC e ACM — SINAL"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                            <div class="absolute bottom-4 left-4 px-3.5 py-1.5 rounded-sm bg-[#0B0C0F]/90 backdrop-blur text-white text-[11px] font-mono">
                                Corte CNC · Impressão UV · Controle de Qualidade
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 space-y-8 reveal-right stagger-1">
                        <div>
                            <span class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-zinc-500">03 / Engenharia de Materiais</span>
                            <h2 class="font-display font-bold text-3xl sm:text-4xl text-[#0D0E12] mt-2 leading-[1.1]">
                                Especificação técnica sem improviso.
                            </h2>
                        </div>

                        <div class="divide-y divide-black/10 border-y border-black/10">
                            @foreach ($materials as $idx => $mat)
                                <div class="py-6 space-y-2 group">
                                    <div class="flex items-center justify-between gap-4">
                                        <h3 class="font-display font-bold text-lg text-[#0D0E12] group-hover:text-amber-600 transition-colors">{{ $mat->title }}</h3>
                                        <span class="px-2.5 py-0.5 rounded-sm bg-black/5 text-[10px] font-mono font-bold uppercase text-zinc-700">{{ $mat->badge ?: 'Técnico' }}</span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">{{ $mat->description }}</p>
                                    @if (!empty($mat->meta['durability']))
                                        <div class="text-xs font-mono font-semibold text-emerald-700 pt-1">
                                            Durabilidade estimada: {{ $mat->meta['durability'] }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- SEC. 04 — PROCESSO EM 4 ETAPAS (CARBONO + TIMELINE EDITORIAL) -->
    @if ($steps->count())
        <section id="processo" class="bg-[#0B0C0F] text-white py-24 lg:py-32 border-t border-white/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-16">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal">
                    <div>
                        <span class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-[#FABB18]">04 / Fluxo Rastreável</span>
                        <h2 class="font-display font-bold text-3xl sm:text-5xl text-white mt-2">Do projeto à implantação.</h2>
                    </div>
                    <p class="text-sm text-zinc-400 max-w-md">
                        Cada etapa gera evidências digitais — da conferência de códigos na planilha ao aceite fotográfico no ponto de instalação.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($steps as $idx => $st)
                        <div class="reveal stagger-{{ ($idx % 4) + 1 }} relative pt-8 border-t border-white/15 hover:border-[#FABB18] transition-colors duration-300 space-y-4 group">
                            <span class="font-mono text-4xl font-bold text-white/15 group-hover:text-[#FABB18] transition-colors">{{ $st->badge }}</span>
                            <h3 class="font-display font-bold text-lg text-white">{{ $st->title }}</h3>
                            <p class="text-xs sm:text-sm text-zinc-400 leading-relaxed">{{ $st->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SEC. 05 — OBRAS & PORTFÓLIO (OFF-WHITE + FOTO RODOVIA) -->
    @if ($setting->featureEnabled('show_portfolio') && $portfolio->count())
        <section id="obras" class="bg-[#F5F4F0] text-[#0D0E12] py-24 lg:py-32">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-14">
                <div class="reveal">
                    <span class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-zinc-500">05 / Portfólio & Operação em Campo</span>
                    <h2 class="font-display font-bold text-3xl sm:text-5xl text-[#0D0E12] mt-2">Presença interestadual.</h2>
                </div>

                <!-- Destaque Fotográfico 16:9 -->
                <div class="reveal-scale rounded-md overflow-hidden border border-black/15 aspect-[16/7] min-h-[260px] relative group">
                    <img src="{{ asset('images/landing/field-highway.jpg') }}"
                         alt="Implantação Rodoviária SINAL"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0F]/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6 text-white flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                        <div>
                            <div class="font-mono text-[11px] uppercase tracking-widest text-[#FABB18]">Implantação Ponto a Ponto</div>
                            <div class="font-display font-bold text-xl sm:text-2xl">Controle por UF, trecho, quilômetro e evidência fotográfica</div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($portfolio as $idx => $case)
                        <div class="{{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }} stagger-{{ ($idx % 2) + 1 }} card-lift p-8 rounded-md bg-white border border-black/15 hover:border-black/40 space-y-3">
                            <span class="inline-block px-3 py-1 rounded-sm bg-[#0B0C0F] text-[#FABB18] font-mono text-[11px] font-bold uppercase">{{ $case->badge ?: 'Brasil' }}</span>
                            <h3 class="font-display font-bold text-2xl text-[#0D0E12]">{{ $case->title }}</h3>
                            <p class="text-sm text-zinc-600 leading-relaxed">{{ $case->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CATÁLOGO PÚBLICO OPCIONAL (FEATURE FLAG CMS) -->
    @if ($setting->featureEnabled('show_public_catalog') && $publicProducts->count())
        <section class="bg-[#0B0C0F] text-white py-20 border-t border-white/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-8">
                <h2 class="font-display font-bold text-2xl sm:text-3xl text-white">Linha de Produtos em Destaque</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($publicProducts as $prod)
                        <div class="p-6 rounded-md bg-white/[0.03] border border-white/15 space-y-2">
                            <div class="font-mono text-xs text-[#FABB18]">{{ $prod->sku }}</div>
                            <div class="font-display font-bold text-base text-white">{{ $prod->name }}</div>
                            <div class="text-xs text-zinc-400">{{ $prod->material }} · Unidade: {{ $prod->unit }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SEC. 06 — CONTATO B2B INTEGRADO AO CRM + RASTREAMENTO -->
    <section id="contato" class="bg-[#0B0C0F] text-white py-24 lg:py-32 border-t border-white/10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-5 space-y-8 reveal-left">
                    <div>
                        <span class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-[#FABB18]">06 / Atendimento Técnico</span>
                        <h2 class="font-display font-bold text-3xl sm:text-5xl text-white mt-3 leading-[1.08]">
                            Vamos colocar sua obra em produção.
                        </h2>
                        <p class="text-sm text-zinc-400 mt-4 leading-relaxed">
                            Envie os dados da sua demanda ou planilha de sinalização. Seu contato entra diretamente no nosso CRM comercial para orçamento rápido e preciso.
                        </p>
                    </div>

                    <div class="space-y-3 text-sm text-zinc-300 border-t border-white/10 pt-6">
                        @if ($setting->phone) <div><span class="text-zinc-500 font-mono text-xs uppercase block">Telefone</span>{{ $setting->phone }}</div> @endif
                        @if ($setting->email) <div><span class="text-zinc-500 font-mono text-xs uppercase block">E-mail</span>{{ $setting->email }}</div> @endif
                        @if ($setting->address) <div><span class="text-zinc-500 font-mono text-xs uppercase block">Atuação</span>{{ $setting->address }}</div> @endif
                    </div>

                    @if ($setting->featureEnabled('show_order_tracking_box'))
                        <div id="rastrear" class="p-6 rounded-md bg-white/[0.03] border border-white/15 space-y-3">
                            <div class="font-mono text-xs uppercase tracking-wider text-[#FABB18] font-bold">Rastreamento de Pedido</div>
                            @if (session()->has('tracking_error'))
                                <div class="text-xs text-rose-400">{{ session('tracking_error') }}</div>
                            @endif
                            <form method="POST" action="{{ route('landing.track') }}" class="flex gap-2">
                                @csrf
                                <input name="token" type="text" required placeholder="Ex: PV-2026-000001"
                                    class="flex-1 rounded-md bg-[#0B0C0F] border border-white/15 px-4 py-2.5 text-xs text-white placeholder-zinc-500 focus:border-[#FABB18] outline-none">
                                <button type="submit" class="px-5 py-2.5 rounded-md bg-white text-[#0B0C0F] text-xs font-bold uppercase tracking-wider hover:bg-[#FABB18] transition">Rastrear</button>
                            </form>
                        </div>
                    @endif
                </div>

                @if ($setting->featureEnabled('show_contact_crm_form'))
                    <div class="lg:col-span-7 reveal-right stagger-1">
                        <div class="p-7 sm:p-10 rounded-md bg-[#13151B] border border-white/15 space-y-6">
                            @if (session()->has('lead_success'))
                                <div class="p-4 rounded-md bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-sm font-semibold">
                                    ✓ {{ session('lead_success') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('landing.lead') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                                @csrf
                                <!-- Campo Honeypot Anti-Bot (invisível para humanos) -->
                                <div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">
                                    <label for="website_url">Não preencha este campo</label>
                                    <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
                                </div>
                                <div>
                                    <label class="font-mono text-[10px] font-bold uppercase tracking-wider text-zinc-400">Seu Nome *</label>
                                    <input name="name" required type="text" placeholder="Ex: Eng. João Silva"
                                        class="w-full mt-2 rounded-md bg-[#0B0C0F] border border-white/15 focus:border-[#FABB18] px-4 py-3 text-white outline-none transition">
                                </div>
                                <div>
                                    <label class="font-mono text-[10px] font-bold uppercase tracking-wider text-zinc-400">Empresa / Construtora</label>
                                    <input name="company_name" type="text" placeholder="Razão social ou fantasia"
                                        class="w-full mt-2 rounded-md bg-[#0B0C0F] border border-white/15 focus:border-[#FABB18] px-4 py-3 text-white outline-none transition">
                                </div>
                                <div>
                                    <label class="font-mono text-[10px] font-bold uppercase tracking-wider text-zinc-400">WhatsApp *</label>
                                    <input name="whatsapp" required type="text" placeholder="(68) 99999-0000"
                                        class="w-full mt-2 rounded-md bg-[#0B0C0F] border border-white/15 focus:border-[#FABB18] px-4 py-3 text-white outline-none transition">
                                </div>
                                <div>
                                    <label class="font-mono text-[10px] font-bold uppercase tracking-wider text-zinc-400">E-mail</label>
                                    <input name="email" type="email" placeholder="obras@empresa.com.br"
                                        class="w-full mt-2 rounded-md bg-[#0B0C0F] border border-white/15 focus:border-[#FABB18] px-4 py-3 text-white outline-none transition">
                                </div>
                                <div>
                                    <label class="font-mono text-[10px] font-bold uppercase tracking-wider text-zinc-400">Escopo Desejado</label>
                                    <select name="service_type" class="w-full mt-2 rounded-md bg-[#0B0C0F] border border-white/15 focus:border-[#FABB18] px-4 py-3 text-white outline-none transition">
                                        <option value="Sinalização Vertical + Implantação">Sinalização Vertical + Implantação</option>
                                        <option value="Placas Prontas sob Medida">Placas Prontas sob Medida</option>
                                        <option value="Somente Impressão">Somente Impressão</option>
                                        <option value="Comunicação Visual / Fachadas">Comunicação Visual / Fachadas</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="font-mono text-[10px] font-bold uppercase tracking-wider text-zinc-400">UF da Obra</label>
                                    <input name="uf" type="text" maxlength="2" placeholder="AC, RO, MT..."
                                        class="w-full mt-2 rounded-md bg-[#0B0C0F] border border-white/15 focus:border-[#FABB18] px-4 py-3 text-white uppercase outline-none transition">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="font-mono text-[10px] font-bold uppercase tracking-wider text-zinc-400">Detalhes do Projeto / Quantidades *</label>
                                    <textarea name="interest" required rows="3" placeholder="Informe quantidade de placas, códigos (ex: R-1, R-19), medidas ou prazo da obra..."
                                        class="w-full mt-2 rounded-md bg-[#0B0C0F] border border-white/15 focus:border-[#FABB18] px-4 py-3 text-white outline-none transition"></textarea>
                                </div>
                                <div class="sm:col-span-2 pt-1">
                                    <button type="submit" class="btn-landing-primary w-full py-4 rounded-md bg-[#FABB18] text-[#0B0C0F] font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 group">
                                        <span>Enviar Solicitação Técnica</span>
                                        <span class="transition-transform duration-300 group-hover:translate-x-1.5">→</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- SEC. 07 — FAQ ACORDEÃO INTERATIVO (OFF-WHITE) -->
    @if ($setting->featureEnabled('show_faq') && $faqs->count())
        <section id="faq" class="bg-[#F5F4F0] text-[#0D0E12] py-20 lg:py-28">
            <div class="max-w-4xl mx-auto px-5 sm:px-8 space-y-10">
                <div class="reveal text-center">
                    <span class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-zinc-500">07 / Dúvidas Frequentes</span>
                    <h2 class="font-display font-bold text-3xl sm:text-4xl text-[#0D0E12] mt-2">Perguntas técnicas e comerciais</h2>
                </div>

                <div class="divide-y divide-black/10 border-y border-black/10">
                    @foreach ($faqs as $idx => $f)
                        <details class="group py-5 reveal stagger-{{ ($idx % 3) + 1 }}" {{ $idx === 0 ? 'open' : '' }}>
                            <summary class="flex items-center justify-between cursor-pointer list-none font-display font-bold text-base sm:text-lg text-[#0D0E12]">
                                <span>{{ $f->title }}</span>
                                <span class="w-8 h-8 rounded-md border border-black/15 flex items-center justify-center text-sm transition-transform duration-300 group-open:rotate-45 group-open:bg-[#0B0C0F] group-open:text-[#FABB18]">+</span>
                            </summary>
                            <p class="text-sm text-zinc-600 mt-3 leading-relaxed pr-10">{{ $f->description }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- RODAPÉ EDITORIAL -->
    <footer class="bg-[#0B0C0F] text-zinc-500 border-t border-white/10 py-10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3">
                <strong class="text-white font-display">{{ $setting->brand_name }}</strong>
                <span>·</span>
                <span>{{ $setting->brand_tagline }}</span>
                @if ($setting->cnpj) <span>· CNPJ {{ $setting->cnpj }}</span> @endif
            </div>
            <div class="flex items-center gap-5">
                <span>© {{ date('Y') }}</span>
                <a href="{{ route('login') }}" class="text-zinc-300 hover:text-[#FABB18] font-semibold transition">Acesso Colaboradores →</a>
            </div>
        </div>
    </footer>

    <!-- BOTÃO FLUTUANTE WHATSAPP (ÍCONE OFICIAL PULSANTE COM DESTAQUE) -->
    @if ($setting->featureEnabled('show_whatsapp_float') && $setting->whatsapp_number)
        <a href="{{ $setting->whatsappUrl() }}" target="_blank" aria-label="Falar no WhatsApp"
           title="Falar no WhatsApp"
           class="fixed bottom-6 right-6 z-50 group flex items-center justify-center w-16 h-16 rounded-full bg-[#25D366] text-white shadow-[0_10px_30px_rgba(37,211,102,0.55)] hover:scale-110 active:scale-95 transition-transform duration-300">
            <!-- Halo Pulsante Contínuo -->
            <span class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-40 pointer-events-none"></span>
            <span class="absolute -inset-1.5 rounded-full border-2 border-[#25D366]/45 animate-pulse pointer-events-none"></span>
            <!-- Logo Oficial WhatsApp SVG -->
            <svg class="relative w-8 h-8 fill-current" viewBox="0 0 32 32" aria-hidden="true">
                <path d="M16.002 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.26.59 4.46 1.71 6.4L3.2 28.8l6.58-1.73a12.74 12.74 0 0 0 6.22 1.62h.01c7.06 0 12.8-5.74 12.8-12.8 0-3.42-1.33-6.63-3.75-9.05A12.72 12.72 0 0 0 16.002 3.2zm0 23.33h-.01a10.6 10.6 0 0 1-5.41-1.48l-.39-.23-3.9 1.02 1.04-3.8-.25-.4a10.56 10.56 0 0 1-1.63-5.64c0-5.85 4.76-10.61 10.61-10.61 2.83 0 5.5 1.1 7.5 3.1a10.55 10.55 0 0 1 3.11 7.51c0 5.85-4.76 10.61-10.61 10.61zm5.82-7.95c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.15 3.09 1.31 3.3c.16.21 2.26 3.45 5.48 4.84.77.33 1.36.53 1.83.68.77.24 1.47.21 2.02.13.62-.09 1.89-.77 2.16-1.52.27-.75.27-1.39.19-1.52-.08-.13-.29-.21-.61-.37z"/>
            </svg>
        </a>
    @endif

    <!-- MOTOR LEVE DE SCROLL REVEAL + PROGRESSO + SIMULADOR REFLETIVO (60FPS PURO) -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Barra de progresso de leitura
            const progressBar = document.getElementById('scroll-progress');
            window.addEventListener('scroll', () => {
                const h = document.documentElement;
                const pct = (h.scrollTop / Math.max(1, h.scrollHeight - h.clientHeight)) * 100;
                if (progressBar) progressBar.style.width = pct.toFixed(1) + '%';
            }, { passive: true });

            // 2. Coreografia inicial da Hero (dispara com 180ms para entrada suave perceptível)
            setTimeout(() => {
                document.querySelectorAll('.hero-reveal').forEach((el) => el.classList.add('is-visible'));
            }, 180);

            // 3. Staged Scroll Reveal Direcional via IntersectionObserver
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

            // 3. Simulador Interativo Dia vs. Farol Noturno
            const slider = document.getElementById('headlight-slider');
            const pctLabel = document.getElementById('headlight-pct');
            const stage = document.getElementById('sim-stage');
            const signR1 = document.getElementById('sign-r1');
            const signR19 = document.getElementById('sign-r19');
            const statusLbl = document.getElementById('sim-status-label');
            const btnDay = document.getElementById('btn-mode-day');
            const btnNight = document.getElementById('btn-mode-night');

            function applySim(isNight, intensity) {
                if (!stage) return;
                const factor = intensity / 100;
                if (pctLabel) pctLabel.textContent = intensity + '%';

                if (isNight) {
                    stage.style.background = `radial-gradient(circle at 50% 45%, rgba(250,187,24,${(0.06 + factor * 0.24).toFixed(2)}), #06070A 74%)`;
                    if (signR1) signR1.style.filter = `brightness(${(0.7 + factor * 0.55).toFixed(2)}) drop-shadow(0 0 ${Math.round(8 + factor * 28)}px rgba(239,68,68,${(0.25 + factor * 0.55).toFixed(2)}))`;
                    if (signR19) signR19.style.filter = `brightness(${(0.7 + factor * 0.55).toFixed(2)}) drop-shadow(0 0 ${Math.round(8 + factor * 28)}px rgba(255,255,255,${(0.2 + factor * 0.45).toFixed(2)}))`;
                    if (statusLbl) statusLbl.textContent = intensity > 40 ? 'MODO NOTURNO · INCIDÊNCIA DE FAROL ALTO' : 'MODO NOTURNO · BAIXA ILUMINAÇÃO';
                    btnNight?.classList.add('bg-[#FABB18]', 'text-[#0B0C0F]');
                    btnNight?.classList.remove('bg-white/10', 'text-white');
                    btnDay?.classList.remove('bg-[#FABB18]', 'text-[#0B0C0F]');
                    btnDay?.classList.add('bg-white/10', 'text-white');
                } else {
                    stage.style.background = 'linear-gradient(180deg, #93C5FD 0%, #DBEAFE 55%, #374151 56%, #1F2937 100%)';
                    if (signR1) signR1.style.filter = 'drop-shadow(0 12px 18px rgba(0,0,0,0.3))';
                    if (signR19) signR19.style.filter = 'drop-shadow(0 12px 18px rgba(0,0,0,0.3))';
                    if (statusLbl) statusLbl.textContent = 'MODO DIURNO · LUZ SOLAR DIRETA';
                    btnDay?.classList.add('bg-[#FABB18]', 'text-[#0B0C0F]');
                    btnDay?.classList.remove('bg-white/10', 'text-white');
                    btnNight?.classList.remove('bg-[#FABB18]', 'text-[#0B0C0F]');
                    btnNight?.classList.add('bg-white/10', 'text-white');
                }
            }

            let nightMode = true;
            slider?.addEventListener('input', (e) => {
                nightMode = true;
                applySim(true, Number(e.target.value));
            });
            btnDay?.addEventListener('click', () => {
                nightMode = false;
                applySim(false, 100);
            });
            btnNight?.addEventListener('click', () => {
                nightMode = true;
                applySim(true, Number(slider?.value || 85));
            });
        });
    </script>
</body>
</html>
