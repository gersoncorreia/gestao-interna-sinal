@extends('landing.layout')

@section('content')
    {{-- 1. HERO SLIDER DE SINALIZAÇÃO (HORIZONTAL + VERTICAL + IMPLANTAÇÃO) --}}
    @include('landing.partials.hero-slider')

    {{-- 2. SOLUÇÕES & ESCOPOS DE SINALIZAÇÃO HORIZONTAL E VERTICAL --}}
    <section id="solucoes" class="bg-[#F4F5F2] text-[#0D0E12] py-20 sm:py-24">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end reveal-up">
                <div class="lg:col-span-7">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">01 / SINALIZAÇÃO HORIZONTAL &amp; VERTICAL</span>
                    <h2 class="font-display font-bold text-3xl sm:text-5xl leading-[1.08] tracking-tight mt-3">
                        Da placa unitária à rodovia totalmente sinalizada.
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                        Atuamos em todas as frentes da sinalização viária e industrial: placas normativas em ACM e aço galvanizado, pintura horizontal no pavimento, dispositivos refletivos e implantação em campo.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($services as $idx => $srv)
                    <div class="p-6 rounded-md bg-white border border-black/10 hover:border-[#FABB18] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between {{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }}">
                        <div>
                            <div class="flex items-center justify-between text-[10px] font-mono uppercase tracking-widest text-zinc-400 mb-6">
                                <span>0{{ $idx + 1 }}</span>
                                <span class="px-2 py-0.5 rounded bg-[#F4F5F2] border border-black/10 text-zinc-700">{{ $srv->badge ?: 'SINALIZAÇÃO' }}</span>
                            </div>
                            <h3 class="font-display font-bold text-lg text-[#0D0E12] mb-2.5">{{ $srv->title }}</h3>
                            <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">{{ $srv->description }}</p>
                        </div>
                        @if (! empty($srv->meta['tag']))
                            <div class="mt-6 pt-4 border-t border-black/10 text-[11px] font-mono text-zinc-500 flex items-center justify-between">
                                <span>{{ $srv->meta['tag'] }}</span>
                                <span class="text-[#0D0E12] font-bold">→</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. SIMULADOR INTERATIVO DE REFLETIVIDADE (DIA VS. NOITE) --}}
    <section id="refletividade" class="bg-[#0B0C0F] text-white py-20 border-t border-white/10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 space-y-5 reveal-left">
                <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#FABB18]">02 / TESTE DE REFLETIVIDADE ABNT NBR 14644</span>
                <h2 class="font-display font-bold text-3xl sm:text-4xl leading-tight">
                    Visibilidade real sob luz solar e farol alto noturno.
                </h2>
                <p class="text-sm text-zinc-400 leading-relaxed">
                    Alterne entre modo diurno e noturno ou ajuste a incidência do farol para simular o desempenho das películas prismáticas aplicadas nas placas da {{ $setting->brand_name }}.
                </p>

                <div class="flex items-center gap-2 pt-2">
                    <button id="btn-mode-night" type="button" class="px-4 py-2 rounded-md bg-[#FABB18] text-[#0B0C0F] text-xs font-bold uppercase tracking-wider cursor-pointer transition">
                        Modo Noturno
                    </button>
                    <button id="btn-mode-day" type="button" class="px-4 py-2 rounded-md bg-white/10 text-white text-xs font-bold uppercase tracking-wider cursor-pointer transition">
                        Modo Diurno
                    </button>
                </div>

                <div class="pt-2 space-y-2">
                    <div class="flex justify-between text-xs font-mono text-zinc-400">
                        <span>Intensidade do Farol</span>
                        <span id="headlight-pct" class="text-[#FABB18] font-bold">85%</span>
                    </div>
                    <input id="headlight-slider" type="range" min="15" max="100" value="85" class="w-full accent-[#FABB18] cursor-pointer">
                </div>
            </div>

            <div class="lg:col-span-7 reveal-right">
                <div id="sim-stage" class="relative rounded-md border border-white/15 p-8 sm:p-12 min-h-[300px] flex flex-col items-center justify-center gap-6 transition-all duration-500"
                     style="background: radial-gradient(circle at 50% 45%, rgba(250,187,24,0.25), #06070A 74%);">
                    <span id="sim-status-label" class="absolute top-4 left-4 text-[10px] font-mono uppercase tracking-widest text-zinc-300 bg-black/50 px-2.5 py-1 rounded border border-white/10">
                        MODO NOTURNO · INCIDÊNCIA DE FAROL ALTO
                    </span>

                    <div class="flex items-center justify-center gap-8 sm:gap-14 mt-4">
                        <div id="sign-r1" class="w-28 h-28 sm:w-36 sm:h-36 flex items-center justify-center bg-red-600 border-4 border-white text-white font-display font-black text-2xl sm:text-3xl tracking-wider shadow-2xl transition-all duration-300"
                             style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%); filter: brightness(1.15) drop-shadow(0 0 24px rgba(239,68,68,0.65));">
                            PARE
                        </div>

                        <div id="sign-r19" class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-white border-[10px] border-red-600 flex flex-col items-center justify-center text-[#0B0C0F] shadow-2xl transition-all duration-300"
                             style="filter: brightness(1.15) drop-shadow(0 0 22px rgba(255,255,255,0.55));">
                            <span class="font-display font-black text-3xl sm:text-4xl leading-none">80</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider">km/h</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. ENGENHARIA & MATERIAIS (HORIZONTAL + VERTICAL) --}}
    @if ($setting->featureEnabled('show_materials_matrix') && $materials->count())
        <section id="materiais" class="bg-white text-[#0D0E12] py-20 border-t border-black/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-5 reveal-left">
                    <div class="rounded-md overflow-hidden border border-black/10 shadow-lg">
                        <img src="{{ asset('images/landing/horizontal-signage.jpg') }}" alt="Sinalização Horizontal e Vertical" class="w-full aspect-[4/3] object-cover">
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-6 reveal-right">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">03 / ENGENHARIA &amp; ESPECIFICAÇÕES</span>
                    <h2 class="font-display font-bold text-3xl sm:text-4xl leading-tight">Materiais certificados para durabilidade extrema.</h2>
                    <div class="space-y-4">
                        @foreach ($materials as $mat)
                            <div class="p-5 rounded-md bg-[#F4F5F2] border border-black/10 hover:border-[#FABB18] transition">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                    <h3 class="font-display font-bold text-base text-[#0D0E12]">{{ $mat->title }}</h3>
                                    @if (! empty($mat->meta['durability']))
                                        <span class="text-[11px] font-mono font-bold px-2.5 py-0.5 rounded bg-[#0B0C0F] text-[#FABB18]">{{ $mat->meta['durability'] }}</span>
                                    @endif
                                </div>
                                <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">{{ $mat->description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 5. PROCESSO + OBRAS + FAQ --}}
    @if ($steps->count())
        <section id="processo" class="bg-[#F4F5F2] text-[#0D0E12] py-20 border-t border-black/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-10">
                <div class="reveal-up">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">04 / MÉTODO DE ENTREGA</span>
                    <h2 class="font-display font-bold text-3xl sm:text-4xl mt-2">Do projeto técnico à obra entregue.</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($steps as $idx => $st)
                        <div class="p-6 rounded-md bg-white border border-black/10 {{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }}">
                            <div class="text-2xl font-display font-black text-[#FABB18] mb-3">{{ $st->badge ?: '0' . ($idx + 1) }}</div>
                            <h3 class="font-display font-bold text-base text-[#0D0E12] mb-2">{{ $st->title }}</h3>
                            <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">{{ $st->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($setting->featureEnabled('show_portfolio') && $portfolio->count())
        <section id="obras" class="bg-white text-[#0D0E12] py-20 border-t border-black/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal-up">
                    <div>
                        <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">05 / OBRAS EM DESTAQUE</span>
                        <h2 class="font-display font-bold text-3xl sm:text-4xl mt-2">Sinalização entregue em rodovias e cidades.</h2>
                    </div>
                    <a href="{{ route('landing.grafica') }}" class="text-xs font-bold uppercase tracking-wider text-[#0D0E12] hover:text-[#D97706] transition">
                        Ver também nossa Gráfica →
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($portfolio as $idx => $item)
                        <div class="p-7 rounded-md bg-[#F4F5F2] border border-black/10 hover:border-[#FABB18] transition {{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }}">
                            <div class="flex items-center justify-between text-[11px] font-mono uppercase text-zinc-500 mb-4">
                                <span>{{ $item->badge ?: 'OBRA' }}</span>
                                @if (! empty($item->meta['scope']))
                                    <span class="px-2.5 py-0.5 rounded bg-[#0B0C0F] text-[#FABB18]">{{ $item->meta['scope'] }}</span>
                                @endif
                            </div>
                            <h3 class="font-display font-bold text-xl text-[#0D0E12] mb-2">{{ $item->title }}</h3>
                            <p class="text-sm text-zinc-600 leading-relaxed">{{ $item->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($setting->featureEnabled('show_faq') && $faqs->count())
        <section class="bg-[#F4F5F2] text-[#0D0E12] py-20 border-t border-black/10">
            <div class="max-w-4xl mx-auto px-5 sm:px-8 space-y-8">
                <div class="reveal-up">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">DÚVIDAS TÉCNICAS</span>
                    <h2 class="font-display font-bold text-3xl mt-2">Perguntas frequentes sobre Sinalização</h2>
                </div>
                <div class="space-y-3">
                    @foreach ($faqs as $f)
                        <details class="group rounded-md bg-white border border-black/10 p-5 open:border-[#FABB18] transition">
                            <summary class="flex items-center justify-between cursor-pointer list-none font-display font-bold text-base text-[#0D0E12]">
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

    @include('landing.partials.contact-section')
@endsection
