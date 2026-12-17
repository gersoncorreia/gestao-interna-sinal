@php
    $slides = $heroSlides->values();
    $fallbackImg = match ($pageKey) {
        'grafica' => 'images/landing/grafica-hero.jpg',
        'sinalizacao' => 'images/landing/hero-signage.jpg',
        default => 'images/landing/hero-signage.jpg',
    };
@endphp

<section data-hero-slider class="relative min-h-[84vh] bg-[#0B0C0F] text-white pt-36 md:pt-28 pb-14 flex flex-col justify-between overflow-hidden">
    <!-- Grade técnica sutil de fundo -->
    <div class="pointer-events-none absolute inset-0 opacity-[0.06]" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 64px 64px;"></div>

    <div class="relative z-10 max-w-[1400px] w-full mx-auto px-5 sm:px-8 my-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <!-- COLUNA ESQUERDA: CONTEÚDO DOS SLIDES (GRID OVERLAY = ALTURA 100% FIXA, ZERO SALTO) + CONTROLES -->
        <div class="lg:col-span-7 min-w-0 flex flex-col justify-between hero-reveal reveal-left">
            <div class="grid items-center min-w-0">
                @foreach ($slides as $idx => $slide)
                    @php
                        $meta = is_array($slide->meta) ? $slide->meta : [];
                        $ctaLabel = $meta['cta_label'] ?? 'Solicitar Orçamento';
                        $ctaUrl = $meta['cta_url'] ?? '#contato';
                        $ctaSecLabel = $meta['cta_secondary_label'] ?? null;
                        $ctaSecUrl = $meta['cta_secondary_url'] ?? null;
                    @endphp
                    <div data-slide-text
                         class="col-start-1 row-start-1 space-y-5 py-2 transition-all duration-500 ease-out {{ $idx === 0 ? 'opacity-100 translate-y-0 visible' : 'opacity-0 translate-y-3 invisible pointer-events-none' }}">
                        @if ($slide->badge)
                            <div class="inline-flex items-center gap-3 text-[11px] font-mono uppercase tracking-[0.22em] text-[#FABB18]">
                                <span class="w-8 h-[1px] bg-[#FABB18]"></span>
                                <span>{{ $slide->badge }}</span>
                            </div>
                        @endif

                        <h1 class="font-display font-bold text-3xl sm:text-5xl lg:text-[50px] leading-[1.06] tracking-tight text-white break-words">
                            {{ $slide->title }}
                        </h1>

                        <p class="text-sm sm:text-base text-zinc-400 leading-relaxed max-w-2xl">
                            {{ $slide->description }}
                        </p>

                        @php
                            $cleanCtaLabel = trim(str_replace('→', '', $ctaLabel));
                        @endphp
                        <div data-slider-pause class="flex flex-wrap items-center gap-3 pt-2">
                            <a href="{{ $ctaUrl }}"
                               class="w-full sm:w-auto justify-center inline-flex items-center gap-2.5 px-6 py-3.5 rounded-md bg-[#FABB18] text-[#0B0C0F] text-xs font-bold uppercase tracking-wider hover:bg-[#e7a90a] transition shadow-lg shadow-[#FABB18]/15 group">
                                <span>{{ $cleanCtaLabel }}</span>
                                <span class="transition-transform duration-200 group-hover:translate-x-1">→</span>
                            </a>

                            @if ($ctaSecLabel && $ctaSecUrl)
                                <a href="{{ $ctaSecUrl }}"
                                   class="w-full sm:w-auto justify-center inline-flex items-center gap-2 px-6 py-3.5 rounded-md border border-white/20 bg-white/[0.04] text-white text-xs font-bold uppercase tracking-wider hover:border-[#FABB18] hover:text-[#FABB18] transition">
                                    {{ $ctaSecLabel }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- CONTROLES DO CARROSSEL (POSIÇÃO 100% ESTÁVEL, NÃO SOBE NEM DESCE) -->
            @if ($slides->count() > 1)
                <div data-slider-pause class="flex items-center justify-between gap-4 mt-6 pt-4 border-t border-white/10 max-w-xl">
                    <div class="flex items-center gap-2">
                        <button type="button" data-slide-prev aria-label="Slide anterior"
                                class="w-11 h-11 rounded-md border border-white/15 bg-white/[0.04] hover:border-[#FABB18] hover:text-[#FABB18] flex items-center justify-center text-sm transition cursor-pointer">
                            ←
                        </button>
                        <button type="button" data-slide-next aria-label="Próximo slide"
                                class="w-11 h-11 rounded-md border border-white/15 bg-white/[0.04] hover:border-[#FABB18] hover:text-[#FABB18] flex items-center justify-center text-sm transition cursor-pointer">
                            →
                        </button>
                        <span data-slide-counter class="ml-2 text-xs font-mono tracking-widest text-zinc-400">
                            01 / {{ str_pad((string) $slides->count(), 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <div class="flex items-center gap-1.5">
                        @foreach ($slides as $idx => $s)
                            <button type="button" data-slide-dot aria-label="Ir para slide {{ $idx + 1 }}"
                                    class="h-1.5 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-8 bg-[#FABB18]' : 'w-2.5 bg-white/25 hover:bg-white/50' }}"></button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- COLUNA DIREITA: FRAME EDITORIAL COMPACTO COM CROSSFADE DAS IMAGENS DOS SLIDES -->
        <div class="lg:col-span-5 min-w-0 hero-reveal reveal-right">
            <div class="relative aspect-[4/3] max-h-[410px] w-full rounded-md overflow-hidden border border-white/15 bg-[#12151C] shadow-2xl">
                @foreach ($slides as $idx => $slide)
                    <div data-slide-img class="absolute inset-0 transition-all duration-700 ease-out {{ $idx === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-105 pointer-events-none' }}">
                        <img src="{{ $slide->resolvedImageUrl($fallbackImg) }}"
                             alt="{{ $slide->title }}"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0F]/85 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded bg-[#0B0C0F]/80 border border-white/15 text-[10px] font-mono uppercase tracking-widest text-[#FABB18] truncate">
                                {{ $slide->badge ?: $setting->brand_name }}
                            </span>
                            <span class="text-[10px] font-mono text-zinc-300 bg-[#0B0C0F]/75 px-2 py-1 rounded border border-white/10">
                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}/{{ str_pad((string) $slides->count(), 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- FAIXA DE MÉTRICAS TÉCNICAS NO RODAPÉ DO HERO -->
    @if (! empty($setting->hero_stats))
        <div class="relative z-10 max-w-[1400px] w-full mx-auto px-5 sm:px-8 mt-10 pt-6 border-t border-white/10 grid grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($setting->hero_stats as $stat)
                <div class="flex flex-col">
                    <span class="font-display font-bold text-xl sm:text-2xl text-[#FABB18]">{{ $stat['value'] ?? '' }}</span>
                    <span class="text-xs text-zinc-400 mt-0.5">{{ $stat['label'] ?? '' }}</span>
                </div>
            @endforeach
        </div>
    @endif
</section>
