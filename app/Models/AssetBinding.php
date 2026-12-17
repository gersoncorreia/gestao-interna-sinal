<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetBinding extends Model
{
    protected $fillable = [
        'company_id',
        'bindable_type',
        'bindable_id',
        'media_asset_id',
        'media_asset_version_id',
        'requested_code',
        'normalized_code',
        'status',
        'match_criteria',
        'divergence_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'match_criteria' => 'array',
        'resolved_at' => 'datetime',
    ];

    public function bindable()
    {
        return $this->morphTo();
    }

    public function asset()
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id');
    }

    public function version()
    {
        return $this->belongsTo(MediaAssetVersion::class, 'media_asset_version_id');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
