<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'project_item_id', 'reference_code', 'description',
        'service_scope', 'width_mm', 'height_mm', 'faces', 'quantity', 'unit',
        'material', 'film_type', 'finish', 'unit_cost', 'unit_price', 'total_price', 'technical_notes',
    ];

    protected $casts = [
        'width_mm' => 'decimal:2',
        'height_mm' => 'decimal:2',
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function binding()
    {
        return $this->morphOne(AssetBinding::class, 'bindable')->latestOfMany();
    }
}
