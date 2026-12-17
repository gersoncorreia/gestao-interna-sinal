<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'code', 'person_type', 'document', 'legal_name', 'trade_name',
        'state_registration', 'municipal_registration', 'email', 'phone', 'whatsapp',
        'address_json', 'city', 'uf', 'segment', 'classification', 'default_discount_pct',
        'credit_limit', 'payment_terms', 'seller_id', 'notes', 'active',
    ];

    protected $casts = [
        'address_json' => 'array',
        'default_discount_pct' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function contacts()
    {
        return $this->hasMany(CustomerContact::class);
    }

    public function logos()
    {
        return $this->hasMany(MediaAsset::class)->where('category', 'logos')->where('active', true);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function displayName(): string
    {
        return $this->trade_name ?: $this->legal_name;
    }
}
