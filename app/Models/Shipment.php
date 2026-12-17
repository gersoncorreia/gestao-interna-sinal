<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'code', 'order_id', 'project_id', 'modality', 'destination_uf',
        'destination_city', 'destination_address', 'volumes', 'weight_kg',
        'driver_or_carrier', 'status', 'receiver_name', 'receiver_document',
        'signature_data', 'proof_photo_path', 'delivered_at', 'dispatched_by',
    ];

    protected $casts = [
        'weight_kg' => 'decimal:2',
        'delivered_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
