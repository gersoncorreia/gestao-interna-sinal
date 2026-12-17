<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaAssetVersion extends Model
{
    protected $fillable = [
        'media_asset_id',
        'version_label',
        'drive_revision_id',
        'original_name',
        'file_path',
        'preview_path',
        'content_hash',
        'page_number',
        'board_label',
        'is_approved_for_production',
        'approved_by',
        'approved_at',
        'notes',
    ];

    protected $casts = [
        'is_approved_for_production' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function asset()
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
