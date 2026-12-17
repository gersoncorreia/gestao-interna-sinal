<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrepressChecklist extends Model
{
    public const DEFAULT_ITEMS = [
        'medidas' => false,
        'sangria' => false,
        'resolucao' => false,
        'cmyk' => false,
        'fontes_convertidas' => false,
        'margens' => false,
        'linha_corte' => false,
        'escala' => false,
    ];

    protected $fillable = ['company_id', 'mockup_id', 'checked_by', 'checklist_items', 'status', 'notes', 'checked_at'];

    protected $casts = [
        'checklist_items' => 'array',
        'checked_at' => 'datetime',
    ];

    public function mockup()
    {
        return $this->belongsTo(Mockup::class);
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
