<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriveAllowedFolder extends Model
{
    protected $fillable = [
        'drive_connection_id',
        'company_id',
        'drive_folder_id',
        'name',
        'category',
        'scope_type',
        'scope_id',
        'active',
        'last_indexed_at',
    ];

    protected $casts = [
        'active' => 'boolean',
        'last_indexed_at' => 'datetime',
    ];

    public function connection()
    {
        return $this->belongsTo(DriveConnection::class, 'drive_connection_id');
    }

    public function assets()
    {
        return $this->hasMany(MediaAsset::class);
    }
}
