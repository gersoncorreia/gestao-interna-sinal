<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mockup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'order_id', 'project_id', 'project_item_id', 'service_order_id',
        'code', 'public_token', 'title', 'status', 'current_version', 'assigned_designer_id',
        'technical_notes', 'content_leak_flagged', 'content_leak_reason',
    ];

    protected $casts = [
        'content_leak_flagged' => 'boolean',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function projectItem()
    {
        return $this->belongsTo(ProjectItem::class);
    }

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function designer()
    {
        return $this->belongsTo(User::class, 'assigned_designer_id');
    }

    public function versions()
    {
        return $this->hasMany(MockupVersion::class)->orderByDesc('version_number');
    }

    public function releasedVersion()
    {
        return $this->hasOne(MockupVersion::class)->whereIn('status', ['approved', 'released'])->latestOfMany('version_number');
    }
}
