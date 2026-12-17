<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriveConnection extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'provider',
        'status',
        'account_email',
        'access_token_encrypted',
        'refresh_token_encrypted',
        'token_expires_at',
        'read_only',
        'last_sync_at',
        'last_sync_status',
        'last_error',
        'sync_cursor',
        'configured_by',
    ];

    protected $hidden = [
        'access_token_encrypted',
        'refresh_token_encrypted',
    ];

    protected $casts = [
        'read_only' => 'boolean',
        'token_expires_at' => 'datetime',
        'last_sync_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function folders()
    {
        return $this->hasMany(DriveAllowedFolder::class);
    }

    public function assets()
    {
        return $this->hasMany(MediaAsset::class);
    }
}
