<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityCheck extends Model
{
    protected $fillable = ['company_id', 'production_order_id', 'inspector_id', 'checklist_items', 'result', 'notes', 'inspected_at'];

    protected $casts = [
        'checklist_items' => 'array',
        'inspected_at' => 'datetime',
    ];

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}
