<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectStretch extends Model
{
    protected $fillable = ['project_id', 'uf', 'city', 'highway_or_road', 'stretch_name', 'notes'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function points()
    {
        return $this->hasMany(ProjectPoint::class);
    }

    public function items()
    {
        return $this->hasMany(ProjectItem::class);
    }
}
