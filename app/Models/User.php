<?php

namespace App\Models;

use App\Services\AuthorizationService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'company_id',
        'branch_id',
        'team_id',
        'supervisor_id',
        'name',
        'job_title',
        'email',
        'password',
        'department_id',
        'profile_id',
        'active',
        'is_owner',
        'last_login_at',
        'suspended_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
            'is_owner' => 'boolean',
            'last_login_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withPivot('assigned_by')
            ->withTimestamps();
    }

    public function activeRoles()
    {
        return $this->roles()->whereNull('roles.archived_at');
    }

    public function permissionOverrides()
    {
        return $this->hasMany(UserPermissionOverride::class);
    }

    public function createdServiceOrders()
    {
        return $this->hasMany(ServiceOrder::class, 'created_by');
    }

    public function serviceOrderAssignments()
    {
        return $this->hasMany(ServiceOrderAssignment::class);
    }

    public function isActiveAccount(): bool
    {
        return $this->active && is_null($this->suspended_at) && is_null($this->deleted_at);
    }

    public function isOwner(): bool
    {
        return (bool) $this->is_owner && $this->isActiveAccount();
    }

    public function isMaster(): bool
    {
        return $this->isOwner();
    }

    public function isRestrictedTechnical(): bool
    {
        return app(AuthorizationService::class)->isRestrictedTechnical($this);
    }

    public function hasPermission(string $permissionKey, ?string $requiredScope = null): bool
    {
        return app(AuthorizationService::class)->can($this, $permissionKey, $requiredScope);
    }

    public function permissionScope(string $permissionKey): string
    {
        return app(AuthorizationService::class)->effectiveScope($this, $permissionKey);
    }

    public function canViewFinancialData(): bool
    {
        return app(AuthorizationService::class)->canViewFinancialData($this);
    }
}
