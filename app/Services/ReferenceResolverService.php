<?php

namespace App\Services;

use App\Models\AssetBinding;
use App\Models\Customer;
use App\Models\MediaAsset;
use App\Models\ReferenceAlias;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Seção 108.4 — Função reutilizável de busca e associação por código de referência
 * e logomarcas autorizadas isoladas por cliente.
 */
class ReferenceResolverService
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    /**
     * Preserva o valor original e zeros à esquerda; normaliza apenas espaços e caixa.
     */
    public static function normalizeCode(string $code): string
    {
        return mb_strtoupper(preg_replace('/\s+/', '', trim($code)));
    }

    /**
     * Retorna apenas logomarcas autorizadas para o cliente exato (nunca cruza nomes semelhantes).
     */
    public function resolveCustomerLogos(int $companyId, int $customerId, ?string $preferredVariant = null): Collection
    {
        $query = MediaAsset::where('company_id', $companyId)
            ->where('category', 'logos')
            ->where('customer_id', $customerId)
            ->where('active', true)
            ->where('availability_status', 'available');

        $logos = $query->orderByDesc('is_default_logo')->get();

        if ($preferredVariant) {
            $logos = $logos->sortByDesc(fn (MediaAsset $a) => $a->logo_variant === $preferredVariant ? 1 : 0)->values();
        }

        return $logos;
    }

    /**
     * Resolve código de placa/sinalização com prioridade:
     * 1) Vínculo validado do projeto -> 2) Cliente -> 3) Biblioteca comum autorizada.
     *
     * @param array{
     *   company_id: int,
     *   code: string,
     *   customer_id?: int|null,
     *   project_id?: int|null,
     *   width_mm?: float|null,
     *   height_mm?: float|null,
     *   variant?: string|null,
     *   revision?: string|null
     * } $criteria
     * @return array{
     *   status: string,
     *   asset: MediaAsset|null,
     *   candidates: Collection,
     *   divergences: list<string>,
     *   criteria_used: array
     * }
     */
    public function resolveSignageCode(array $criteria, ?User $actor = null): array
    {
        $companyId = $criteria['company_id'];
        $rawCode = trim((string) $criteria['code']);
        $normalized = self::normalizeCode($rawCode);

        $baseQuery = MediaAsset::where('company_id', $companyId)
            ->where('category', '!=', 'logos')
            ->where('active', true);

        // 1. Busca direta por código normalizado ou alias cadastrado
        $aliasAssetIds = ReferenceAlias::where('company_id', $companyId)
            ->where('normalized_alias', $normalized)
            ->where('active', true)
            ->pluck('media_asset_id');

        $candidates = (clone $baseQuery)
            ->where(function ($q) use ($normalized, $aliasAssetIds) {
                $q->where('normalized_code', $normalized);
                if ($aliasAssetIds->isNotEmpty()) {
                    $q->orWhereIn('id', $aliasAssetIds);
                }
            })
            ->get();

        // Se todos os candidatos estão indisponíveis na origem
        if ($candidates->isNotEmpty() && $candidates->every(fn (MediaAsset $a) => $a->availability_status === 'unavailable')) {
            return [
                'status' => 'origem_indisponivel',
                'asset' => null,
                'candidates' => $candidates,
                'divergences' => ['A origem do arquivo no acervo está indisponível ou desconectada.'],
                'criteria_used' => ['normalized_code' => $normalized],
            ];
        }

        $availableCandidates = $candidates->filter(fn (MediaAsset $a) => $a->availability_status === 'available')->values();

        if ($availableCandidates->isEmpty()) {
            return [
                'status' => 'sem_referencia',
                'asset' => null,
                'candidates' => collect(),
                'divergences' => ["Nenhuma referência encontrada para o código '{$rawCode}'."],
                'criteria_used' => ['normalized_code' => $normalized],
            ];
        }

        // Priorização por escopo: projeto -> cliente -> biblioteca comum
        $prioritized = $this->prioritizeByScope($availableCandidates, $criteria['project_id'] ?? null, $criteria['customer_id'] ?? null);

        // Filtragem por medidas / variante / revisão quando informadas
        $matched = $prioritized->filter(function (MediaAsset $asset) use ($criteria) {
            if (!empty($criteria['width_mm']) && $asset->width_mm && (float) $asset->width_mm !== (float) $criteria['width_mm']) {
                return false;
            }
            if (!empty($criteria['height_mm']) && $asset->height_mm && (float) $asset->height_mm !== (float) $criteria['height_mm']) {
                return false;
            }
            if (!empty($criteria['revision']) && $asset->revision && strcasecmp($asset->revision, $criteria['revision']) !== 0) {
                return false;
            }

            return true;
        })->values();

        $divergences = [];
        if ($matched->isEmpty()) {
            $divergences[] = "Código '{$rawCode}' encontrado, porém há divergência de medidas/revisão com o acervo.";

            return [
                'status' => 'divergente',
                'asset' => null,
                'candidates' => $prioritized,
                'divergences' => $divergences,
                'criteria_used' => $criteria,
            ];
        }

        if ($matched->count() === 1) {
            /** @var MediaAsset $single */
            $single = $matched->first();
            $status = ($single->is_reusable_standard && $single->validated_at) ? 'vinculado' : 'candidato_encontrado';

            return [
                'status' => $status,
                'asset' => $single,
                'candidates' => $matched,
                'divergences' => [],
                'criteria_used' => ['normalized_code' => $normalized, 'matched_id' => $single->id],
            ];
        }

        return [
            'status' => 'aguardando_escolha',
            'asset' => null,
            'candidates' => $matched,
            'divergences' => ["Múltiplas variantes encontradas para '{$rawCode}'. Selecione a referência correta."],
            'criteria_used' => ['normalized_code' => $normalized, 'candidates_count' => $matched->count()],
        ];
    }

    public function bindToEntity(Model $bindable, array $criteria, ?User $actor = null): AssetBinding
    {
        $resolution = $this->resolveSignageCode($criteria, $actor);

        $binding = AssetBinding::updateOrCreate(
            [
                'bindable_type' => $bindable->getMorphClass(),
                'bindable_id' => $bindable->getKey(),
            ],
            [
                'company_id' => $criteria['company_id'],
                'media_asset_id' => $resolution['asset']?->id,
                'requested_code' => $criteria['code'],
                'normalized_code' => self::normalizeCode($criteria['code']),
                'status' => $resolution['status'],
                'match_criteria' => $resolution['criteria_used'],
                'divergence_notes' => implode(' ', $resolution['divergences']) ?: null,
                'resolved_by' => $actor?->id,
                'resolved_at' => $resolution['asset'] ? now() : null,
            ]
        );

        $this->audit->log(
            'asset.bound',
            'drive',
            'bind_item',
            $binding,
            null,
            ['code' => $criteria['code'], 'status' => $resolution['status'], 'media_asset_id' => $resolution['asset']?->id],
            null,
            null,
            $actor
        );

        return $binding;
    }

    private function prioritizeByScope(Collection $candidates, ?int $projectId, ?int $customerId): Collection
    {
        if ($projectId) {
            $byProject = $candidates->where('project_id', $projectId)->values();
            if ($byProject->isNotEmpty()) {
                return $byProject;
            }
        }

        if ($customerId) {
            $byCustomer = $candidates->where('customer_id', $customerId)->values();
            if ($byCustomer->isNotEmpty()) {
                return $byCustomer;
            }
        }

        return $candidates->whereNull('project_id')->whereNull('customer_id')->values()->isNotEmpty()
            ? $candidates->whereNull('project_id')->whereNull('customer_id')->values()
            : $candidates;
    }
}
