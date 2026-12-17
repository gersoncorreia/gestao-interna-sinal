<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectImport;
use App\Models\ProjectItem;
use App\Models\ProjectPoint;
use App\Models\ProjectStretch;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Seção 109.3 — Importador de projetos de sinalização vertical (XLSX/CSV)
 * com busca em lote no acervo, preservação de pontos e detecção de duplicidade na reimportação.
 */
class ProjectImportService
{
    public function __construct(
        private readonly ReferenceResolverService $resolver,
        private readonly AuditService $audit,
    ) {
    }

    /**
     * Importa a partir de um caminho de arquivo CSV ou XLSX.
     */
    public function importFile(Project $project, string $filePath, string $originalFilename, string $revisionLabel, User $actor): ProjectImport
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $sheetTitle = $sheet->getTitle();
        $rows = $sheet->toArray(null, true, true, false);

        if (count($rows) < 2) {
            throw new \InvalidArgumentException('A planilha deve conter cabeçalho e pelo menos uma linha de dados.');
        }

        $headers = array_map(fn ($h) => mb_strtolower(trim((string) $h)), $rows[0]);
        $parsedRows = [];
        for ($i = 1; $i < count($rows); $i++) {
            $raw = $rows[$i];
            if (empty(array_filter($raw, fn ($v) => trim((string) $v) !== ''))) {
                continue;
            }
            $assoc = [];
            foreach ($headers as $idx => $colName) {
                if ($colName !== '') {
                    $assoc[$colName] = isset($raw[$idx]) ? trim((string) $raw[$idx]) : null;
                }
            }
            $assoc['_row'] = $i + 1;
            $assoc['_sheet'] = $sheetTitle;
            $parsedRows[] = $assoc;
        }

