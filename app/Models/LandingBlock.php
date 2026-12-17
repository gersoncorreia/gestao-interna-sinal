<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingBlock extends Model
{
    public const PAGE_KEYS = [
        'home' => 'Página Principal (/)',
        'sinalizacao' => 'Sinalização (/sinalizacao)',
        'grafica' => 'Gráfica (/grafica)',
    ];

    public const SECTION_TYPES = [
        'hero_slide' => 'Slide do Carrossel Hero',
        'gallery' => 'Galeria de Fotos & Serviços',
        'service' => 'Soluções / Serviços',
        'material' => 'Materiais, Tecnologia & Normas',
        'step' => 'Processo (Passo a Passo)',
        'portfolio' => 'Obras & Cases em Destaque',
        'faq' => 'Perguntas Frequentes (FAQ)',
    ];

    protected $fillable = [
        'company_id', 'page_key', 'section_type', 'badge', 'title', 'description',
        'image_path', 'meta', 'sort_order', 'active',
    ];

    protected $casts = [
        'meta' => 'array',
        'active' => 'boolean',
    ];

    public function resolvedImageUrl(?string $fallback = null): string
    {
        if ($this->image_path) {
            if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                return $this->image_path;
            }
            if (str_starts_with($this->image_path, 'images/')) {
                return asset($this->image_path);
            }

            return asset('storage/' . ltrim($this->image_path, '/'));
        }

        return asset($fallback ?: 'images/landing/hero-signage.jpg');
    }
}
