<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Installation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'code', 'project_id', 'project_point_id', 'project_item_id',
        'uf', 'location_description', 'team_or_installer', 'scheduled_date',
        'status', 'qty_installed', 'checklist_before', 'checklist_during', 'checklist_after',
        'photo_before_path', 'photo_during_path', 'photo_after_path',
        'latitude', 'longitude', 'occurrence_notes', 'accepted_by_name', 'accepted_at',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'checklist_before' => 'boolean',
        'checklist_during' => 'boolean',
        'checklist_after' => 'boolean',
        'accepted_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function point()
    {
        return $this->belongsTo(ProjectPoint::class, 'project_point_id');
    }

    public function item()
    {
        return $this->belongsTo(ProjectItem::class, 'project_item_id');
    }
}
