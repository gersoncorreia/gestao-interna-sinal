<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteItem extends Model
{
    protected $fillable = [
        'quote_id', 'version_number', 'product_id', 'reference_code', 'description',
        'service_scope', 'width_mm', 'height_mm', 'faces', 'quantity', 'unit',
        'material', 'finish', 'unit_cost', 'unit_price', 'total_price', 'technical_notes',
    ];

    protected $casts = [
        'width_mm' => 'decimal:2',
        'height_mm' => 'decimal:2',
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function quote()
    {
        return $this->belongsTo(Quote::class);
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
