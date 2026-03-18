<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsHistory extends Model
{
    protected $table = 'os_history';

    protected $fillable = [
        'os_id',
        'user_id',
        'action_type',
        'notes',
        'approval_password_hash',
        'action_date'
    ];

    protected $casts = [
        'action_date' => 'datetime',
    ];

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class, 'os_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
