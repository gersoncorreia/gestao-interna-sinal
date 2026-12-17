<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'module',
        'action',
        'key',
        'label',
        'description',
        'is_critical',
        'is_sensitive_field',
        'is_financial',
        'requires_key',
    ];

    protected $casts = [
        'is_critical' => 'boolean',
        'is_sensitive_field' => 'boolean',
        'is_financial' => 'boolean',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions')
            ->withPivot('scope')
            ->withTimestamps();
    }
}
