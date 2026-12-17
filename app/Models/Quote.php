<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quote extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'branch_id', 'code', 'customer_id', 'lead_id', 'seller_id',
        'current_version', 'status', 'valid_until', 'payment_condition', 'delivery_term',
        'freight_amount', 'installation_amount', 'discount_amount', 'tax_amount',
        'subtotal_amount', 'total_amount', 'total_cost', 'margin_pct', 'public_token',
        'approved_at', 'approved_by_name', 'approved_ip', 'notes', 'internal_notes',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'approved_at' => 'datetime',
        'freight_amount' => 'decimal:2',
        'installation_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'subtotal_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'margin_pct' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function versions()
    {
        return $this->hasMany(QuoteVersion::class)->orderByDesc('version_number');
    }

    public function order()
    {
        return $this->hasOne(Order::class, 'source_quote_id');
    }

    public function marginAlertLevel(): string
    {
        $margin = (float) $this->margin_pct;
        if ($margin >= 30) {
            return 'healthy'; // verde
        }
        if ($margin >= 15) {
            return 'warning'; // amarelo
        }

        return 'critical'; // vermelho
    }
}
