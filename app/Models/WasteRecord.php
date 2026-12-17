<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WasteRecord extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'company_id', 'inventory_item_id', 'production_order_id', 'machine_id',
        'operator_id', 'quantity', 'unit', 'estimated_cost', 'reason', 'recorded_at',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'estimated_cost' => 'decimal:2',
        'recorded_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }
}
