<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'category_id', 'sku', 'name', 'description', 'segment',
        'material', 'process_type', 'pricing_mode', 'unit', 'default_width_mm',
        'default_height_mm', 'thickness_mm', 'min_quantity', 'lead_time_days',
        'cost_price', 'sale_price', 'min_price', 'finish_options', 'production_rules', 'active',
    ];

    protected $casts = [
        'default_width_mm' => 'decimal:2',
        'default_height_mm' => 'decimal:2',
        'thickness_mm' => 'decimal:2',
        'min_quantity' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'min_price' => 'decimal:2',
        'finish_options' => 'array',
        'active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function marginPct(): float
    {
        if ((float) $this->sale_price <= 0) {
            return 0.0;
        }

        return round((((float) $this->sale_price - (float) $this->cost_price) / (float) $this->sale_price) * 100, 2);
    }
}
