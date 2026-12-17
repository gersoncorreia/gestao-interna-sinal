<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionOrder extends Model
{
    use SoftDeletes;

    public const PCP_STAGES = [
        'fila' => 'Fila',
        'separacao' => 'Separação',
        'impressao' => 'Impressão',
        'secagem' => 'Secagem',
        'corte' => 'Corte',
        'laminacao' => 'Laminação',
        'acabamento' => 'Acabamento',
        'montagem' => 'Montagem',
        'qc' => 'QC',
        'expedicao' => 'Expedição',
    ];

    protected $fillable = [
        'company_id', 'order_id', 'service_order_id', 'machine_id', 'code', 'title',
        'pcp_stage', 'priority', 'is_urgent', 'urgency_authorized_by',
        'planned_area_m2', 'planned_minutes', 'actual_minutes', 'due_date',
        'assigned_user_id', 'notes',
    ];

    protected $casts = [
        'is_urgent' => 'boolean',
        'planned_area_m2' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function qualityChecks()
    {
        return $this->hasMany(QualityCheck::class)->latest('inspected_at');
    }

    public function reworks()
    {
        return $this->hasMany(Rework::class)->latest();
    }
}
