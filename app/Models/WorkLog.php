<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'service_order_id', 'user_id', 'action', 'quantity_produced',
        'loss_description', 'photo_path', 'notes', 'duration_seconds', 'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
