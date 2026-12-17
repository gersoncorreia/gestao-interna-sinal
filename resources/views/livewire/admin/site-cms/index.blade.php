<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">CMS Integrado — Frente do Site</span>
            <h1 class="text-2xl font-display font-bold text-[var(--text-main)]">Gerenciador da Landing Page</h1>
            <p class="text-sm text-[var(--text-muted)]">Edite textos, serviços, portfólio, contatos e ative/desative funcionalidades públicas sem alterar código.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('landing.home') }}" target="_blank" class="btn-secondary text-xs">
                Visualizar Site ao Vivo ↗
            </a>
            <button wire:click="saveSettings" class="btn-primary text-xs">
                Salvar & Publicar
            </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif

    <!-- Abas do CMS -->
    <div class="flex flex-wrap gap-2 border-b border-[var(--border-main)] pb-2">
        @foreach ([
            'hero' => 'Hero & Identidade',
            'blocos' => 'Blocos & Seções',
            'seo' => 'SEO & Compartilhamento',
            'modulos' => 'Funcionalidades Públicas',
            'contato' => 'Contato, WhatsApp & Rodapé',
        ] as $k => $lbl)
            <button wire:click="$set('activeTab', '{{ $k }}')"
                class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $activeTab === $k ? 'bg-primary text-[#0B0F19]' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)] hover:text-[var(--text-main)]' }}">
                {{ $lbl }}
            </button>
        @endforeach
    </div>

    <!-- ABA HERO -->
    @if ($activeTab === 'hero')
        <div class="card-v p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Nome da Marca</label>
                <input wire:model="brand_name" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
            <div>
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Tagline / Submarca</label>
                <input wire:model="brand_tagline" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
            <div class="md:col-span-2">
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Selo Superior (Badge Normativo)</label>
                <input wire:model="hero_badge" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
            <div class="md:col-span-2">
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Título Principal (Hero Headline)</label>
                <input wire:model="hero_title" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)] font-bold">
            </div>
            <div class="md:col-span-2">
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Subtítulo / Proposta de Valor</label>
                <textarea wire:model="hero_subtitle" rows="3" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]"></textarea>
            </div>
            <div>
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Botão Primário (CTA)</label>
                <input wire:model="hero_cta_primary" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
            <div>
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Botão Secundário (WhatsApp)</label>
                <input wire:model="hero_cta_secondary" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
        </div>
    @endif

    <!-- ABA BLOCOS -->
    @if ($activeTab === 'blocos')
        <div class="card-v p-5 space-y-3">
            <h3 class="font-bold text-sm text-[var(--text-main)]">Adicionar Novo Card / Item à Landing Page</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                <select wire:model="newSectionType" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                    @foreach ($sectionTypes as $sk => $sl)
                        <option value="{{ $sk }}">{{ $sl }}</option>
                    @endforeach
                </select>
                <input wire:model="newBadge" type="text" placeholder="Selo / Tag (ex: Escopo C, AC/RO)" class="rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                <input wire:model="newTitle" type="text" placeholder="Título do card / pergunta" class="md:col-span-2 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                <textarea wire:model="newDescription" rows="2" placeholder="Descrição detalhada ou resposta..." class="md:col-span-3 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]"></textarea>
                <button wire:click="addBlock" class="btn-primary text-xs">+ Adicionar Bloco</button>
            </div>
        </div>

        <div class="space-y-4">
            @foreach ($sectionTypes as $typeKey => $typeLabel)
                @php $list = $blocksByType->get($typeKey, collect()); @endphp
                <div class="card-v p-5 space-y-3">
                    <div class="flex items-center justify-between border-b border-[var(--border-main)] pb-2">
                        <h4 class="font-bold text-sm text-primary">{{ $typeLabel }}</h4>
                        <span class="text-xs text-[var(--text-muted)]">{{ $list->count() }} item(ns)</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach ($list as $b)
                            <div class="p-3 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] flex items-start justify-between gap-3 {{ !$b->active ? 'opacity-50' : '' }}">
                                <div class="text-xs space-y-1">
                                    @if ($b->badge) <span class="px-2 py-0.5 rounded bg-primary/15 text-primary font-bold text-[10px] uppercase">{{ $b->badge }}</span> @endif
                                    <div class="font-bold text-[var(--text-main)]">{{ $b->title }}</div>
                                    <div class="text-[var(--text-muted)]">{{ $b->description }}</div>
                                </div>
                                <div class="flex flex-col gap-1 shrink-0 text-[11px]">
                                    <button wire:click="toggleBlock({{ $b->id }})" class="px-2 py-1 rounded bg-[var(--bg-card)] border border-[var(--border-main)] font-semibold">
                                        {{ $b->active ? 'Ocultar' : 'Ativar' }}
                                    </button>
                                    <button wire:click="deleteBlock({{ $b->id }})" class="px-2 py-1 rounded bg-rose-500/15 text-rose-400 font-semibold">Excluir</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- ABA SEO & COMPARTILHAMENTO -->
    @if ($activeTab === 'seo')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Formulário SEO -->
            <div class="lg:col-span-7 card-v p-6 space-y-4 text-sm">
                <div>
                    <div class="flex justify-between text-xs">
                        <label class="font-bold uppercase text-[var(--text-muted)]">Título SEO (Google / WhatsApp)</label>
                        <span class="font-mono {{ mb_strlen($seo_title) <= 60 ? 'text-emerald-400' : 'text-amber-400' }}">{{ mb_strlen($seo_title) }}/60 caracteres</span>
                    </div>
                    <input wire:model.live="seo_title" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
                </div>

                <div>
                    <div class="flex justify-between text-xs">
                        <label class="font-bold uppercase text-[var(--text-muted)]">Meta Description</label>
                        <span class="font-mono {{ mb_strlen($seo_description) <= 160 ? 'text-emerald-400' : 'text-amber-400' }}">{{ mb_strlen($seo_description) }}/160 caracteres</span>
                    </div>
                    <textarea wire:model.live="seo_description" rows="3" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]"></textarea>
                </div>

                <div>
                    <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Palavras-chave (separadas por vírgula)</label>
                    <input wire:model="seo_keywords" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-xs text-[var(--text-main)]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-[var(--border-main)] text-xs">
                    <div>
                        <label class="font-bold uppercase text-[var(--text-muted)] block mb-1">Imagem de Capa (WhatsApp / Redes — 1200×630 JPG/PNG)</label>
                        <input type="file" wire:model="ogImageUpload" accept=".jpg,.jpeg,.png" class="w-full text-xs text-[var(--text-main)]">
                    </div>
                    <div>
                        <label class="font-bold uppercase text-[var(--text-muted)] block mb-1">Favicon da Aba (PNG/ICO)</label>
                        <input type="file" wire:model="faviconUpload" accept=".png,.ico,.jpg,.jpeg" class="w-full text-xs text-[var(--text-main)]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-[var(--border-main)] text-xs">
                    <div>
                        <label class="font-bold uppercase text-[var(--text-muted)]">Indexação (Robots)</label>
                        <select wire:model="seo_robots" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)]">
                            <option value="index, follow">Indexar no Google (index, follow)</option>
                            <option value="noindex, nofollow">Ocultar do Google (noindex)</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-bold uppercase text-[var(--text-muted)]">Google Analytics (GA4)</label>
                        <input wire:model="google_analytics_id" type="text" placeholder="G-XXXXXXXXXX" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)] font-mono">
                    </div>
                    <div>
                        <label class="font-bold uppercase text-[var(--text-muted)]">Meta Pixel ID</label>
                        <input wire:model="meta_pixel_id" type="text" placeholder="Opcional" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-[var(--text-main)] font-mono">
                    </div>
                </div>

                <div class="flex justify-between items-center pt-2">
                    <button wire:click="resetDefaultSeoAssets" type="button" class="text-xs font-semibold text-[var(--text-muted)] hover:text-rose-400">
                        Restaurar capa e favicon padrão SINAL
                    </button>
                    <button wire:click="saveSettings" class="btn-primary text-xs">Salvar Configurações SEO</button>
                </div>
            </div>

            <!-- Prévias Ao Vivo (WhatsApp + Google) -->
            <div class="lg:col-span-5 space-y-5">
                <!-- Preview WhatsApp / Telegram -->
                <div class="card-v p-5 space-y-3">
                    <div class="text-xs font-bold uppercase text-emerald-400">Prévia no WhatsApp / Telegram</div>
                    <div class="rounded-xl overflow-hidden border border-[var(--border-main)] bg-[#0B141A] max-w-sm">
                        <img src="{{ $currentOgImageUrl }}" alt="Capa OG" class="w-full aspect-[1200/630] object-cover">
                        <div class="p-3 space-y-1">
                            <div class="text-xs font-bold text-white line-clamp-2">{{ $seo_title ?: $brand_name }}</div>
                            <div class="text-[11px] text-zinc-400 line-clamp-2">{{ $seo_description }}</div>
                            <div class="text-[10px] font-mono text-zinc-500">{{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'sinal.com.br' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Preview Google Search -->
                <div class="card-v p-5 space-y-2">
                    <div class="text-xs font-bold uppercase text-sky-400">Prévia no Google</div>
                    <div class="p-4 rounded-xl bg-white text-zinc-900 space-y-1">
                        <div class="flex items-center gap-2 text-xs text-zinc-600">
                            <img src="{{ $currentFaviconUrl }}" alt="Favicon" class="w-4 h-4 rounded-sm object-contain">
                            <span>{{ config('app.url') }}</span>
                        </div>
                        <div class="text-base font-semibold text-[#1a0dab] leading-snug">{{ $seo_title ?: $brand_name }}</div>
                        <div class="text-xs text-zinc-600 line-clamp-2">{{ $seo_description }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ABA FEATURE FLAGS / MÓDULOS PÚBLICOS -->
    @if ($activeTab === 'modulos')
        <div class="card-v p-6 space-y-4">
            <h3 class="font-bold text-sm text-[var(--text-main)]">Ativar / Desativar Funcionalidades na Frente do Site</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                @foreach ([
                    'show_contact_crm_form' => 'Formulário de Orçamento / Contato integrado diretamente ao CRM',
                    'show_whatsapp_float' => 'Botão flutuante de WhatsApp no canto inferior',
                    'show_materials_matrix' => 'Seção Matriz Técnica de Materiais & Durabilidade',
                    'show_portfolio' => 'Seção de Obras & Cases em Destaque',
                    'show_faq' => 'Seção de Perguntas Frequentes (FAQ)',
                    'show_order_tracking_box' => 'Consulta Pública de Rastreamento de Pedido por Token',
                    'show_public_catalog' => 'Exibir Catálogo Público de Produtos na Landing Page',
                ] as $flagKey => $flagLabel)
                    <label class="flex items-center justify-between gap-3 p-3.5 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] cursor-pointer">
                        <span class="font-semibold text-[var(--text-main)]">{{ $flagLabel }}</span>
                        <input type="checkbox" wire:model="feature_flags.{{ $flagKey }}" class="h-4 w-4 rounded text-primary">
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <!-- ABA CONTATO -->
    @if ($activeTab === 'contato')
        <div class="card-v p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">WhatsApp (somente DDD + número)</label>
                <input wire:model="whatsapp_number" type="text" placeholder="68999990000" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
            <div>
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Telefone Comercial</label>
                <input wire:model="phone" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
            <div>
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">E-mail Comercial</label>
                <input wire:model="email" type="email" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
            <div>
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">CNPJ</label>
                <input wire:model="cnpj" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
            <div class="md:col-span-2">
                <label class="text-xs font-bold uppercase text-[var(--text-muted)]">Endereço / Abrangência</label>
                <input wire:model="address" type="text" class="w-full mt-1 rounded-xl bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2.5 text-[var(--text-main)]">
            </div>
        </div>
    @endif
</div>
