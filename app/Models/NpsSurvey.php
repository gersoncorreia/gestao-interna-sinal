<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NpsSurvey extends Model
{
    protected $fillable = ['company_id', 'customer_id', 'order_id', 'score', 'comment', 'answered_at'];

    protected $casts = ['answered_at' => 'datetime'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
