<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'branch_id', 'sku', 'name', 'category', 'unit',
        'qty_on_hand', 'qty_reserved', 'min_stock', 'max_stock', 'unit_cost',
        'location', 'lot_number', 'expires_at', 'active',
    ];

    protected $casts = [
        'qty_on_hand' => 'decimal:3',
        'qty_reserved' => 'decimal:3',
        'min_stock' => 'decimal:3',
        'max_stock' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'expires_at' => 'date',
        'active' => 'boolean',
    ];

    public function movements()
    {
        return $this->hasMany(InventoryMovement::class)->latest('created_at');
    }

    public function availableQty(): float
    {
        return round(max(0, (float) $this->qty_on_hand - (float) $this->qty_reserved), 3);
    }

    public function isBelowMinimum(): bool
    {
        return $this->availableQty() <= (float) $this->min_stock;
    }
}
