<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferenceAlias extends Model
{
    protected $fillable = [
        'company_id',
        'media_asset_id',
        'alias_code',
        'normalized_alias',
        'source_type',
        'scope_customer_id',
        'scope_project_id',
        'active',
    ];

    protected $casts = ['active' => 'boolean'];

    public function asset()
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id');
    }
}
