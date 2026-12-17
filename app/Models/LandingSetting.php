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

    public const DEFAULT_HOME_CONTENT = [
        'eyebrow' => 'INDÚSTRIA INTEGRADA · SINALIZAÇÃO VIÁRIA & GRÁFICA',
        'headline' => 'Sinalização Horizontal & Vertical com Gráfica Industrial Própria',
        'subtitle' => 'Da engenharia de placas rodoviárias e demarcação viária até impressão UV em grandes formatos, fachadas em ACM e comunicação visual corporativa — tudo fabricado internamente com padrão ABNT/DNIT.',
        'signage_card_badge' => 'DIVISÃO 01 · VIÁRIA & INDUSTRIAL',
        'signage_card_title' => 'Sinalização Horizontal & Vertical',
        'signage_card_desc' => 'Fabricação própria de placas regulamentares, advertência e indicação em ACM/aço galvanizado com películas refletivas ABNT NBR 14644, pintura viária horizontal, tachas/tachões e equipe própria de implantação em campo.',
        'signage_card_cta' => 'Explorar Sinalização →',
        'grafica_card_badge' => 'DIVISÃO 02 · COMUNICAÇÃO VISUAL',
        'grafica_card_title' => 'Gráfica Industrial & Comunicação Visual',
        'grafica_card_desc' => 'Parque gráfico de alta definição para impressão UV e solvente em grandes formatos, fachadas em ACM, letras caixa, envelopamento de frotas, totens, banners, adesivos técnicos e linha corporativa completa.',
        'grafica_card_cta' => 'Explorar Gráfica →',
        'authority_title' => 'Por que fabricar o próprio material muda o prazo e a qualidade da sua obra?',
        'authority_desc' => 'Ao reunir fábrica de sinalização e parque gráfico sob o mesmo teto, eliminamos atravessadores, garantimos rastreabilidade de película e substrato e entregamos no cronograma exato da sua obra ou empresa.',
    ];

    public const DEFAULT_GRAFICA_CONTENT = [
        'hero_badge' => 'PARQUE GRÁFICO PRÓPRIO · GRANDES FORMATOS & ACM',
        'hero_title' => 'Gráfica Industrial, Fachadas em ACM & Comunicação Visual',
        'hero_subtitle' => 'Impressão digital UV e solvente de alta definição, recorte CNC de precisão, fachadas corporativas, envelopamento de frotas, totens, banners e materiais técnicos com controle de cor e acabamento industrial.',
        'hero_cta_primary' => 'Solicitar Orçamento Gráfico',
        'hero_cta_secondary' => 'Falar no WhatsApp Comercial',
        'seo_title' => 'SINAL Gráfica — Impressão Digital Grandes Formatos, Fachadas ACM & Frotas',
        'seo_description' => 'Parque gráfico industrial da SINAL: impressão UV e solvente, fachadas em ACM, letras caixa, envelopamento de frotas, totens, banners e comunicação visual corporativa.',
    ];

    protected $fillable = [
        'company_id', 'brand_name', 'brand_tagline',
        'seo_title', 'seo_description', 'seo_keywords', 'seo_robots',
        'og_image_path', 'favicon_path',
        'home_hero_image', 'signage_hero_image', 'grafica_hero_image',
        'hero_badge', 'hero_title', 'hero_subtitle', 'hero_cta_primary',
        'hero_cta_secondary', 'hero_stats', 'home_content', 'grafica_content',
        'whatsapp_number', 'phone', 'email', 'address', 'cnpj',
        'social_links', 'feature_flags', 'google_analytics_id', 'meta_pixel_id', 'published',
    ];

    protected $casts = [
        'hero_stats' => 'array',
        'home_content' => 'array',
        'grafica_content' => 'array',
        'social_links' => 'array',
        'feature_flags' => 'array',
        'published' => 'boolean',
    ];

    public function homeField(string $key): string
    {
        $merged = array_merge(self::DEFAULT_HOME_CONTENT, $this->home_content ?? []);

        return (string) ($merged[$key] ?? '');
    }

    public function graficaField(string $key): string
    {
        $merged = array_merge(self::DEFAULT_GRAFICA_CONTENT, $this->grafica_content ?? []);

        return (string) ($merged[$key] ?? '');
    }

    public function featureEnabled(string $key): bool
    {
        $flags = array_merge(self::DEFAULT_FEATURE_FLAGS, $this->feature_flags ?? []);

        return (bool) ($flags[$key] ?? false);
    }

    public function resolvedSeoTitle(?string $page = null): string
    {
        if ($page === 'grafica') {
            return $this->graficaField('seo_title') ?: "{$this->brand_name} — Gráfica Industrial & Comunicação Visual";
        }

        if ($page === 'sinalizacao') {
            return "{$this->brand_name} — Sinalização Horizontal & Vertical (DNIT · ABNT)";
        }

        return trim((string) $this->seo_title) !== ''
            ? $this->seo_title
            : "{$this->brand_name} — {$this->brand_tagline}";
    }

    public function resolvedSeoDescription(?string $page = null): string
    {
        if ($page === 'grafica') {
            return $this->graficaField('seo_description');
        }

        return trim((string) $this->seo_description) !== ''
            ? $this->seo_description
            : (string) ($this->hero_subtitle ?: 'Sinalização horizontal e vertical industrial, placas rodoviárias em ACM com película refletiva ABNT e gráfica de grandes formatos.');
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

    public function resolvedPageImage(string $page): string
    {
        $map = [
            'home' => [$this->home_hero_image, 'images/landing/hero-signage.jpg'],
            'sinalizacao' => [$this->signage_hero_image, 'images/landing/field-highway.jpg'],
            'grafica' => [$this->grafica_hero_image, 'images/landing/grafica-hero.jpg'],
        ];

        [$custom, $fallback] = $map[$page] ?? [null, 'images/landing/hero-signage.jpg'];

        if ($custom) {
            return asset('storage/' . ltrim($custom, '/'));
        }

        return asset(file_exists(public_path($fallback)) ? $fallback : 'images/landing/hero-signage.jpg');
    }

    public function whatsappUrl(?string $message = null): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp_number);
        if (! $digits) {
            return '#contato';
        }
        $text = urlencode($message ?: 'Olá! Gostaria de solicitar um orçamento técnico de sinalização ou gráfica.');

        return "https://wa.me/55{$digits}?text={$text}";
    }
}
