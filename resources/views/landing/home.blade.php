@extends('landing.layout')

@section('content')
    {{-- 1. HERO SLIDER / CARROSSEL PRINCIPAL (SINALIZAÇÃO + GRÁFICA) --}}
    @include('landing.partials.hero-slider')

    {{-- 2. VITRINE DAS DUAS DIVISÕES DA SINAL (SPLIT 50/50) --}}
    <section id="divisoes" class="bg-[#F4F5F2] text-[#0D0E12] py-20 sm:py-24">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end reveal-up">
                <div class="lg:col-span-7">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">01 / DUAS DIVISÕES INTEGRADAS</span>
                    <h2 class="font-display font-bold text-3xl sm:text-5xl leading-[1.08] tracking-tight mt-3">
                        {{ $setting->homeField('headline') }}
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                        {{ $setting->homeField('subtitle') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- CARD 01: SINALIZAÇÃO (HORIZONTAL & VERTICAL) --}}
                <div class="group rounded-md bg-white border border-black/10 overflow-hidden shadow-sm hover:shadow-xl hover:border-[#FABB18] transition-all duration-300 flex flex-col reveal-left">
                    <div class="relative aspect-[16/9] overflow-hidden bg-[#0B0C0F]">
                        <img src="{{ $setting->resolvedPageImage('sinalizacao') }}"
                             alt="{{ $setting->homeField('signage_card_title') }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0F]/80 via-[#0B0C0F]/15 to-transparent"></div>
                        <span class="absolute top-4 left-4 px-3 py-1 rounded bg-[#0B0C0F]/85 border border-white/15 text-[10px] font-mono uppercase tracking-[0.2em] text-[#FABB18]">
                            {{ $setting->homeField('signage_card_badge') }}
                        </span>
                    </div>
                    <div class="p-7 sm:p-8 flex-1 flex flex-col justify-between space-y-6">
                        <div class="space-y-3">
                            <h3 class="font-display font-bold text-2xl sm:text-3xl text-[#0D0E12]">
                                {{ $setting->homeField('signage_card_title') }}
                            </h3>
                            <p class="text-sm text-zinc-600 leading-relaxed">
                                {{ $setting->homeField('signage_card_desc') }}
                            </p>
                            <div class="flex flex-wrap gap-2 pt-2">
                                <span class="px-2.5 py-1 rounded bg-[#F4F5F2] border border-black/10 text-[11px] font-mono text-zinc-700">Sinalização Vertical (R / A / I)</span>
                                <span class="px-2.5 py-1 rounded bg-[#F4F5F2] border border-black/10 text-[11px] font-mono text-zinc-700">Sinalização Horizontal</span>
                                <span class="px-2.5 py-1 rounded bg-[#F4F5F2] border border-black/10 text-[11px] font-mono text-zinc-700">DNIT · CONTRAN · ABNT</span>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-black/10 flex items-center justify-between">
                            <a href="{{ route('landing.sinalizacao') }}"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-[#0B0C0F] text-[#FABB18] text-xs font-bold uppercase tracking-wider hover:bg-[#FABB18] hover:text-[#0B0C0F] transition">
                                {{ $setting->homeField('signage_card_cta') }}
                            </a>
                            <span class="text-xs font-mono text-zinc-400">01 / SINALIZAÇÃO</span>
                        </div>
                    </div>
                </div>

                {{-- CARD 02: GRÁFICA & COMUNICAÇÃO VISUAL --}}
                <div class="group rounded-md bg-white border border-black/10 overflow-hidden shadow-sm hover:shadow-xl hover:border-[#FABB18] transition-all duration-300 flex flex-col reveal-right">
                    <div class="relative aspect-[16/9] overflow-hidden bg-[#0B0C0F]">
                        <img src="{{ $setting->resolvedPageImage('grafica') }}"
                             alt="{{ $setting->homeField('grafica_card_title') }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B0C0F]/80 via-[#0B0C0F]/15 to-transparent"></div>
                        <span class="absolute top-4 left-4 px-3 py-1 rounded bg-[#0B0C0F]/85 border border-white/15 text-[10px] font-mono uppercase tracking-[0.2em] text-[#FABB18]">
                            {{ $setting->homeField('grafica_card_badge') }}
                        </span>
                    </div>
                    <div class="p-7 sm:p-8 flex-1 flex flex-col justify-between space-y-6">
                        <div class="space-y-3">
                            <h3 class="font-display font-bold text-2xl sm:text-3xl text-[#0D0E12]">
                                {{ $setting->homeField('grafica_card_title') }}
                            </h3>
                            <p class="text-sm text-zinc-600 leading-relaxed">
                                {{ $setting->homeField('grafica_card_desc') }}
                            </p>
                            <div class="flex flex-wrap gap-2 pt-2">
                                <span class="px-2.5 py-1 rounded bg-[#F4F5F2] border border-black/10 text-[11px] font-mono text-zinc-700">Impressão UV &amp; Solvente</span>
                                <span class="px-2.5 py-1 rounded bg-[#F4F5F2] border border-black/10 text-[11px] font-mono text-zinc-700">Fachadas ACM &amp; Totens</span>
                                <span class="px-2.5 py-1 rounded bg-[#F4F5F2] border border-black/10 text-[11px] font-mono text-zinc-700">Frotas &amp; Brindes</span>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-black/10 flex items-center justify-between">
                            <a href="{{ route('landing.grafica') }}"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-md bg-[#0B0C0F] text-[#FABB18] text-xs font-bold uppercase tracking-wider hover:bg-[#FABB18] hover:text-[#0B0C0F] transition">
                                {{ $setting->homeField('grafica_card_cta') }}
                            </a>
                            <span class="text-xs font-mono text-zinc-400">02 / GRÁFICA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. POR QUE PRODUZIR INTERNAMENTE FAZ DIFERENÇA --}}
    <section class="bg-white text-[#0D0E12] py-20 border-t border-black/10">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end reveal-up">
                <div class="lg:col-span-7">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">02 / PRODUÇÃO VERTICALIZADA</span>
                    <h2 class="font-display font-bold text-3xl sm:text-4xl leading-tight mt-3">
                        {{ $setting->homeField('authority_title') }}
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm text-zinc-600 leading-relaxed">
                        {{ $setting->homeField('authority_desc') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($services as $idx => $item)
                    <div class="p-6 rounded-md bg-[#F4F5F2] border border-black/10 hover:border-[#FABB18] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between {{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }}">
                        <div>
                            <div class="flex items-center justify-between text-[10px] font-mono uppercase tracking-widest text-zinc-500 mb-5">
                                <span>0{{ $idx + 1 }}</span>
                                <span class="px-2 py-0.5 rounded bg-white border border-black/10 text-[#0D0E12]">{{ $item->badge ?: 'SINAL' }}</span>
                            </div>
                            <h3 class="font-display font-bold text-lg text-[#0D0E12] mb-2">{{ $item->title }}</h3>
                            <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">{{ $item->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. FORMULÁRIO DE ORÇAMENTO & RASTREIO --}}
    @include('landing.partials.contact-section')
@endsection
