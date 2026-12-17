@extends('landing.layout')

@section('content')
    {{-- 1. HERO SLIDER DA GRÁFICA INDUSTRIAL & COMUNICAÇÃO VISUAL --}}
    @include('landing.partials.hero-slider')

    {{-- 2. SOLUÇÕES & SERVIÇOS GRÁFICOS --}}
    <section id="solucoes" class="bg-[#F4F5F2] text-[#0D0E12] py-20 sm:py-24">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end reveal-up">
                <div class="lg:col-span-7">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">01 / SERVIÇOS GRÁFICOS &amp; COMUNICAÇÃO VISUAL</span>
                    <h2 class="font-display font-bold text-3xl sm:text-5xl leading-[1.08] tracking-tight mt-3">
                        Estrutura gráfica industrial para destacar sua marca.
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                        A mesma precisão industrial que fabrica nossas placas rodoviárias está disponível para sua empresa: impressão UV de grandes formatos, fachadas em ACM, frotas, totens e materiais corporativos.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($services as $idx => $srv)
                    <div class="p-6 rounded-md bg-white border border-black/10 hover:border-[#FABB18] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between {{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }}">
                        <div>
                            <div class="flex items-center justify-between text-[10px] font-mono uppercase tracking-widest text-zinc-400 mb-6">
                                <span>0{{ $idx + 1 }}</span>
                                <span class="px-2 py-0.5 rounded bg-[#F4F5F2] border border-black/10 text-zinc-700">{{ $srv->badge ?: 'GRÁFICA' }}</span>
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

    {{-- 3. PARQUE TECNOLÓGICO & MATERIAIS GRÁFICOS --}}
    @if ($setting->featureEnabled('show_materials_matrix') && $materials->count())
        <section id="engenharia" class="bg-white text-[#0D0E12] py-20 border-t border-black/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-5 reveal-left">
                    <div class="rounded-md overflow-hidden border border-black/10 shadow-lg">
                        <img src="{{ asset('images/landing/grafica-fachada.jpg') }}" alt="Fachada ACM e Envelopamento de Frota SINAL" class="w-full aspect-[4/3] object-cover">
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-6 reveal-right">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">02 / PARQUE GRÁFICO &amp; ACABAMENTO</span>
                    <h2 class="font-display font-bold text-3xl sm:text-4xl leading-tight">Tecnologia de impressão, corte CNC e insumos profissionais.</h2>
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

    {{-- 4. PROCESSO DE PRODUÇÃO GRÁFICA --}}
    @if ($steps->count())
        <section id="processo" class="bg-[#F4F5F2] text-[#0D0E12] py-20 border-t border-black/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-10">
                <div class="reveal-up">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">03 / COMO PRODUZIMOS</span>
                    <h2 class="font-display font-bold text-3xl sm:text-4xl mt-2">Do briefing à instalação com aprovação digital.</h2>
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

    {{-- 5. CASES GRÁFICOS --}}
    @if ($setting->featureEnabled('show_portfolio') && $portfolio->count())
        <section id="obras" class="bg-white text-[#0D0E12] py-20 border-t border-black/10">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 reveal-up">
                    <div>
                        <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">04 / PROJETOS ENTREGUES</span>
                        <h2 class="font-display font-bold text-3xl sm:text-4xl mt-2">Comunicação visual corporativa de alto impacto.</h2>
                    </div>
                    <a href="{{ route('landing.sinalizacao') }}" class="text-xs font-bold uppercase tracking-wider text-[#0D0E12] hover:text-[#D97706] transition">
                        Ver também Sinalização Viária →
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($portfolio as $idx => $item)
                        <div class="p-7 rounded-md bg-[#F4F5F2] border border-black/10 hover:border-[#FABB18] transition {{ $idx % 2 === 0 ? 'reveal-left' : 'reveal-right' }}">
                            <div class="flex items-center justify-between text-[11px] font-mono uppercase text-zinc-500 mb-4">
                                <span>{{ $item->badge ?: 'CASE GRÁFICO' }}</span>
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

    {{-- 6. FAQ GRÁFICA --}}
    @if ($setting->featureEnabled('show_faq') && $faqs->count())
        <section class="bg-[#F4F5F2] text-[#0D0E12] py-20 border-t border-black/10">
            <div class="max-w-4xl mx-auto px-5 sm:px-8 space-y-8">
                <div class="reveal-up">
                    <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-zinc-500">DÚVIDAS FREQUENTES</span>
                    <h2 class="font-display font-bold text-3xl mt-2">Perguntas frequentes sobre Gráfica</h2>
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
