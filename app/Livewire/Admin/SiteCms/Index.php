<?php

namespace App\Livewire\Admin\SiteCms;

use App\Models\LandingBlock;
use App\Models\LandingSetting;
use App\Services\AuditService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public string $activeTab = 'hero'; // hero, blocos, seo, modulos, contato

    // Campos de Configuração Principal
    public string $brand_name = 'SINAL';
    public string $brand_tagline = '';
    public string $hero_badge = '';
    public string $hero_title = '';
    public string $hero_subtitle = '';
    public string $hero_cta_primary = '';
    public string $hero_cta_secondary = '';
    public string $whatsapp_number = '';
    public string $phone = '';
    public string $email = '';
    public string $address = '';
    public string $cnpj = '';
    public bool $published = true;
    public array $feature_flags = [];

    // SEO, Open Graph & Métricas
    public string $seo_title = '';
    public string $seo_description = '';
    public string $seo_keywords = '';
    public string $seo_robots = 'index, follow';
    public string $google_analytics_id = '';
    public string $meta_pixel_id = '';
    public ?string $currentOgImageUrl = null;
    public ?string $currentFaviconUrl = null;
    public $ogImageUpload = null;
    public $faviconUpload = null;

    // Novo Bloco Modular
    public string $newSectionType = 'service';
    public string $newBadge = '';
    public string $newTitle = '';
    public string $newDescription = '';

    public function mount(): void
    {
        $user = Auth::user();
        if (!$user || !$user->isOwner()) {
            abort(403, 'Gerenciamento da Landing Page é exclusivo do Proprietário.');
        }

        $setting = LandingSetting::firstOrCreate(
            ['company_id' => $user->company_id],
            ['feature_flags' => LandingSetting::DEFAULT_FEATURE_FLAGS]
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

        $this->seo_title = (string) ($setting->seo_title ?: $setting->resolvedSeoTitle());
        $this->seo_description = (string) ($setting->seo_description ?: $setting->resolvedSeoDescription());
        $this->seo_keywords = (string) ($setting->seo_keywords ?: 'sinalização vertical, placas rodoviárias, placas ACM, película refletiva ABNT, comunicação visual, implantação de placas');
        $this->seo_robots = (string) ($setting->seo_robots ?: 'index, follow');
        $this->google_analytics_id = (string) $setting->google_analytics_id;
        $this->meta_pixel_id = (string) $setting->meta_pixel_id;
        $this->currentOgImageUrl = $setting->resolvedOgImageUrl();
        $this->currentFaviconUrl = $setting->resolvedFaviconUrl();
    }

    public function saveSettings(AuditService $audit): void
    {
        $this->validate([
            'brand_name' => 'required|string|max:80',
            'hero_title' => 'required|string|max:200',
            'seo_title' => 'nullable|string|max:160',
            'seo_description' => 'nullable|string|max:320',
            'seo_robots' => ['required', \Illuminate\Validation\Rule::in(['index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'])],
            'google_analytics_id' => ['nullable', 'regex:/^(G|GT|AW)-[A-Z0-9]{4,15}$/'],
            'meta_pixel_id' => ['nullable', 'regex:/^\d{8,20}$/'],
            'ogImageUpload' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'faviconUpload' => 'nullable|image|mimes:png,ico,jpg,jpeg|max:512',
        ]);

        $setting = LandingSetting::where('company_id', Auth::user()->company_id)->firstOrFail();
        $old = $setting->only(['hero_title', 'seo_title', 'seo_robots', 'published']);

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
            'hero_title' => $this->hero_title,
            'hero_subtitle' => $this->hero_subtitle,
            'hero_cta_primary' => $this->hero_cta_primary,
            'hero_cta_secondary' => $this->hero_cta_secondary,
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

        $setting->update($updates);
        $this->reset(['ogImageUpload', 'faviconUpload']);
        $this->fillFromSetting($setting->fresh());

        $audit->log('landing.settings_updated', 'site_cms', 'update', $setting, $old, $setting->only(['hero_title', 'seo_title', 'seo_robots', 'published']));
        session()->flash('success', 'Configurações de Landing Page e SEO salvas e publicadas ao vivo!');
    }

    public function resetDefaultSeoAssets(AuditService $audit): void
    {
        $setting = LandingSetting::where('company_id', Auth::user()->company_id)->firstOrFail();
        $setting->update(['og_image_path' => null, 'favicon_path' => null]);
        $this->fillFromSetting($setting->fresh());
        $audit->log('landing.seo_assets_reset', 'site_cms', 'reset_seo', $setting);
        session()->flash('success', 'Capa OG e Favicon restaurados para o padrão oficial da SINAL.');
    }

    public function addBlock(AuditService $audit): void
    {
        $this->validate([
            'newSectionType' => 'required|in:service,material,step,portfolio,faq',
            'newTitle' => 'required|string|min:2|max:160',
            'newDescription' => 'required|string|min:4|max:600',
        ]);

        $maxOrder = (int) LandingBlock::where('company_id', Auth::user()->company_id)
            ->where('section_type', $this->newSectionType)
            ->max('sort_order');

        $block = LandingBlock::create([
            'company_id' => Auth::user()->company_id,
            'section_type' => $this->newSectionType,
            'badge' => $this->newBadge ?: null,
            'title' => $this->newTitle,
            'description' => $this->newDescription,
            'sort_order' => $maxOrder + 1,
            'active' => true,
        ]);

        $audit->log('landing.block_added', 'site_cms', 'create_block', $block, null, $block->only(['section_type', 'title']));
        $this->reset(['newBadge', 'newTitle', 'newDescription']);
        session()->flash('success', 'Novo bloco adicionado à Landing Page.');
    }

    public function toggleBlock(int $blockId, AuditService $audit): void
    {
        $block = LandingBlock::where('company_id', Auth::user()->company_id)->findOrFail($blockId);
        $block->update(['active' => !$block->active]);
        $audit->log('landing.block_toggled', 'site_cms', 'toggle_block', $block, null, ['active' => $block->active]);
    }

    public function deleteBlock(int $blockId, AuditService $audit): void
    {
        $block = LandingBlock::where('company_id', Auth::user()->company_id)->findOrFail($blockId);
        $audit->log('landing.block_deleted', 'site_cms', 'delete_block', $block, $block->only(['section_type', 'title']), null);
        $block->delete();
        session()->flash('success', 'Bloco removido da Landing Page.');
    }

    public function render()
    {
        $blocks = LandingBlock::where('company_id', Auth::user()->company_id)
            ->orderBy('section_type')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_type');

        return view('livewire.admin.site-cms.index', [
            'sectionTypes' => LandingBlock::SECTION_TYPES,
            'blocksByType' => $blocks,
        ]);
    }
}
