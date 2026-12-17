<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomationRule extends Model
{
    protected $fillable = [
        'company_id', 'name', 'trigger_event', 'condition_json', 'action_type',
        'action_config', 'active', 'executions_count', 'last_executed_at',
    ];

    protected $casts = [
        'condition_json' => 'array',
        'action_config' => 'array',
        'active' => 'boolean',
        'last_executed_at' => 'datetime',
    ];
}
