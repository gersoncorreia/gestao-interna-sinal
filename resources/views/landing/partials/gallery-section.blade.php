@php
    $items = ($galleryItems ?? collect())->values();
    $categories = $items->pluck('badge')->filter()->unique()->values();
    $sectionNum = $pageKey === 'sinalizacao' ? '05 / GALERIA DE OBRAS & SERVIÇOS' : '04 / GALERIA DE PRODUÇÃO GRÁFICA';
    $sectionHeading = $pageKey === 'sinalizacao'
        ? 'Sinalização entregue em rodovias, cidades e indústrias.'
        : 'Projetos gráficos e comunicação visual produzidos na SINAL.';
    $crossLinkUrl = $pageKey === 'sinalizacao' ? route('landing.grafica') : route('landing.sinalizacao');
    $crossLinkText = $pageKey === 'sinalizacao' ? 'Ver também nossa Gráfica →' : 'Ver também Sinalização Viária →';
@endphp

@if ($setting->featureEnabled('show_portfolio') && $items->count())
<section id="galeria" data-gallery-root class="bg-white text-[#0D0E12] py-20 border-t border-black/10">
    <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-10">
        {{-- Cabeçalho + Filtros de Categoria --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 reveal-up">
            <div>
                <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">{{ $sectionNum }}</span>
                <h2 class="font-display font-bold text-3xl sm:text-4xl mt-2">{{ $sectionHeading }}</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-gallery-filter="all"
                        class="px-3.5 py-2 rounded-md border border-[#0B0C0F] bg-[#0B0C0F] text-[#FABB18] text-[11px] font-bold uppercase tracking-wider transition cursor-pointer">
                    Todos ({{ $items->count() }})
                </button>
                @foreach ($categories as $cat)
                    @php $slug = \Illuminate\Support\Str::slug($cat); @endphp
                    <button type="button" data-gallery-filter="{{ $slug }}"
                            class="px-3.5 py-2 rounded-md border border-black/15 bg-white text-zinc-600 hover:border-[#0B0C0F] hover:text-[#0B0C0F] text-[11px] font-bold uppercase tracking-wider transition cursor-pointer">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Grade Fotográfica Editorial Premium --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($items as $idx => $item)
                @php
                    $catLabel = $item->badge ?: ($pageKey === 'sinalizacao' ? 'Sinalização' : 'Gráfica');
                    $catSlug = \Illuminate\Support\Str::slug($catLabel);
                    $location = is_array($item->meta) ? ($item->meta['location'] ?? ($item->meta['scope'] ?? '')) : '';
                    $imgUrl = $item->resolvedImageUrl($pageKey === 'grafica' ? 'images/landing/grafica-hero.jpg' : 'images/landing/hero-signage.jpg');
                @endphp
                <article
                    data-gallery-card
                    data-gallery-cat="{{ $catSlug }}"
                    data-cat-label="{{ $catLabel }}"
                    data-loc="{{ $location }}"
                    data-title="{{ $item->title }}"
                    data-desc="{{ $item->description }}"
                    data-img="{{ $imgUrl }}"
                    class="group relative rounded-md overflow-hidden border border-black/10 bg-[#0B0C0F] cursor-pointer shadow-sm hover:shadow-xl hover:border-[#FABB18] transition-all duration-300 flex flex-col {{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }}"
                >
                    <div class="relative aspect-[4/3] overflow-hidden bg-[#12151C]">
                        <img src="{{ $imgUrl }}" alt="{{ $item->title }}" loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0F]/90 via-[#0B0C0F]/20 to-transparent"></div>

                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded bg-[#0B0C0F]/85 border border-white/15 text-[10px] font-mono uppercase tracking-wider text-[#FABB18]">
                                {{ $catLabel }}
                            </span>
                            <span class="px-2 py-1 rounded bg-[#0B0C0F]/75 border border-white/15 text-[10px] font-mono text-white opacity-0 group-hover:opacity-100 transition-opacity">
                                Ampliar ⤢
                            </span>
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between bg-[#F4F5F2] text-[#0D0E12]">
                        <div>
                            @if ($location)
                                <div class="text-[10px] font-mono uppercase tracking-widest text-zinc-500 mb-1">{{ $location }}</div>
                            @endif
                            <h3 class="font-display font-bold text-base text-[#0D0E12] group-hover:text-[#D97706] transition-colors line-clamp-2">
                                {{ $item->title }}
                            </h3>
                            <p class="text-xs text-zinc-600 mt-1.5 leading-relaxed line-clamp-2">
                                {{ $item->description }}
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-black/10 flex items-center justify-between text-[11px] font-mono text-zinc-500">
                            <span>Ver detalhes</span>
                            <span class="text-[#0D0E12] font-bold group-hover:translate-x-0.5 transition-transform">⤢</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="flex justify-end pt-2">
            <a href="{{ $crossLinkUrl }}" class="text-xs font-bold uppercase tracking-wider text-[#0D0E12] hover:text-[#D97706] transition">
                {{ $crossLinkText }}
            </a>
        </div>
    </div>

    {{-- LIGHTBOX PROFISSIONAL EM TELA CHEIA --}}
    <div data-gallery-lightbox class="hidden fixed inset-0 z-[80] bg-black/90 backdrop-blur-sm items-center justify-center p-4 sm:p-8">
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

            <div class="relative bg-[#0B0C0F] flex items-center justify-center max-h-[65vh] overflow-hidden">
                <img data-lb-img src="" alt="" class="max-h-[65vh] w-full object-contain">
                <button type="button" data-lb-prev aria-label="Foto anterior"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-md bg-black/70 border border-white/20 text-white hover:border-[#FABB18] hover:text-[#FABB18] flex items-center justify-center text-lg transition cursor-pointer">
                    ←
                </button>
                <button type="button" data-lb-next aria-label="Próxima foto"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-md bg-black/70 border border-white/20 text-white hover:border-[#FABB18] hover:text-[#FABB18] flex items-center justify-center text-lg transition cursor-pointer">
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
