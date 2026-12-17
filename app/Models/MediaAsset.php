<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MediaAsset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'drive_connection_id',
        'drive_allowed_folder_id',
        'drive_file_id',
        'original_name',
        'mime_type',
        'extension',
        'file_size',
        'asset_kind',
        'category',
        'reference_code',
        'normalized_code',
        'variant',
        'revision',
        'description',
        'dimensions_text',
        'width_mm',
        'height_mm',
        'unit',
        'shape',
        'customer_id',
        'project_id',
        'logo_variant',
        'is_default_logo',
        'preview_path',
        'local_frozen_path',
        'content_hash',
        'drive_modified_at',
        'availability_status',
        'validated_by',
        'validated_at',
        'is_reusable_standard',
        'active',
    ];

    protected $casts = [
        'is_default_logo' => 'boolean',
        'is_reusable_standard' => 'boolean',
        'active' => 'boolean',
        'drive_modified_at' => 'datetime',
        'validated_at' => 'datetime',
        'width_mm' => 'decimal:2',
        'height_mm' => 'decimal:2',
    ];

    public function connection()
    {
        return $this->belongsTo(DriveConnection::class, 'drive_connection_id');
    }

    public function folder()
    {
        return $this->belongsTo(DriveAllowedFolder::class, 'drive_allowed_folder_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function versions()
    {
        return $this->hasMany(MediaAssetVersion::class);
    }

    public function aliases()
    {
        return $this->hasMany(ReferenceAlias::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function visualStatusLabel(): string
    {
        return match ($this->asset_kind) {
            'print_ready' => 'Arquivo liberado para produção',
            'client_proof' => 'Arte em revisão',
            default => 'Referência',
        };
    }
}
