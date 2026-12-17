@php
    $defaultService = match ($pageKey) {
        'grafica' => 'Gráfica / Comunicação Visual',
        'sinalizacao' => 'Sinalização Vertical + Implantação',
        default => 'Sinalização Vertical + Implantação',
    };
@endphp

@if ($setting->featureEnabled('show_contact_crm_form'))
<section id="contato" class="bg-[#0B0C0F] text-white py-20 border-t border-white/10">
    <div class="max-w-[1400px] mx-auto px-5 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-5 space-y-6 reveal-left">
            <span class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#FABB18]">Orçamento Direto com a Fábrica</span>
            <h2 class="font-display font-bold text-3xl sm:text-4xl leading-tight">
                @if ($pageKey === 'grafica')
                    Solicite seu orçamento gráfico sob medida.
                @elseif ($pageKey === 'sinalizacao')
                    Envie sua demanda de sinalização horizontal ou vertical.
                @else
                    Pronto para tirar seu projeto do papel?
                @endif
            </h2>
            <p class="text-sm text-zinc-400 leading-relaxed">
                Sua solicitação entra automaticamente no nosso CRM comercial com retorno rápido pela equipe técnica da {{ $setting->brand_name }}.
            </p>

            <div class="space-y-3 pt-2 text-xs text-zinc-300">
                @if ($setting->phone)
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-md bg-white/5 border border-white/10 flex items-center justify-center text-[#FABB18]">☎</span>
                        <span>{{ $setting->phone }}</span>
                    </div>
                @endif
                @if ($setting->email)
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-md bg-white/5 border border-white/10 flex items-center justify-center text-[#FABB18]">✉</span>
                        <span>{{ $setting->email }}</span>
                    </div>
                @endif
                @if ($setting->address)
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-md bg-white/5 border border-white/10 flex items-center justify-center text-[#FABB18]">⌖</span>
                        <span>{{ $setting->address }}</span>
                    </div>
                @endif
            </div>

            @if ($setting->featureEnabled('show_order_tracking_box'))
                <div id="rastrear" class="mt-6 p-5 rounded-md bg-white/[0.03] border border-white/10 space-y-3">
                    <div class="text-[11px] font-mono uppercase tracking-widest text-[#FABB18]">Já é cliente? Rastrear Pedido</div>
                    @if (session('tracking_error'))
                        <div class="p-2.5 rounded bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs">{{ session('tracking_error') }}</div>
                    @endif
                    <form method="POST" action="{{ route('landing.track') }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="token" required placeholder="Código do pedido (ex: PED-2026-0001)"
                               class="flex-1 rounded-md bg-[#0B0C0F] border border-white/15 px-3 py-2 text-xs text-white focus:border-[#FABB18] focus:outline-none">
                        <button type="submit" class="px-4 py-2 rounded-md bg-white/10 hover:bg-[#FABB18] hover:text-[#0B0C0F] text-xs font-bold uppercase transition cursor-pointer">
                            Rastrear
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="lg:col-span-7 reveal-right">
            <div class="p-6 sm:p-8 rounded-md bg-[#12151C] border border-white/10 shadow-2xl">
                @if (session('lead_success'))
                    <div class="mb-5 p-4 rounded-md bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-sm font-medium">
                        ✓ {{ session('lead_success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('landing.lead') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="source_page" value="{{ $pageKey }}">
                    <!-- Honeypot anti-bot invisível -->
                    <div class="hidden" aria-hidden="true">
                        <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-1.5">Seu Nome *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full rounded-md bg-[#0B0C0F] border border-white/15 px-3.5 py-2.5 text-sm text-white focus:border-[#FABB18] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-1.5">Empresa / Órgão</label>
                            <input type="text" name="company_name" value="{{ old('company_name') }}"
                                   class="w-full rounded-md bg-[#0B0C0F] border border-white/15 px-3.5 py-2.5 text-sm text-white focus:border-[#FABB18] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-1.5">WhatsApp *</label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="(68) 99999-0000"
                                   class="w-full rounded-md bg-[#0B0C0F] border border-white/15 px-3.5 py-2.5 text-sm text-white focus:border-[#FABB18] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-1.5">E-mail</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="w-full rounded-md bg-[#0B0C0F] border border-white/15 px-3.5 py-2.5 text-sm text-white focus:border-[#FABB18] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-1.5">UF</label>
                            <input type="text" name="uf" value="{{ old('uf') }}" maxlength="2" placeholder="AC"
                                   class="w-full rounded-md bg-[#0B0C0F] border border-white/15 px-3.5 py-2.5 text-sm uppercase text-white focus:border-[#FABB18] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-1.5">Divisão / Tipo de Serviço</label>
                        <select name="service_type" class="w-full rounded-md bg-[#0B0C0F] border border-white/15 px-3.5 py-2.5 text-sm text-white focus:border-[#FABB18] focus:outline-none">
                            @foreach ([
                                'Sinalização Vertical + Implantação',
                                'Sinalização Horizontal & Demarcação Viária',
                                'Placas Rodoviárias / Urbanas sob Medida',
                                'Gráfica / Comunicação Visual',
                                'Impressão Digital Grandes Formatos (UV/Solvente)',
                                'Fachada em ACM, Letras Caixa ou Totem',
                                'Envelopamento de Frotas',
                            ] as $opt)
                                <option value="{{ $opt }}" @selected(old('service_type', $defaultService) === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-1.5">Detalhes do Projeto *</label>
                        <textarea name="interest" rows="3" required placeholder="Descreva quantidades, medidas, cidade/estado ou prazo desejado..."
                                  class="w-full rounded-md bg-[#0B0C0F] border border-white/15 px-3.5 py-2.5 text-sm text-white focus:border-[#FABB18] focus:outline-none">{{ old('interest') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-md bg-[#FABB18] text-[#0B0C0F] text-xs font-bold uppercase tracking-wider hover:bg-[#e7a90a] transition cursor-pointer">
                        Enviar Solicitação de Orçamento →
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endif