        return $this->importRows($project, $parsedRows, $originalFilename, $revisionLabel, hash_file('sha256', $filePath), $actor);
    }

    /**
     * Importa linhas estruturadas (usado pelo importador de arquivo e pelos testes automatizados).
     *
     * @param list<array<string, mixed>> $rows
     */
    public function importRows(Project $project, array $rows, string $originalFilename, string $revisionLabel, ?string $fileHash, User $actor): ProjectImport
    {
        return DB::transaction(function () use ($project, $rows, $originalFilename, $revisionLabel, $fileHash, $actor) {
            $import = ProjectImport::create([
                'company_id' => $project->company_id,
                'project_id' => $project->id,
                'revision_label' => $revisionLabel,
                'original_filename' => $originalFilename,
                'file_hash' => $fileHash,
                'total_rows' => count($rows),
                'status' => 'processed',
                'imported_by' => $actor->id,
            ]);

            $linked = 0;
            $pending = 0;
            $divergent = 0;
            $skipped = 0;

            foreach ($rows as $idx => $row) {
                $uf = strtoupper((string) ($row['uf'] ?? 'AC'));
                $city = $row['municipio'] ?? $row['cidade'] ?? null;
                $highway = $row['rodovia'] ?? $row['via'] ?? null;
                $stretchName = $row['trecho'] ?? "Trecho {$uf}";
                $pointCode = $row['ponto'] ?? ('PT-' . ($idx + 1));
                $kmMarker = $row['km'] ?? null;
                $direction = $row['sentido'] ?? null;
                $side = $row['lado'] ?? null;

                $code = trim((string) ($row['codigo'] ?? $row['code'] ?? ''));
                if ($code === '') {
                    continue;
                }

                $variant = $row['variante'] ?? null;
                $description = $row['descricao'] ?? $row['figura'] ?? "Placa {$code}";
                $shape = $this->normalizeShape((string) ($row['formato'] ?? 'rectangle'));
                $widthMm = isset($row['largura_mm']) && is_numeric($row['largura_mm']) ? (float) $row['largura_mm'] : null;
                $heightMm = isset($row['altura_mm']) && is_numeric($row['altura_mm']) ? (float) $row['altura_mm'] : null;
                $faces = isset($row['faces']) && is_numeric($row['faces']) ? max(1, (int) $row['faces']) : 1;
                $quantity = isset($row['quantidade']) && is_numeric($row['quantidade']) ? max(1, (int) $row['quantidade']) : 1;
                $serviceScope = $this->normalizeScope((string) ($row['servico'] ?? $row['escopo'] ?? 'sign_with_installation'));

                // Fingerprint inclui o PONTO e MEDIDAS: duas placas iguais em pontos distintos NÃO são duplicidade;
                // reimportar a mesma planilha não soma linhas duas vezes!
                $fingerprint = hash('sha256', implode('|', [
                    $project->id,
                    $uf,
                    mb_strtoupper($stretchName),
                    mb_strtoupper($pointCode),
                    ReferenceResolverService::normalizeCode($code),
                    (string) $widthMm,
                    (string) $heightMm,
                    (string) $variant,
                ]));

                $existing = ProjectItem::where('project_id', $project->id)
                    ->where('row_fingerprint', $fingerprint)
                    ->first();

                if ($existing) {
                    $skipped++;
                    continue;
                }

                $stretch = ProjectStretch::firstOrCreate(
                    ['project_id' => $project->id, 'uf' => $uf, 'stretch_name' => $stretchName],
                    ['city' => $city, 'highway_or_road' => $highway]
                );

                $point = ProjectPoint::firstOrCreate(
                    ['project_stretch_id' => $stretch->id, 'point_code' => $pointCode],
                    ['km_marker' => $kmMarker, 'direction' => $direction, 'side' => $side, 'status' => 'pending']
                );

                $item = ProjectItem::create([
                    'project_id' => $project->id,
                    'project_stretch_id' => $stretch->id,
                    'project_point_id' => $point->id,
                    'project_import_id' => $import->id,
                    'source_sheet' => $row['_sheet'] ?? null,
                    'source_row' => $row['_row'] ?? ($idx + 2),
                    'row_fingerprint' => $fingerprint,
                    'contract_item_code' => $row['item_contrato'] ?? null,
                    'reference_code' => $code,
                    'variant' => $variant,
                    'description' => $description,
                    'shape' => $shape,
                    'width_mm' => $widthMm,
                    'height_mm' => $heightMm,
                    'area_m2' => ProjectItem::calculateAreaM2($shape, $widthMm, $heightMm),
                    'faces' => $faces,
                    'quantity' => $quantity,
                    'substrate' => $row['substrato'] ?? $row['material'] ?? null,
                    'film_type' => $row['pelicula'] ?? null,
                    'support_type' => $row['suporte'] ?? null,
                    'fastening' => $row['fixacao'] ?? null,
                    'finish' => $row['acabamento'] ?? null,
                    'service_scope' => $serviceScope,
                    'destination_label' => "{$uf}" . ($city ? " - {$city}" : '') . " ({$pointCode})",
                ]);

                $binding = $this->resolver->bindToEntity($item, [
                    'company_id' => $project->company_id,
                    'code' => $code,
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'width_mm' => $widthMm,
                    'height_mm' => $heightMm,
                    'variant' => $variant,
                ], $actor);

                if ($binding->status === 'vinculado') {
                    $linked++;
                } elseif (in_array($binding->status, ['divergente', 'origem_indisponivel'], true)) {
                    $divergent++;
                } else {
                    $pending++;
                }
            }

            $import->update([
                'linked_count' => $linked,
                'pending_count' => $pending,
                'divergent_count' => $divergent,
                'duplicated_skipped' => $skipped,
            ]);

            $project->update(['current_revision' => $revisionLabel]);

            $this->audit->log(
                'project.imported',
                'projects',
                'import',
                $import,
                null,
                compact('linked', 'pending', 'divergent', 'skipped'),
                null,
                null,
                $actor
            );

            return $import;
        });
    }

    private function normalizeShape(string $raw): string
    {
        $v = mb_strtolower(trim($raw));

        return match (true) {
            str_contains($v, 'oct') => 'octagon',
            str_contains($v, 'circ') || str_contains($v, 'redond') => 'circle',
            str_contains($v, 'triang') => 'triangle',
            str_contains($v, 'losang') || str_contains($v, 'diam') => 'diamond',
            default => 'rectangle',
        };
    }

    private function normalizeScope(string $raw): string
    {
        $v = mb_strtolower(trim($raw));

        return match (true) {
            str_contains($v, 'printing') || str_contains($v, 'impress') => 'printing_only',
            str_contains($v, 'ready') || str_contains($v, 'pronta') || str_contains($v, 'sem instal') => 'ready_sign',
            str_contains($v, 'outsourc') || str_contains($v, 'terceir') => 'outsourced',
            default => 'sign_with_installation',
        };
    }
}
