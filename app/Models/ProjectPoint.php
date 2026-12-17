<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectPoint extends Model
{
    protected $fillable = [
        'project_stretch_id', 'point_code', 'km_marker', 'direction', 'side',
        'latitude', 'longitude', 'status', 'notes',
    ];

    public function stretch()
    {
        return $this->belongsTo(ProjectStretch::class, 'project_stretch_id');
    }

    public function items()
    {
        return $this->hasMany(ProjectItem::class);
    }
}
