<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rework extends Model
{
    protected $fillable = [
        'company_id', 'production_order_id', 'quality_check_id', 'classification',
        'reason', 'operator_id', 'material_lost_qty', 'estimated_cost', 'status',
    ];

    protected $casts = [
        'material_lost_qty' => 'decimal:2',
        'estimated_cost' => 'decimal:2',
    ];

    public function productionOrder()
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
}
