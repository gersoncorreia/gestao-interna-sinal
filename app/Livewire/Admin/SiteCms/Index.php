<?php

namespace App\Livewire\Admin\SiteCms;

use App\Models\LandingBlock;
use App\Models\LandingSetting;
use App\Services\AuditService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public string $activeTab = 'home'; // home | sinalizacao | grafica | global

    // Global & Contatos
    public string $brand_name = '';
    public string $brand_tagline = '';
    public string $whatsapp_number = '';
    public string $phone = '';
    public string $email = '';
    public string $address = '';
    public string $cnpj = '';
    public bool $published = true;
    public array $feature_flags = [];

    // SEO & Tracking
    public string $seo_title = '';
    public string $seo_description = '';
    public string $seo_keywords = '';
    public string $seo_robots = 'index, follow';
    public string $google_analytics_id = '';
    public string $meta_pixel_id = '';
    public $ogImageUpload = null;
    public $faviconUpload = null;
    public string $currentOgImageUrl = '';
    public string $currentFaviconUrl = '';

    // Conteúdo da Página Principal (Home)
    public array $home_content = [];
    public $signageCardImageUpload = null;
    public $graficaCardImageUpload = null;

    // Conteúdo da Página Sinalização (campos legados compatíveis)
    public string $hero_badge = '';
    public string $hero_title = '';
    public string $hero_subtitle = '';
    public string $hero_cta_primary = '';
    public string $hero_cta_secondary = '';

    // Conteúdo da Página Gráfica
    public array $grafica_content = [];

    // Formulário de Criação/Edição de Slide do Hero Carousel (por aba ativa)
    #[Locked]
    public ?int $editingSlideId = null;
    public string $slideBadge = '';
    public string $slideTitle = '';
    public string $slideDescription = '';
    public string $slideCtaLabel = 'Solicitar Orçamento';
    public string $slideCtaUrl = '#contato';
    public string $slideCtaSecLabel = '';
    public string $slideCtaSecUrl = '';
    public $slideImageUpload = null;

    // Formulário de Criação/Edição de Foto da Galeria (sinalizacao | grafica)
    #[Locked]
    public ?int $editingGalleryId = null;
    public string $galleryCategory = '';
    public string $galleryTitle = '';
    public string $galleryLocation = '';
    public string $galleryDescription = '';
    public $galleryImageUpload = null;

    // Formulário de Novo Bloco de Conteúdo (por aba ativa)
    public string $newSectionType = 'service';
    public string $newBadge = '';
    public string $newTitle = '';
    public string $newDescription = '';
    public $newBlockImageUpload = null;

    public function mount(): void
    {
        if (! Auth::user()->hasPermission('team_permissions.manage')) {
            abort(403, 'Apenas o Proprietário / Diretoria pode editar o Site e a Landing Page.');
        }

        $setting = LandingSetting::firstOrCreate(
            ['company_id' => Auth::user()->company_id],
            [
                'brand_name' => 'SINAL',
                'brand_tagline' => 'Sinalização Horizontal & Vertical + Gráfica Industrial',
                'hero_title' => 'Placas de Sinalização Horizontal e Vertical do Projeto à Implantação',
                'home_content' => LandingSetting::DEFAULT_HOME_CONTENT,
                'grafica_content' => LandingSetting::DEFAULT_GRAFICA_CONTENT,
                'feature_flags' => LandingSetting::DEFAULT_FEATURE_FLAGS,
                'published' => true,
            ]
        );

        $this->fillFromSetting($setting);
    }

    private function fillFromSetting(LandingSetting $setting): void
    {
        $this->brand_name = (string) $setting->brand_name;
        $this->brand_tagline = (string) $setting->brand_tagline;
        $this->hero_badge = (string) $setting->hero_badge;
        $this->hero_title = (string) $setting->hero_title;
        $this->hero_subtitle = (string) $setting->hero_subtitle;
        $this->hero_cta_primary = (string) $setting->hero_cta_primary;
        $this->hero_cta_secondary = (string) $setting->hero_cta_secondary;
        $this->whatsapp_number = (string) $setting->whatsapp_number;
        $this->phone = (string) $setting->phone;
        $this->email = (string) $setting->email;
        $this->address = (string) $setting->address;
        $this->cnpj = (string) $setting->cnpj;
        $this->published = (bool) $setting->published;
        $this->feature_flags = array_merge(LandingSetting::DEFAULT_FEATURE_FLAGS, $setting->feature_flags ?? []);
        $this->home_content = array_merge(LandingSetting::DEFAULT_HOME_CONTENT, $setting->home_content ?? []);
        $this->grafica_content = array_merge(LandingSetting::DEFAULT_GRAFICA_CONTENT, $setting->grafica_content ?? []);

        $this->seo_title = (string) ($setting->seo_title ?: $setting->resolvedSeoTitle());
        $this->seo_description = (string) ($setting->seo_description ?: $setting->resolvedSeoDescription());
        $this->seo_keywords = (string) ($setting->seo_keywords ?: 'sinalização horizontal, sinalização vertical, placas rodoviárias, gráfica industrial, fachadas ACM, comunicação visual');
        $this->seo_robots = (string) ($setting->seo_robots ?: 'index, follow');
        $this->google_analytics_id = (string) $setting->google_analytics_id;
        $this->meta_pixel_id = (string) $setting->meta_pixel_id;
        $this->currentOgImageUrl = $setting->resolvedOgImageUrl();
        $this->currentFaviconUrl = $setting->resolvedFaviconUrl();
    }

    public function switchTab(string $tab): void
    {
        if (in_array($tab, ['home', 'sinalizacao', 'grafica', 'global'], true)) {
            $this->activeTab = $tab;
            $this->cancelSlideEdit();
            $this->cancelGalleryEdit();
        }
    }

    public function saveSettings(AuditService $audit): void
    {
        $this->validate([
            'brand_name' => 'required|string|max:80',
            'hero_title' => 'nullable|string|max:200',
            'seo_title' => 'nullable|string|max:160',
            'seo_description' => 'nullable|string|max:320',
            'seo_robots' => ['required', Rule::in(['index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'])],
            'google_analytics_id' => ['nullable', 'regex:/^(G|GT|AW)-[A-Z0-9]{4,15}$/'],
            'meta_pixel_id' => ['nullable', 'regex:/^\d{8,20}$/'],
            'ogImageUpload' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'faviconUpload' => 'nullable|image|mimes:png,ico,jpg,jpeg|max:512',
            'signageCardImageUpload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'graficaCardImageUpload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $setting = LandingSetting::where('company_id', Auth::user()->company_id)->firstOrFail();
        $old = $setting->only(['brand_name', 'hero_title', 'seo_title', 'published']);

        $updates = [
            'brand_name' => $this->brand_name,
            'brand_tagline' => $this->brand_tagline,
            'seo_title' => trim($this->seo_title) ?: null,
            'seo_description' => trim($this->seo_description) ?: null,
            'seo_keywords' => trim($this->seo_keywords) ?: null,
            'seo_robots' => $this->seo_robots ?: 'index, follow',
            'google_analytics_id' => trim($this->google_analytics_id) ?: null,
            'meta_pixel_id' => trim($this->meta_pixel_id) ?: null,
            'hero_badge' => $this->hero_badge,
            'hero_title' => $this->hero_title ?: $setting->hero_title,
            'hero_subtitle' => $this->hero_subtitle,
            'hero_cta_primary' => $this->hero_cta_primary,
            'hero_cta_secondary' => $this->hero_cta_secondary,
            'home_content' => $this->home_content,
            'grafica_content' => $this->grafica_content,
            'whatsapp_number' => $this->whatsapp_number,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'cnpj' => $this->cnpj,
            'published' => $this->published,
            'feature_flags' => $this->feature_flags,
        ];

        if ($this->ogImageUpload) {
            $updates['og_image_path'] = $this->ogImageUpload->store('seo', 'public');
        }
        if ($this->faviconUpload) {
            $updates['favicon_path'] = $this->faviconUpload->store('seo', 'public');
        }
        if ($this->signageCardImageUpload) {
            $updates['signage_hero_image'] = $this->signageCardImageUpload->store('landing', 'public');
        }
        if ($this->graficaCardImageUpload) {
            $updates['grafica_hero_image'] = $this->graficaCardImageUpload->store('landing', 'public');
        }

        $setting->update($updates);
        $this->reset(['ogImageUpload', 'faviconUpload', 'signageCardImageUpload', 'graficaCardImageUpload']);
        $this->fillFromSetting($setting->fresh());

        $audit->log('landing.settings_updated', 'site_cms', 'update', $setting, $old, $setting->only(['brand_name', 'hero_title', 'seo_title', 'published']));
        session()->flash('success', 'Configurações salvas e publicadas ao vivo nas 3 páginas!');
    }

    public function resetDefaultSeoAssets(AuditService $audit): void
    {
        $setting = LandingSetting::where('company_id', Auth::user()->company_id)->firstOrFail();
        $setting->update(['og_image_path' => null, 'favicon_path' => null]);
        $this->fillFromSetting($setting->fresh());
        $audit->log('landing.seo_assets_reset', 'site_cms', 'reset_seo', $setting);
        session()->flash('success', 'Capa OG e Favicon restaurados para o padrão oficial da SINAL.');
    }

    // =========================================================================
    // CRUD DE SLIDES DO HERO CAROUSEL (POR PÁGINA: home | sinalizacao | grafica)
    // =========================================================================

    public function editSlide(int $slideId): void
    {
        $slide = LandingBlock::where('company_id', Auth::user()->company_id)
            ->where('section_type', 'hero_slide')
            ->findOrFail($slideId);

        $meta = is_array($slide->meta) ? $slide->meta : [];
        $this->editingSlideId = $slide->id;
        $this->slideBadge = (string) $slide->badge;
        $this->slideTitle = (string) $slide->title;
        $this->slideDescription = (string) $slide->description;
        $this->slideCtaLabel = (string) ($meta['cta_label'] ?? 'Solicitar Orçamento');
        $this->slideCtaUrl = (string) ($meta['cta_url'] ?? '#contato');
        $this->slideCtaSecLabel = (string) ($meta['cta_secondary_label'] ?? '');
        $this->slideCtaSecUrl = (string) ($meta['cta_secondary_url'] ?? '');
        $this->slideImageUpload = null;
    }

    public function cancelSlideEdit(): void
    {
        $this->reset([
            'editingSlideId', 'slideBadge', 'slideTitle', 'slideDescription',
            'slideCtaSecLabel', 'slideCtaSecUrl', 'slideImageUpload',
        ]);
        $this->slideCtaLabel = 'Solicitar Orçamento';
        $this->slideCtaUrl = '#contato';
    }

    public function saveSlide(AuditService $audit): void
    {
        if (! in_array($this->activeTab, ['home', 'sinalizacao', 'grafica'], true)) {
            return;
        }

        $this->validate([
            'slideTitle' => 'required|string|min:3|max:160',
            'slideDescription' => 'required|string|min:5|max:600',
            'slideBadge' => 'nullable|string|max:100',
            'slideCtaLabel' => 'nullable|string|max:60',
            'slideCtaUrl' => 'nullable|string|max:160',
            'slideCtaSecLabel' => 'nullable|string|max:60',
            'slideCtaSecUrl' => 'nullable|string|max:160',
            'slideImageUpload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $meta = array_filter([
            'cta_label' => trim($this->slideCtaLabel) ?: 'Solicitar Orçamento',
            'cta_url' => trim($this->slideCtaUrl) ?: '#contato',
            'cta_secondary_label' => trim($this->slideCtaSecLabel) ?: null,
            'cta_secondary_url' => trim($this->slideCtaSecUrl) ?: null,
        ]);

        if ($this->editingSlideId) {
            $slide = LandingBlock::where('company_id', Auth::user()->company_id)
                ->where('section_type', 'hero_slide')
                ->findOrFail($this->editingSlideId);

            $data = [
                'badge' => trim($this->slideBadge) ?: null,
                'title' => trim($this->slideTitle),
                'description' => trim($this->slideDescription),
                'meta' => $meta,
            ];
            if ($this->slideImageUpload) {
                $data['image_path'] = $this->slideImageUpload->store('landing/slides', 'public');
            }
            $slide->update($data);
            $audit->log('landing.slide_updated', 'site_cms', 'update_slide', $slide);
            session()->flash('success', 'Slide do carrossel atualizado com sucesso!');
        } else {
            $maxOrder = (int) LandingBlock::where('company_id', Auth::user()->company_id)
                ->where('page_key', $this->activeTab)
                ->where('section_type', 'hero_slide')
                ->max('sort_order');

            $imagePath = $this->slideImageUpload
                ? $this->slideImageUpload->store('landing/slides', 'public')
                : match ($this->activeTab) {
                    'grafica' => 'images/landing/grafica-hero.jpg',
                    'sinalizacao' => 'images/landing/horizontal-signage.jpg',
                    default => 'images/landing/hero-signage.jpg',
                };

            $slide = LandingBlock::create([
                'company_id' => Auth::user()->company_id,
                'page_key' => $this->activeTab,
                'section_type' => 'hero_slide',
                'badge' => trim($this->slideBadge) ?: null,
                'title' => trim($this->slideTitle),
                'description' => trim($this->slideDescription),
                'image_path' => $imagePath,
                'meta' => $meta,
                'sort_order' => $maxOrder + 1,
                'active' => true,
            ]);
            $audit->log('landing.slide_created', 'site_cms', 'create_slide', $slide);
            session()->flash('success', 'Novo slide adicionado ao carrossel Hero!');
        }

        $this->cancelSlideEdit();
    }

    public function moveSlide(int $slideId, string $direction): void
    {
        $slide = LandingBlock::where('company_id', Auth::user()->company_id)
            ->whereIn('section_type', ['hero_slide', 'gallery'])
            ->findOrFail($slideId);

        $delta = $direction === 'up' ? -1 : 1;
        $slide->update(['sort_order' => max(1, (int) $slide->sort_order + $delta)]);
    }

    // =========================================================================
    // CRUD DA GALERIA DE FOTOS & SERVIÇOS (sinalizacao | grafica)
    // =========================================================================

    public function editGalleryItem(int $itemId): void
    {
        $item = LandingBlock::where('company_id', Auth::user()->company_id)
            ->where('section_type', 'gallery')
            ->findOrFail($itemId);

        $meta = is_array($item->meta) ? $item->meta : [];
        $this->editingGalleryId = $item->id;
        $this->galleryCategory = (string) $item->badge;
        $this->galleryTitle = (string) $item->title;
        $this->galleryLocation = (string) ($meta['location'] ?? '');
        $this->galleryDescription = (string) $item->description;
        $this->galleryImageUpload = null;
    }

    public function cancelGalleryEdit(): void
    {
        $this->reset([
            'editingGalleryId', 'galleryCategory', 'galleryTitle',
            'galleryLocation', 'galleryDescription', 'galleryImageUpload',
        ]);
    }

    public function saveGalleryItem(AuditService $audit): void
    {
        if (! in_array($this->activeTab, ['sinalizacao', 'grafica'], true)) {
            return;
        }

        $this->validate([
            'galleryCategory' => 'required|string|min:2|max:40',
            'galleryTitle' => 'required|string|min:3|max:160',
            'galleryLocation' => 'nullable|string|max:80',
            'galleryDescription' => 'required|string|min:5|max:600',
            'galleryImageUpload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $meta = array_filter(['location' => trim($this->galleryLocation) ?: null]);

        if ($this->editingGalleryId) {
            $item = LandingBlock::where('company_id', Auth::user()->company_id)
                ->where('section_type', 'gallery')
                ->findOrFail($this->editingGalleryId);

            $data = [
                'badge' => trim($this->galleryCategory),
                'title' => trim($this->galleryTitle),
                'description' => trim($this->galleryDescription),
                'meta' => $meta,
            ];
            if ($this->galleryImageUpload) {
                $data['image_path'] = $this->galleryImageUpload->store('landing/gallery', 'public');
            }
            $item->update($data);
            $audit->log('landing.gallery_updated', 'site_cms', 'update_gallery', $item);
            session()->flash('success', 'Item da galeria atualizado com sucesso!');
        } else {
            $maxOrder = (int) LandingBlock::where('company_id', Auth::user()->company_id)
                ->where('page_key', $this->activeTab)
                ->where('section_type', 'gallery')
                ->max('sort_order');

            $imagePath = $this->galleryImageUpload
                ? $this->galleryImageUpload->store('landing/gallery', 'public')
                : ($this->activeTab === 'grafica' ? 'images/landing/grafica-hero.jpg' : 'images/landing/hero-signage.jpg');

            $item = LandingBlock::create([
                'company_id' => Auth::user()->company_id,
                'page_key' => $this->activeTab,
                'section_type' => 'gallery',
                'badge' => trim($this->galleryCategory),
                'title' => trim($this->galleryTitle),
                'description' => trim($this->galleryDescription),
                'image_path' => $imagePath,
                'meta' => $meta,
                'sort_order' => $maxOrder + 1,
                'active' => true,
            ]);
            $audit->log('landing.gallery_created', 'site_cms', 'create_gallery', $item);
            session()->flash('success', 'Nova foto adicionada à galeria!');
        }

        $this->cancelGalleryEdit();
    }

    // =========================================================================
    // CRUD DE BLOCOS DE CONTEÚDO (SERVIÇOS, MATERIAIS, ETAPAS, PORTFÓLIO, FAQ)
    // =========================================================================

    public function addBlock(AuditService $audit): void
    {
        $pageKey = in_array($this->activeTab, ['home', 'sinalizacao', 'grafica'], true)
            ? $this->activeTab
            : 'sinalizacao';

        $this->validate([
            'newSectionType' => 'required|in:service,material,step,portfolio,faq',
            'newTitle' => 'required|string|min:2|max:160',
            'newDescription' => 'required|string|min:4|max:600',
            'newBlockImageUpload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $maxOrder = (int) LandingBlock::where('company_id', Auth::user()->company_id)
            ->where('page_key', $pageKey)
            ->where('section_type', $this->newSectionType)
            ->max('sort_order');

        $block = LandingBlock::create([
            'company_id' => Auth::user()->company_id,
            'page_key' => $pageKey,
            'section_type' => $this->newSectionType,
            'badge' => $this->newBadge ?: null,
            'title' => $this->newTitle,
            'description' => $this->newDescription,
            'image_path' => $this->newBlockImageUpload ? $this->newBlockImageUpload->store('landing/blocks', 'public') : null,
            'sort_order' => $maxOrder + 1,
            'active' => true,
        ]);

        $audit->log('landing.block_created', 'site_cms', 'create_block', $block);
        $this->reset(['newBadge', 'newTitle', 'newDescription', 'newBlockImageUpload']);
        session()->flash('success', 'Novo bloco adicionado à página!');
    }

    public function toggleBlock(int $blockId, AuditService $audit): void
    {
        $block = LandingBlock::where('company_id', Auth::user()->company_id)->findOrFail($blockId);
        $block->update(['active' => ! $block->active]);
        $audit->log('landing.block_toggled', 'site_cms', 'toggle_block', $block);
    }

    public function deleteBlock(int $blockId, AuditService $audit): void
    {
        $block = LandingBlock::where('company_id', Auth::user()->company_id)->findOrFail($blockId);
        $block->delete();
        $audit->log('landing.block_deleted', 'site_cms', 'delete_block', null, ['id' => $blockId]);
        session()->flash('success', 'Item removido.');
    }

    public function render()
    {
        $companyId = Auth::user()->company_id;
        $pageKey = in_array($this->activeTab, ['home', 'sinalizacao', 'grafica'], true) ? $this->activeTab : 'home';

        $heroSlides = LandingBlock::where('company_id', $companyId)
            ->where('page_key', $pageKey)
            ->where('section_type', 'hero_slide')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $galleryItems = LandingBlock::where('company_id', $companyId)
            ->where('page_key', $pageKey)
            ->where('section_type', 'gallery')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $blocks = LandingBlock::where('company_id', $companyId)
            ->where('page_key', $pageKey)
            ->whereNotIn('section_type', ['hero_slide', 'gallery'])
            ->orderBy('section_type')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_type');

        $setting = LandingSetting::where('company_id', $companyId)->first();

        return view('livewire.admin.site-cms.index', [
            'setting' => $setting,
            'heroSlides' => $heroSlides,
            'galleryItems' => $galleryItems,
            'blocksBySection' => $blocks,
            'sectionTypes' => collect(LandingBlock::SECTION_TYPES)->except(['hero_slide', 'gallery'])->all(),
        ]);
    }
}
