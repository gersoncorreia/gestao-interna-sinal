<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsAttachment extends Model
{
    protected $fillable = [
        'os_id',
        'file_name',
        'file_path',
        'file_type',
        'uploader_id'
    ];

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class, 'os_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }
}
