<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteVersion extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'quote_id', 'version_number', 'code_version', 'snapshot_json',
        'subtotal_amount', 'discount_amount', 'total_amount', 'created_by', 'change_reason', 'created_at',
    ];

    protected $casts = [
        'snapshot_json' => 'array',
        'created_at' => 'datetime',
    ];

    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
