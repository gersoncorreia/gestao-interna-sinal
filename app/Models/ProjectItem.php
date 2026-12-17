<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectItem extends Model
{
    public const SCOPE_LABELS = [
        'printing_only' => 'A. Somente Impressão',
        'ready_sign' => 'B. Placa Pronta',
        'sign_with_installation' => 'C. Placa com Implantação',
        'outsourced' => 'D. Etapa Avulsa / Terceirizada',
    ];

    protected $fillable = [
        'project_id', 'project_stretch_id', 'project_point_id', 'project_import_id',
        'source_sheet', 'source_row', 'row_fingerprint', 'contract_item_code',
        'reference_code', 'variant', 'description', 'shape', 'width_mm', 'height_mm',
        'area_m2', 'faces', 'quantity', 'substrate', 'film_type', 'support_type',
        'fastening', 'finish', 'service_scope', 'destination_label', 'due_date',
        'qty_produced', 'qty_inspected', 'qty_dispatched', 'qty_delivered',
        'qty_installed', 'qty_accepted', 'technical_notes',
    ];

    protected $casts = [
        'width_mm' => 'decimal:2',
        'height_mm' => 'decimal:2',
        'area_m2' => 'decimal:4',
        'due_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function stretch()
    {
        return $this->belongsTo(ProjectStretch::class, 'project_stretch_id');
    }

    public function point()
    {
        return $this->belongsTo(ProjectPoint::class, 'project_point_id');
    }

    public function binding()
    {
        return $this->morphOne(AssetBinding::class, 'bindable')->latestOfMany();
    }

    public function scopeLabel(): string
    {
        return self::SCOPE_LABELS[$this->service_scope] ?? $this->service_scope;
    }

    public function requiresInstallation(): bool
    {
        return $this->service_scope === 'sign_with_installation';
    }

    public function installationStatusLabel(): string
    {
        if (!$this->requiresInstallation()) {
            return 'Não contratado';
        }
        if ($this->qty_accepted >= $this->quantity) {
            return 'Aceito';
        }
        if ($this->qty_installed > 0) {
            return "Implantado parcial ({$this->qty_installed}/{$this->quantity})";
        }

        return 'Pendente';
    }

    /**
     * Seção 109.3 — Cálculo de área por formato geométrico (não trata tudo como retângulo).
     */
    public static function calculateAreaM2(string $shape, ?float $widthMm, ?float $heightMm): ?float
    {
        if (!$widthMm || $widthMm <= 0) {
            return null;
        }
        $w = $widthMm / 1000;
        $h = ($heightMm && $heightMm > 0) ? ($heightMm / 1000) : $w;

        return round(match ($shape) {
            'circle' => pi() * pow($w / 2, 2),
            'triangle' => ($w * $h) / 2,
            'octagon' => 0.8284 * $w * $w,
            'diamond' => ($w * $h) / 2,
            default => $w * $h,
        }, 4);
    }
}
