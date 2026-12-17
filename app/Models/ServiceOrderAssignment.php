<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOrderAssignment extends Model
{
    protected $fillable = [
        'service_order_id', 'user_id', 'role_type', 'stage_name', 'status', 'started_at', 'finished_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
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
