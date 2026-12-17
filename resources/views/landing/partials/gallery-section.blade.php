@php
    $items = ($galleryItems ?? collect())->values();
    $categories = $items->pluck('badge')->filter()->unique()->values();
    $sectionNum = $pageKey === 'sinalizacao' ? '05 / GALERIA DE OBRAS' : '04 / GALERIA DE PRODUÇÃO';
    $sectionHeading = $pageKey === 'sinalizacao'
        ? 'Sinalização entregue em rodovias e cidades.'
        : 'Projetos gráficos produzidos na SINAL.';
    $crossLinkUrl = $pageKey === 'sinalizacao' ? route('landing.grafica') : route('landing.sinalizacao');
    $crossLinkText = $pageKey === 'sinalizacao' ? 'Ver também nossa Gráfica →' : 'Ver também Sinalização Viária →';

    // Padrão Mosaico Arquitetônico (ciclo de 6 posições para manter o grid sempre equilibrado)
    $mosaicSpans = [
        0 => 'md:col-span-7 md:row-span-2',
        1 => 'md:col-span-5 md:row-span-1',
        2 => 'md:col-span-5 md:row-span-1',
        3 => 'md:col-span-6 md:row-span-1',
        4 => 'md:col-span-6 md:row-span-1',
        5 => 'md:col-span-12 md:row-span-1',
    ];
@endphp

