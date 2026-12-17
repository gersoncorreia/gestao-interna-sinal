<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MockupVersion extends Model
{
    protected $fillable = [
        'mockup_id', 'version_number', 'version_code', 'file_path', 'preview_path',
        'media_asset_id', 'status', 'client_accepted_terms', 'approved_by_name',
        'approved_at', 'approved_ip', 'created_by', 'notes',
    ];

    protected $casts = [
        'client_accepted_terms' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function mockup()
    {
        return $this->belongsTo(Mockup::class);
    }

    public function asset()
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
