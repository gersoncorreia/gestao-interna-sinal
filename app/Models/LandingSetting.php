<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSetting extends Model
{
    public const DEFAULT_FEATURE_FLAGS = [
        'show_contact_crm_form' => true,
        'show_whatsapp_float' => true,
        'show_materials_matrix' => true,
        'show_portfolio' => true,
        'show_faq' => true,
        'show_order_tracking_box' => true,
        'show_public_catalog' => false,
    ];

    protected $fillable = [
        'company_id', 'brand_name', 'brand_tagline',
        'seo_title', 'seo_description', 'seo_keywords', 'seo_robots',
        'og_image_path', 'favicon_path', 'google_analytics_id', 'meta_pixel_id',
        'hero_badge', 'hero_title', 'hero_subtitle', 'hero_cta_primary',
        'hero_cta_secondary', 'hero_stats', 'whatsapp_number', 'phone',
        'email', 'address', 'cnpj', 'social_links', 'feature_flags', 'published',
    ];

    protected $casts = [
        'hero_stats' => 'array',
        'social_links' => 'array',
        'feature_flags' => 'array',
        'published' => 'boolean',
    ];

    public function featureEnabled(string $key): bool
    {
        $flags = array_merge(self::DEFAULT_FEATURE_FLAGS, $this->feature_flags ?? []);

        return (bool) ($flags[$key] ?? false);
    }

    public function resolvedSeoTitle(): string
    {
        return trim((string) $this->seo_title) !== ''
            ? $this->seo_title
            : "{$this->brand_name} — {$this->brand_tagline}";
    }

    public function resolvedSeoDescription(): string
    {
        return trim((string) $this->seo_description) !== ''
            ? $this->seo_description
            : (string) ($this->hero_subtitle ?: 'Sinalização vertical industrial, placas rodoviárias em ACM com película refletiva ABNT e implantação em campo.');
    }

    public function resolvedOgImageUrl(): string
    {
        if ($this->og_image_path) {
            return asset('storage/' . $this->og_image_path);
        }

        if (file_exists(public_path('images/landing/og-cover-sinal.jpg'))) {
            return asset('images/landing/og-cover-sinal.jpg');
        }

        return asset('images/landing/hero-signage.jpg');
    }

    public function resolvedFaviconUrl(): string
    {
        if ($this->favicon_path) {
            return asset('storage/' . $this->favicon_path);
        }

        return asset('images/logo-sinal.png');
    }

    public function whatsappUrl(?string $message = null): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp_number);
        if (!$digits) {
            return '#contato';
        }
        $text = urlencode($message ?: 'Olá! Gostaria de solicitar um orçamento técnico de sinalização/comunicação visual.');

        return "https://wa.me/55{$digits}?text={$text}";
    }
}
