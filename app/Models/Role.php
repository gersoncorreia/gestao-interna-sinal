<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'slug',
        'description',
        'is_owner',
        'is_restricted_technical',
        'is_management_reports',
        'is_system',
        'archived_at',
    ];

    protected $casts = [
        'is_owner' => 'boolean',
        'is_restricted_technical' => 'boolean',
        'is_management_reports' => 'boolean',
        'is_system' => 'boolean',
        'archived_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')
            ->withPivot('scope')
            ->withTimestamps();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles')
            ->withPivot('assigned_by')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }
}
