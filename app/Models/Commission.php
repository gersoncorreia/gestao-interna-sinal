<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    protected $fillable = [
        'company_id', 'seller_id', 'order_id', 'base_amount', 'rate_pct',
        'commission_amount', 'status', 'paid_at',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'rate_pct' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
