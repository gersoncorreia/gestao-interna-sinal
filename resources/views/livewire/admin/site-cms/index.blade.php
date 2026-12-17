<div class="space-y-6">
    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Gestão do Site Público · 3 Páginas</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Site &amp; Landing Pages — CMS Completo</h1>
            <p class="text-xs text-[var(--text-muted)] mt-1">Gerencie carrosséis Hero, textos, imagens, blocos e SEO da Página Principal, Sinalização e Gráfica em tempo real.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('landing.home') }}" target="_blank" class="px-3 py-2 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] text-xs font-bold text-[var(--text-main)] hover:border-primary transition">Ver Principal (/) ↗</a>
            <a href="{{ route('landing.sinalizacao') }}" target="_blank" class="px-3 py-2 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] text-xs font-bold text-[var(--text-main)] hover:border-primary transition">Ver Sinalização ↗</a>
            <a href="{{ route('landing.grafica') }}" target="_blank" class="px-3 py-2 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] text-xs font-bold text-[var(--text-main)] hover:border-primary transition">Ver Gráfica ↗</a>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm font-medium">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- 4 ABAS DE GESTÃO (3 PÁGINAS + GLOBAL/SEO — ROLÁVEL NO MOBILE) --}}
    <div class="flex items-center gap-2 overflow-x-auto flex-nowrap sm:flex-wrap border-b border-[var(--border-main)] pb-3 no-scrollbar">
        @foreach ([
            'home' => '1. Página Principal (/)',
            'sinalizacao' => '2. Página Sinalização (/sinalizacao)',
            'grafica' => '3. Página Gráfica (/grafica)',
            'global' => '4. Global, Contatos & SEO',
        ] as $tabKey => $tabLabel)
            <button type="button" wire:click="switchTab('{{ $tabKey }}')"
                    class="whitespace-nowrap shrink-0 px-4 py-2.5 rounded-lg text-xs font-black transition cursor-pointer {{ $activeTab === $tabKey ? 'bg-primary text-[#0B0F19] shadow-sm' : 'bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-muted)] hover:text-[var(--text-main)]' }}">
                {{ $tabLabel }}
            </button>
        @endforeach
    </div>

    {{-- ===================================================================== --}}
    {{-- ABAS DAS 3 PÁGINAS (HOME | SINALIZAÇÃO | GRÁFICA)                     --}}
    {{-- ===================================================================== --}}
    @if (in_array($activeTab, ['home', 'sinalizacao', 'grafica'], true))
        {{-- 1. CARROSSEL HERO SLIDER DA PÁGINA ATIVA --}}
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[var(--border-main)] pb-3">
                <div>
                    <h2 class="font-black text-base text-[var(--text-main)]">
                        Carrossel Hero (Slides) — {{ \App\Models\LandingBlock::PAGE_KEYS[$activeTab] }}
                    </h2>
                    <p class="text-xs text-[var(--text-muted)]">Adicione 3 ou mais slides com imagem, título, subtítulo e botão de ação. As setas e o autoplay aparecem automaticamente.</p>
                </div>
                <span class="px-3 py-1 rounded-md bg-primary/15 text-primary text-xs font-black">{{ $heroSlides->count() }} slide(s)</span>
            </div>

            {{-- Lista de Slides Atuais --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($heroSlides as $slide)
                    <div class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] overflow-hidden flex flex-col {{ $slide->active ? '' : 'opacity-50' }}">
                        <div class="relative aspect-[16/9] bg-black/40">
                            <img src="{{ $slide->resolvedImageUrl() }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-black/75 text-[10px] font-mono font-bold text-primary">
                                Slide #{{ $loop->iteration }}
                            </span>
                            <span class="absolute top-2 right-2 px-2 py-0.5 rounded text-[10px] font-bold {{ $slide->active ? 'bg-emerald-500/80 text-white' : 'bg-zinc-700 text-zinc-200' }}">
                                {{ $slide->active ? 'Ativo' : 'Oculto' }}
                            </span>
                        </div>
                        <div class="p-3.5 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                @if ($slide->badge)
                                    <div class="text-[10px] font-mono uppercase text-primary truncate">{{ $slide->badge }}</div>
                                @endif
                                <div class="font-bold text-xs text-[var(--text-main)] mt-0.5 line-clamp-2">{{ $slide->title }}</div>
                                <div class="text-[11px] text-[var(--text-muted)] mt-1 line-clamp-2">{{ $slide->description }}</div>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-1.5 pt-2 border-t border-[var(--border-main)]">
                                <div class="flex items-center gap-1">
                                    <button type="button" wire:click="moveSlide({{ $slide->id }}, 'up')" class="px-2 py-1 rounded bg-[var(--bg-card)] border border-[var(--border-main)] text-[10px] text-[var(--text-main)] hover:border-primary cursor-pointer" title="Subir ordem">↑</button>
                                    <button type="button" wire:click="moveSlide({{ $slide->id }}, 'down')" class="px-2 py-1 rounded bg-[var(--bg-card)] border border-[var(--border-main)] text-[10px] text-[var(--text-main)] hover:border-primary cursor-pointer" title="Descer ordem">↓</button>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" wire:click="editSlide({{ $slide->id }})" class="px-2.5 py-1 rounded bg-primary/15 text-primary text-[11px] font-bold hover:bg-primary hover:text-[#0B0F19] transition cursor-pointer">Editar</button>
                                    <button type="button" wire:click="toggleBlock({{ $slide->id }})" class="px-2 py-1 rounded bg-[var(--bg-card)] border border-[var(--border-main)] text-[11px] text-[var(--text-muted)] hover:text-[var(--text-main)] cursor-pointer">{{ $slide->active ? 'Ocultar' : 'Ativar' }}</button>
                                    <button type="button" wire:click="deleteBlock({{ $slide->id }})" wire:confirm="Remover este slide do carrossel?" class="px-2 py-1 rounded bg-rose-500/15 text-rose-400 text-[11px] font-bold cursor-pointer">✕</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Formulário Criar / Editar Slide --}}
            <div class="p-4 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-black uppercase tracking-wider text-primary">
                        {{ $editingSlideId ? 'Editando Slide #' . $editingSlideId : '+ Adicionar Novo Slide ao Carrossel' }}
                    </h3>
                    @if ($editingSlideId)
                        <button type="button" wire:click="cancelSlideEdit" class="text-xs text-[var(--text-muted)] hover:text-[var(--text-main)] cursor-pointer">Cancelar edição</button>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input wire:model="slideBadge" type="text" placeholder="Badge superior (ex: DIVISÃO 01 · SINALIZAÇÃO)" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    <input wire:model="slideTitle" type="text" placeholder="Título principal do slide *" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                </div>
                <textarea wire:model="slideDescription" rows="2" placeholder="Subtítulo / descrição do slide *" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]"></textarea>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <input wire:model="slideCtaLabel" type="text" placeholder="Texto botão principal" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    <input wire:model="slideCtaUrl" type="text" placeholder="Link botão principal (ex: /sinalizacao ou #contato)" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    <input wire:model="slideCtaSecLabel" type="text" placeholder="Botão secundário (opcional)" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    <input wire:model="slideCtaSecUrl" type="text" placeholder="Link secundário (ex: /grafica)" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                    <div class="text-xs text-[var(--text-muted)]">
                        <label class="font-bold text-[var(--text-main)] mr-2">Imagem do Slide (JPG/PNG/WEBP até 3MB):</label>
                        <input wire:model="slideImageUpload" type="file" accept=".jpg,.jpeg,.png,.webp" class="text-xs">
                        @error('slideImageUpload') <div class="text-rose-400 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <button type="button" wire:click="saveSlide" class="px-5 py-2.5 rounded-lg bg-primary text-[#0B0F19] text-xs font-black hover:opacity-90 transition cursor-pointer">
                        {{ $editingSlideId ? 'Atualizar Slide' : '+ Adicionar Slide' }}
                    </button>
                </div>
            </div>
        </div>

        {{-- 2. CONFIGURAÇÕES ESPECÍFICAS DA PÁGINA PRINCIPAL (CARDS DAS 2 DIVISÕES) --}}
        @if ($activeTab === 'home')
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-[var(--border-main)] pb-3">
                    <div>
                        <h2 class="font-black text-base text-[var(--text-main)]">Textos e Imagens dos 2 Cards de Divisão na Home</h2>
                        <p class="text-xs text-[var(--text-muted)]">Personalize a vitrine 50/50 que direciona para Sinalização e Gráfica.</p>
                    </div>
                    <button type="button" wire:click="saveSettings" class="px-4 py-2 rounded-lg bg-primary text-[#0B0F19] text-xs font-black cursor-pointer">Salvar Textos da Home</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Título da Seção de Divisões</label>
                        <input wire:model="home_content.headline" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Subtítulo da Seção</label>
                        <input wire:model="home_content.subtitle" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-2.5">
                        <div class="text-xs font-black uppercase text-primary">Card 01 — Sinalização</div>
                        <input wire:model="home_content.signage_card_title" type="text" placeholder="Título do Card Sinalização" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        <textarea wire:model="home_content.signage_card_desc" rows="3" placeholder="Descrição resumida" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]"></textarea>
                        <input wire:model="home_content.signage_card_cta" type="text" placeholder="Texto do botão" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        <div class="text-[11px] text-[var(--text-muted)] pt-1">
                            <span class="font-bold text-[var(--text-main)]">Trocar imagem do card:</span>
                            <input wire:model="signageCardImageUpload" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-1 block text-xs">
                        </div>
                    </div>

                    <div class="p-4 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-2.5">
                        <div class="text-xs font-black uppercase text-primary">Card 02 — Gráfica</div>
                        <input wire:model="home_content.grafica_card_title" type="text" placeholder="Título do Card Gráfica" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        <textarea wire:model="home_content.grafica_card_desc" rows="3" placeholder="Descrição resumida" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]"></textarea>
                        <input wire:model="home_content.grafica_card_cta" type="text" placeholder="Texto do botão" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        <div class="text-[11px] text-[var(--text-muted)] pt-1">
                            <span class="font-bold text-[var(--text-main)]">Trocar imagem do card:</span>
                            <input wire:model="graficaCardImageUpload" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-1 block text-xs">
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- 2B. GALERIA DE FOTOS & SERVIÇOS ENTREGUES (EXCLUSIVO SINALIZAÇÃO E GRÁFICA) --}}
        @if (in_array($activeTab, ['sinalizacao', 'grafica'], true))
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[var(--border-main)] pb-3">
                    <div>
                        <h2 class="font-black text-base text-[var(--text-main)]">
                            Galeria de Fotos &amp; Serviços Entregues — {{ \App\Models\LandingBlock::PAGE_KEYS[$activeTab] }}
                        </h2>
                        <p class="text-xs text-[var(--text-muted)]">Suba fotos reais das obras ou materiais produzidos. As categorias criam automaticamente os filtros da galeria com Lightbox em tela cheia.</p>
                    </div>
                    <span class="px-3 py-1 rounded-md bg-primary/15 text-primary text-xs font-black">{{ $galleryItems->count() }} foto(s)</span>
                </div>

                {{-- Miniaturas da Galeria --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($galleryItems as $gItem)
                        <div class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] overflow-hidden flex flex-col {{ $gItem->active ? '' : 'opacity-50' }}">
                            <div class="relative aspect-[4/3] bg-black/40">
                                <img src="{{ $gItem->resolvedImageUrl() }}" alt="{{ $gItem->title }}" class="w-full h-full object-cover">
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-black/75 text-[10px] font-mono font-bold text-primary">
                                    {{ $gItem->badge ?: 'Galeria' }}
                                </span>
                                <span class="absolute top-2 right-2 px-2 py-0.5 rounded text-[10px] font-bold {{ $gItem->active ? 'bg-emerald-500/80 text-white' : 'bg-zinc-700 text-zinc-200' }}">
                                    {{ $gItem->active ? 'Ativo' : 'Oculto' }}
                                </span>
                            </div>
                            <div class="p-3 flex-1 flex flex-col justify-between space-y-2.5">
                                <div>
                                    <div class="font-bold text-xs text-[var(--text-main)] line-clamp-2">{{ $gItem->title }}</div>
                                    <div class="text-[11px] text-[var(--text-muted)] mt-1 line-clamp-2">{{ $gItem->description }}</div>
                                </div>
                                <div class="flex items-center justify-between gap-1 pt-2 border-t border-[var(--border-main)]">
                                    <div class="flex items-center gap-1">
                                        <button type="button" wire:click="moveSlide({{ $gItem->id }}, 'up')" class="px-1.5 py-1 rounded bg-[var(--bg-card)] border border-[var(--border-main)] text-[10px] text-[var(--text-main)] cursor-pointer">↑</button>
                                        <button type="button" wire:click="moveSlide({{ $gItem->id }}, 'down')" class="px-1.5 py-1 rounded bg-[var(--bg-card)] border border-[var(--border-main)] text-[10px] text-[var(--text-main)] cursor-pointer">↓</button>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <button type="button" wire:click="editGalleryItem({{ $gItem->id }})" class="px-2 py-1 rounded bg-primary/15 text-primary text-[10px] font-bold cursor-pointer">Editar</button>
                                        <button type="button" wire:click="toggleBlock({{ $gItem->id }})" class="px-2 py-1 rounded bg-[var(--bg-card)] border border-[var(--border-main)] text-[10px] text-[var(--text-muted)] cursor-pointer">{{ $gItem->active ? 'Ocultar' : 'Ativar' }}</button>
                                        <button type="button" wire:click="deleteBlock({{ $gItem->id }})" wire:confirm="Remover esta foto da galeria?" class="px-2 py-1 rounded bg-rose-500/15 text-rose-400 text-[10px] font-bold cursor-pointer">✕</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Formulário Criar / Editar Item da Galeria --}}
                <div class="p-4 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-black uppercase tracking-wider text-primary">
                            {{ $editingGalleryId ? 'Editando Foto #' . $editingGalleryId : '+ Adicionar Foto na Galeria' }}
                        </h3>
                        @if ($editingGalleryId)
                            <button type="button" wire:click="cancelGalleryEdit" class="text-xs text-[var(--text-muted)] hover:text-[var(--text-main)] cursor-pointer">Cancelar edição</button>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <input wire:model="galleryCategory" type="text" placeholder="Categoria / Filtro * (ex: {{ $activeTab === 'grafica' ? 'Fachadas ACM, Frotas, Impressão UV' : 'Vertical, Horizontal, Implantação' }})" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        <input wire:model="galleryTitle" type="text" placeholder="Título do projeto / serviço *" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        <input wire:model="galleryLocation" type="text" placeholder="Local / Escopo (ex: BR-364 · AC)" class="rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>

                    <textarea wire:model="galleryDescription" rows="2" placeholder="Descrição técnica que aparece no card e no Lightbox *" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]"></textarea>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                        <div class="text-xs text-[var(--text-muted)]">
                            <label class="font-bold text-[var(--text-main)] mr-2">Foto (JPG/PNG/WEBP até 4MB):</label>
                            <input wire:model="galleryImageUpload" type="file" accept=".jpg,.jpeg,.png,.webp" class="text-xs">
                            @error('galleryImageUpload') <div class="text-rose-400 mt-1">{{ $message }}</div> @enderror
                        </div>
                        <button type="button" wire:click="saveGalleryItem" class="px-5 py-2.5 rounded-lg bg-primary text-[#0B0F19] text-xs font-black hover:opacity-90 transition cursor-pointer">
                            {{ $editingGalleryId ? 'Atualizar Foto' : '+ Adicionar à Galeria' }}
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- 3. BLOCOS DE CONTEÚDO DA PÁGINA ATIVA (SERVIÇOS, MATERIAIS, ETAPAS, PORTFÓLIO, FAQ) --}}
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-5">
            <div class="border-b border-[var(--border-main)] pb-3">
                <h2 class="font-black text-base text-[var(--text-main)]">
                    Seções e Blocos de Conteúdo — {{ \App\Models\LandingBlock::PAGE_KEYS[$activeTab] }}
                </h2>
                <p class="text-xs text-[var(--text-muted)]">Adicione ou gerencie serviços, materiais, etapas de processo, cases e perguntas frequentes exclusivos desta página.</p>
            </div>

            {{-- Form Novo Bloco --}}
            <div class="p-4 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-3">
                    <label class="block text-[10px] font-bold uppercase text-[var(--text-muted)] mb-1">Seção</label>
                    <select wire:model="newSectionType" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        @foreach ($sectionTypes as $sKey => $sLabel)
                            <option value="{{ $sKey }}">{{ $sLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold uppercase text-[var(--text-muted)] mb-1">Badge</label>
                    <input wire:model="newBadge" type="text" placeholder="Ex: Horizontal" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-[10px] font-bold uppercase text-[var(--text-muted)] mb-1">Título *</label>
                    <input wire:model="newTitle" type="text" placeholder="Título do bloco" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                </div>
                <div class="md:col-span-4 flex gap-2">
                    <div class="flex-1">
                        <label class="block text-[10px] font-bold uppercase text-[var(--text-muted)] mb-1">Descrição *</label>
                        <input wire:model="newDescription" type="text" placeholder="Texto explicativo" class="w-full rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                    <button type="button" wire:click="addBlock" class="self-end px-4 py-2 rounded-lg bg-primary text-[#0B0F19] text-xs font-black cursor-pointer">+ Add</button>
                </div>
            </div>

            {{-- Lista de Blocos por Seção --}}
            <div class="space-y-4">
                @forelse ($blocksBySection as $secType => $items)
                    <div class="space-y-2">
                        <div class="text-xs font-black uppercase tracking-wider text-primary">
                            {{ $sectionTypes[$secType] ?? $secType }} ({{ $items->count() }})
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($items as $blk)
                                <div class="p-3.5 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] flex items-start justify-between gap-3 {{ $blk->active ? '' : 'opacity-50' }}">
                                    <div class="min-w-0">
                                        @if ($blk->badge)
                                            <span class="text-[10px] font-mono uppercase text-primary">{{ $blk->badge }}</span>
                                        @endif
                                        <div class="font-bold text-xs text-[var(--text-main)]">{{ $blk->title }}</div>
                                        <p class="text-[11px] text-[var(--text-muted)] mt-1">{{ $blk->description }}</p>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button" wire:click="toggleBlock({{ $blk->id }})" class="px-2 py-1 rounded bg-[var(--bg-card)] border border-[var(--border-main)] text-[10px] text-[var(--text-main)] cursor-pointer">{{ $blk->active ? 'Ativo' : 'Oculto' }}</button>
                                        <button type="button" wire:click="deleteBlock({{ $blk->id }})" wire:confirm="Remover este bloco?" class="px-2 py-1 rounded bg-rose-500/15 text-rose-400 text-[10px] font-bold cursor-pointer">✕</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-[var(--text-muted)] text-center py-4">Nenhum bloco cadastrado nesta página ainda.</p>
                @endforelse
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- ABA 4: GLOBAL, CONTATOS & SEO                                         --}}
    {{-- ===================================================================== --}}
    @if ($activeTab === 'global')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4">
                <h2 class="font-black text-base text-[var(--text-main)] border-b border-[var(--border-main)] pb-2">Identidade &amp; Contatos Globais</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Nome da Marca</label>
                        <input wire:model="brand_name" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Tagline Institucional</label>
                        <input wire:model="brand_tagline" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">WhatsApp Comercial (somente números)</label>
                        <input wire:model="whatsapp_number" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Telefone</label>
                        <input wire:model="phone" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">E-mail Comercial</label>
                        <input wire:model="email" type="email" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">CNPJ</label>
                        <input wire:model="cnpj" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Endereço / Abrangência</label>
                    <input wire:model="address" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                </div>

                <div class="pt-2 space-y-2 border-t border-[var(--border-main)]">
                    <div class="text-xs font-black uppercase text-primary">Recursos Ativos no Site</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        @foreach ([
                            'show_contact_crm_form' => 'Formulário de Orçamento -> CRM',
                            'show_whatsapp_float' => 'Botão Flutuante WhatsApp',
                            'show_materials_matrix' => 'Matriz de Materiais / Tecnologia',
                            'show_portfolio' => 'Obras & Cases em Destaque',
                            'show_faq' => 'Perguntas Frequentes (FAQ)',
                            'show_order_tracking_box' => 'Caixa de Rastreio de Pedido',
                        ] as $flagKey => $flagLabel)
                            <label class="flex items-center gap-2 p-2 rounded bg-[var(--bg-main)] border border-[var(--border-main)] cursor-pointer">
                                <input type="checkbox" wire:model="feature_flags.{{ $flagKey }}" class="accent-amber-500">
                                <span class="text-[var(--text-main)]">{{ $flagLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4">
                <h2 class="font-black text-base text-[var(--text-main)] border-b border-[var(--border-main)] pb-2">SEO, Redes Sociais (WhatsApp) &amp; Favicon</h2>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Título SEO (Google / WhatsApp)</label>
                    <input wire:model="seo_title" type="text" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Descrição SEO (Meta Description)</label>
                    <textarea wire:model="seo_description" rows="2" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Indexação (Robots)</label>
                        <select wire:model="seo_robots" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                            <option value="index, follow">index, follow (Recomendado)</option>
                            <option value="noindex, nofollow">noindex, nofollow</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Google Analytics ID (GA4)</label>
                        <input wire:model="google_analytics_id" type="text" placeholder="G-XXXXXXXXXX" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        @error('google_analytics_id') <span class="text-[11px] text-rose-400">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[var(--text-muted)] mb-1">Meta Pixel ID (Somente dígitos)</label>
                    <input wire:model="meta_pixel_id" type="text" placeholder="123456789012345" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    @error('meta_pixel_id') <span class="text-[11px] text-rose-400">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[var(--border-main)]">
                    <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-2">
                        <div class="text-[11px] font-bold text-[var(--text-main)]">Capa de Compartilhamento (OG 1200×630)</div>
                        <img src="{{ $currentOgImageUrl }}" alt="OG Cover" class="w-full aspect-[1200/630] object-cover rounded border border-[var(--border-main)]">
                        <input wire:model="ogImageUpload" type="file" accept=".jpg,.jpeg,.png" class="text-[11px] w-full">
                    </div>
                    <div class="p-3 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-2">
                        <div class="text-[11px] font-bold text-[var(--text-main)]">Favicon (Aba do Navegador)</div>
                        <img src="{{ $currentFaviconUrl }}" alt="Favicon" class="w-12 h-12 object-contain rounded border border-[var(--border-main)] p-1 bg-black/30">
                        <input wire:model="faviconUpload" type="file" accept=".png,.ico,.jpg,.jpeg" class="text-[11px] w-full">
                        <button type="button" wire:click="resetDefaultSeoAssets" class="text-[11px] text-primary hover:underline cursor-pointer">Restaurar padrão oficial</button>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="button" wire:click="saveSettings" class="px-6 py-2.5 rounded-lg bg-primary text-[#0B0F19] text-xs font-black hover:opacity-90 transition cursor-pointer">
                        Salvar Configurações Globais &amp; SEO
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
