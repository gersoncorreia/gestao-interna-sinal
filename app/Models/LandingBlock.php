<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingBlock extends Model
{
    public const SECTION_TYPES = [
        'service' => 'Soluções / Serviços',
        'material' => 'Matriz de Materiais & Durabilidade',
        'step' => 'Processo (Passo a Passo)',
        'portfolio' => 'Obras & Cases em Destaque',
        'faq' => 'Perguntas Frequentes (FAQ)',
    ];

    protected $fillable = [
        'company_id', 'section_type', 'badge', 'title', 'description',
        'meta', 'sort_order', 'active',
    ];

    protected $casts = [
        'meta' => 'array',
        'active' => 'boolean',
    ];
}
