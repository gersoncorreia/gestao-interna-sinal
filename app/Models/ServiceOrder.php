<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    protected $fillable = [
        'title',
        'description',
        'created_by',
        'service_type_id',
        'status',
        'due_date',
        'completed_at'
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function history()
    {
        return $this->hasMany(OsHistory::class, 'os_id');
    }

    public function attachments()
    {
        return $this->hasMany(OsAttachment::class, 'os_id');
    }
}