@if ($setting->featureEnabled('show_portfolio') && $items->count())
<section id="galeria" data-gallery-root class="bg-[#0B0C0F] text-white py-20 sm:py-24 border-t border-white/10">
    <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-10">
        {{-- Cabeçalho + Filtros Minimalistas --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 reveal-up">
            <div>
                <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#FABB18]">{{ $sectionNum }}</span>
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-white mt-2">{{ $sectionHeading }}</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-gallery-filter="all"
                        class="px-3.5 py-2 rounded-md border border-[#FABB18] bg-[#FABB18] text-[#0B0C0F] text-[11px] font-bold uppercase tracking-wider transition cursor-pointer">
                    Todos ({{ $items->count() }})
                </button>
                @foreach ($categories as $cat)
                    @php $slug = \Illuminate\Support\Str::slug($cat); @endphp
                    <button type="button" data-gallery-filter="{{ $slug }}"
                            class="px-3.5 py-2 rounded-md border border-white/15 bg-white/[0.04] text-zinc-300 hover:border-[#FABB18] hover:text-[#FABB18] text-[11px] font-bold uppercase tracking-wider transition cursor-pointer">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- MOSAICO FOTOGRÁFICO PURO (FULL-BLEED, SOMENTE IMAGEM + LEGENDA CURTA) --}}
        <div class="grid grid-cols-1 md:grid-cols-12 auto-rows-[210px] sm:auto-rows-[260px] gap-3.5">
            @foreach ($items as $idx => $item)
                @php
                    $catLabel = $item->badge ?: ($pageKey === 'sinalizacao' ? 'Sinalização' : 'Gráfica');
                    $catSlug = \Illuminate\Support\Str::slug($catLabel);
                    $location = is_array($item->meta) ? ($item->meta['location'] ?? ($item->meta['scope'] ?? '')) : '';
                    $imgUrl = $item->resolvedImageUrl($pageKey === 'grafica' ? 'images/landing/grafica-hero.jpg' : 'images/landing/hero-signage.jpg');
                    $spanClass = $items->count() === 4 && $idx === 3
                        ? 'md:col-span-12 md:row-span-1'
                        : ($mosaicSpans[$idx % 6] ?? 'md:col-span-6 md:row-span-1');
                @endphp
                <figure
                    data-gallery-card
                    data-gallery-cat="{{ $catSlug }}"
                    data-cat-label="{{ $catLabel }}"
                    data-loc="{{ $location }}"
                    data-title="{{ $item->title }}"
                    data-desc="{{ $item->description }}"
                    data-img="{{ $imgUrl }}"
                    class="{{ $spanClass }} group relative rounded-md overflow-hidden border border-white/10 hover:border-[#FABB18]/80 bg-[#12151C] cursor-pointer transition-all duration-500 {{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }}"
                >
                    <img src="{{ $imgUrl }}" alt="{{ $item->title }}" loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-108">

                    {{-- Gradiente editorial sutil apenas na borda inferior --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0F]/90 via-[#0B0C0F]/15 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-300"></div>

                    {{-- Ícone discreto de ampliar (sempre visível em touch mobile, hover no desktop) --}}
                    <span class="absolute top-3.5 right-3.5 w-10 h-10 rounded-md bg-[#0B0C0F]/75 border border-white/20 text-white group-hover:bg-[#FABB18] group-hover:text-[#0B0C0F] group-hover:border-[#FABB18] flex items-center justify-center text-sm opacity-90 md:opacity-0 md:group-hover:opacity-100 md:translate-y-1 md:group-hover:translate-y-0 transition-all duration-300">
                        ⤢
                    </span>

                    {{-- Pequena legenda elegante sobre a foto --}}
                    <figcaption class="absolute bottom-0 inset-x-0 p-4 sm:p-5 flex items-end justify-between gap-3">
                        <div class="min-w-0">
                            <span class="inline-block text-[10px] font-mono uppercase tracking-[0.2em] text-[#FABB18] mb-1">
                                {{ $catLabel }}@if($location) · {{ $location }}@endif
                            </span>
                            <h3 class="font-display font-bold text-sm sm:text-base text-white leading-snug truncate">
                                {{ $item->title }}
                            </h3>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <div class="flex items-center justify-between pt-2 text-xs text-zinc-400">
            <span class="font-mono text-[11px]">Clique em qualquer imagem para ampliar e ver os detalhes técnicos</span>
            <a href="{{ $crossLinkUrl }}" class="font-bold uppercase tracking-wider text-zinc-200 hover:text-[#FABB18] transition">
                {{ $crossLinkText }}
            </a>
        </div>
    </div>

    {{-- LIGHTBOX CINEMATOGRÁFICO EM TELA CHEIA (CARREGA IMAGEM + INFORMAÇÕES COMPLETAS) --}}
    <div data-gallery-lightbox class="hidden fixed inset-0 z-[80] bg-black/92 backdrop-blur-md items-center justify-center p-4 sm:p-8">
        <div class="relative max-w-5xl w-full bg-[#12151C] border border-white/15 rounded-md overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-white/10">
                <div class="flex items-center gap-3 text-xs font-mono">
                    <span data-lb-badge class="px-2.5 py-0.5 rounded bg-[#FABB18] text-[#0B0C0F] font-bold uppercase"></span>
                    <span data-lb-loc class="text-zinc-400"></span>
                </div>
                <div class="flex items-center gap-3">
                    <span data-lb-counter class="text-xs font-mono text-zinc-400">01 / 04</span>
                    <button type="button" data-lb-close aria-label="Fechar galeria"
                            class="w-8 h-8 rounded-md bg-white/10 hover:bg-[#FABB18] hover:text-[#0B0C0F] text-white text-sm font-bold flex items-center justify-center transition cursor-pointer">
                        ✕
                    </button>
                </div>
            </div>

            <div class="relative bg-[#0B0C0F] flex items-center justify-center max-h-[68vh] overflow-hidden">
                <img data-lb-img src="" alt="" class="max-h-[68vh] w-full object-contain">
                <button type="button" data-lb-prev aria-label="Foto anterior"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-md bg-black/75 border border-white/20 text-white hover:border-[#FABB18] hover:text-[#FABB18] flex items-center justify-center text-lg transition cursor-pointer">
                    ←
                </button>
                <button type="button" data-lb-next aria-label="Próxima foto"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-md bg-black/75 border border-white/20 text-white hover:border-[#FABB18] hover:text-[#FABB18] flex items-center justify-center text-lg transition cursor-pointer">
                    →
                </button>
            </div>

            <div class="p-5 sm:p-6 bg-[#12151C] border-t border-white/10 text-white">
                <h3 data-lb-title class="font-display font-bold text-lg sm:text-xl"></h3>
                <p data-lb-desc class="text-xs sm:text-sm text-zinc-400 mt-1.5 leading-relaxed"></p>
            </div>
        </div>
    </div>
</section>
@endif
