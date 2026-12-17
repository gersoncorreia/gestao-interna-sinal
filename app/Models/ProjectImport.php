<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectImport extends Model
{
    protected $fillable = [
        'company_id', 'project_id', 'revision_label', 'original_filename', 'file_hash',
        'column_mapping', 'total_rows', 'linked_count', 'pending_count', 'divergent_count',
        'duplicated_skipped', 'status', 'imported_by',
    ];

    protected $casts = [
        'column_mapping' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function importer()
    {
        return $this->belongsTo(User::class, 'imported_by');
    }
}
