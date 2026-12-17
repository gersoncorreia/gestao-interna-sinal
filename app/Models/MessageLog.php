<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'company_id', 'customer_id', 'order_id', 'channel', 'template_key',
        'recipient', 'body', 'status', 'sent_by', 'created_at',
    ];

    protected $casts = ['created_at' => 'datetime'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
