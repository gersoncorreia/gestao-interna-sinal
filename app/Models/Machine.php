<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Machine extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'branch_id', 'name', 'model', 'asset_tag', 'sector',
        'capacity_per_hour', 'capacity_unit', 'status', 'hour_meter',
        'last_maintenance_at', 'next_maintenance_at',
    ];

    protected $casts = [
        'capacity_per_hour' => 'decimal:2',
        'hour_meter' => 'decimal:2',
        'last_maintenance_at' => 'date',
        'next_maintenance_at' => 'date',
    ];

    public function maintenances()
    {
        return $this->hasMany(MachineMaintenance::class)->latest('performed_at');
    }

    public function productionOrders()
    {
        return $this->hasMany(ProductionOrder::class);
    }

    public function estimatedMinutesForArea(float $areaM2): int
    {
        $cap = max(0.1, (float) $this->capacity_per_hour);

        return (int) ceil(($areaM2 / $cap) * 60);
    }
}
