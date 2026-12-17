<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineMaintenance extends Model
{
    protected $fillable = ['machine_id', 'type', 'technician', 'parts_used', 'cost', 'report', 'performed_at'];

    protected $casts = [
        'cost' => 'decimal:2',
        'performed_at' => 'datetime',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }
}
