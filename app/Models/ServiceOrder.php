<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'code',
        'order_id',
        'project_id',
        'title',
        'description',
        'technical_instructions',
        'destination_summary',
        'content_leak_flagged',
        'content_leak_reason',
        'created_by',
        'service_type_id',
        'status',
        'priority',
        'qr_token',
        'due_date',
        'completed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'content_leak_flagged' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignments()
    {
        return $this->hasMany(ServiceOrderAssignment::class);
    }

    public function workLogs()
    {
        return $this->hasMany(WorkLog::class)->latest('created_at');
    }

    public function mockups()
    {
        return $this->hasMany(Mockup::class);
    }

    public function history()
    {
        return $this->hasMany(OsHistory::class, 'os_id');
    }

    public function attachments()
    {
        return $this->hasMany(OsAttachment::class, 'os_id');
    }

    public function isAssignedTo(User $user): bool
    {
        return $this->assignments()->where('user_id', $user->id)->exists();
    }
}
