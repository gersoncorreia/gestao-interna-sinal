<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AuthorizationService
{
    public const SCOPE_RANK = [
        'none' => 0,
        'assigned' => 1,
        'team' => 2,
        'branch' => 3,
        'company' => 4,
    ];

    /**
     * Módulos absolutamente proibidos para perfis técnicos restritos (Seção 110: Design e Produção).
     */
    public const RESTRICTED_TECHNICAL_FORBIDDEN_MODULES = [
        'quotes',
        'crm',
        'financial',
        'reports',
        'team_permissions',
        'drive_admin',
        'sensitive_fields',
        'command_center',
    ];

    /**
     * Chaves de permissão absolutamente proibidas para perfis técnicos restritos (Seção 110).
     */
    public const RESTRICTED_TECHNICAL_FORBIDDEN_KEYS = [
        'customers.view_full',
        'orders.view_commercial',
        'orders.edit_price',
        'drive.open_origin',
        'drive.download_original',
        'drive.manage_connection',
        'documents.commercial_export',
    ];

    public function isRestrictedTechnical(User $user): bool
    {
        if ($user->isOwner()) {
            return false;
        }

        return $this->getActiveRoles($user)->contains(fn (Role $r) => (bool) $r->is_restricted_technical);
    }

    public function isManagementReports(User $user): bool
    {
        if ($user->isOwner()) {
            return true;
        }

        return $this->getActiveRoles($user)->contains(fn (Role $r) => (bool) $r->is_management_reports);
    }

    public function canViewFinancialData(User $user): bool
    {
        if (!$user->isActiveAccount()) {
            return false;
        }
        if ($user->isOwner()) {
            return true;
        }
        if ($this->isRestrictedTechnical($user)) {
            return false;
        }

        return $this->can($user, 'reports.financial.view') || $this->can($user, 'sensitive_fields.prices');
    }

    public function can(User $user, string $permissionKey, ?string $minimumScope = null): bool
    {
        if (!$user->isActiveAccount()) {
            return false;
        }

        $scope = $this->effectiveScope($user, $permissionKey);
        if ($scope === 'none') {
            return false;
        }

        if ($minimumScope === null) {
            return true;
        }

        return (self::SCOPE_RANK[$scope] ?? 0) >= (self::SCOPE_RANK[$minimumScope] ?? 0);
    }

    public function effectiveScope(User $user, string $permissionKey): string
    {
        if (!$user->isActiveAccount()) {
            return 'none';
        }

        $map = $this->getEffectivePermissionMap($user);

        return $map[$permissionKey]['scope'] ?? 'none';
    }

    /**
     * Retorna o mapa completo de permissões efetivas do usuário com origem (para enforcement e prévia "Ver como usuário").
     *
     * @return array<string, array{scope: string, source: string, locked_by_section_110: bool}>
     */
    public function getEffectivePermissionMap(User $user): array
    {
        if (!$user->isActiveAccount()) {
            return [];
        }

        $cacheKey = $this->cacheKey($user->id);

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($user) {
            $allPermissions = Permission::all()->keyBy('key');
            $roles = $this->getActiveRoles($user);
            $overrides = $user->permissionOverrides()->with('permission')->get()->keyBy(fn ($o) => $o->permission?->key);

            $isOwner = $user->isOwner();
            $isRestrictedTech = !$isOwner && $roles->contains(fn (Role $r) => (bool) $r->is_restricted_technical);
            $isMgmtReports = !$isOwner && $roles->contains(fn (Role $r) => (bool) $r->is_management_reports);

            $result = [];

            foreach ($allPermissions as $key => $permission) {
                // 1. Proprietário tem acesso integral
                if ($isOwner) {
                    $result[$key] = [
                        'scope' => 'company',
                        'source' => 'Titular / Proprietário',
                        'locked_by_section_110' => false,
                    ];
                    continue;
                }

                // 2. Administração de equipe e permissões é EXCLUSIVA do proprietário (Seção 3.1)
                if ($permission->module === 'team_permissions') {
                    $result[$key] = [
                        'scope' => 'none',
                        'source' => 'Exclusivo do Proprietário',
                        'locked_by_section_110' => true,
                    ];
                    continue;
                }

                // 3. Proibições absolutas da Seção 110 para Design e Produção prevalecem sobre perfis e exceções
                if ($isRestrictedTech && $this->isForbiddenForRestrictedTechnical($permission)) {
                    $result[$key] = [
                        'scope' => 'none',
                        'source' => 'Bloqueio fixo (Seção 110 — Design/Produção)',
                        'locked_by_section_110' => true,
                    ];
                    continue;
                }

                // 4. Regra da Seção 110: Gerência consulta todos os relatórios (inclusive financeiros)
                $inheritedScope = 'none';
                $inheritedSource = 'Sem permissão';

                if ($isMgmtReports && ($permission->module === 'reports' || $key === 'command_center.view' || $key === 'sensitive_fields.prices')) {
                    $inheritedScope = 'company';
                    $inheritedSource = 'Gerência (Seção 110 — Consulta total a relatórios)';
                }

                // 5. União de alcances dos perfis ativos
                foreach ($roles as $role) {
                    $rolePerm = $role->permissions->firstWhere('id', $permission->id);
                    if ($rolePerm) {
                        $roleScope = $rolePerm->pivot->scope ?? 'none';
                        if ((self::SCOPE_RANK[$roleScope] ?? 0) > (self::SCOPE_RANK[$inheritedScope] ?? 0)) {
                            $inheritedScope = $roleScope;
                            $inheritedSource = 'Perfil: ' . $role->name;
                        }
                    }
                }

                // 6. Exceção individual (deny > allow > inherit)
                $override = $overrides->get($key);
                if ($override && $override->effect === 'deny') {
                    $result[$key] = [
                        'scope' => 'none',
                        'source' => 'Bloqueio individual',
                        'locked_by_section_110' => false,
                    ];
                    continue;
                }

                if ($override && $override->effect === 'allow') {
                    $overrideScope = $override->scope ?: 'company';
                    $result[$key] = [
                        'scope' => $overrideScope,
                        'source' => 'Exceção individual (Permitir)',
                        'locked_by_section_110' => false,
                    ];
                    continue;
                }

                $result[$key] = [
                    'scope' => $inheritedScope,
                    'source' => $inheritedSource,
                    'locked_by_section_110' => false,
                ];
            }

            return $result;
        });
    }

    /**
     * Valida se uma combinação de perfis viola a Seção 110 (incompatibilidade de Design/Produção com comercial/financeiro/gerência).
     */
    public function validateRoleCombination(array $roleIds): void
    {
        if (empty($roleIds)) {
            return;
        }

        $roles = Role::with('permissions')->whereIn('id', $roleIds)->whereNull('archived_at')->get();

        $hasOwnerRole = $roles->contains(fn (Role $r) => (bool) $r->is_owner);
        if ($hasOwnerRole) {
            throw new InvalidArgumentException('O privilégio de Proprietário/Titular não pode ser atribuído via perfil comum.');
        }

        $hasRestrictedTech = $roles->contains(fn (Role $r) => (bool) $r->is_restricted_technical);
        if (!$hasRestrictedTech) {
            return;
        }

        foreach ($roles as $role) {
            if ($role->is_restricted_technical) {
                continue;
            }
            if ($role->is_management_reports) {
                throw new InvalidArgumentException(
                    "Combinação bloqueada pela Seção 110: o perfil '{$role->name}' (Gerência/Relatórios) é incompatível com perfis restritos de Design ou Produção. Retire o perfil técnico antes de promover."
                );
            }
            $hasForbiddenPerm = $role->permissions->contains(fn (Permission $p) => $this->isForbiddenForRestrictedTechnical($p));
            if ($hasForbiddenPerm) {
                throw new InvalidArgumentException(
                    "Combinação bloqueada pela Seção 110: o perfil '{$role->name}' possui acessos comerciais/financeiros/relatórios incompatíveis com Design ou Produção."
                );
            }
        }
    }

    /**
     * Valida dependências de permissão (ex: editar exige visualizar no mesmo alcance ou superior).
     *
     * @param array<string, string> $permissionScopes [permission_key => scope]
     * @return list<string> Lista de mensagens de conflito
     */
    public function validateDependencies(array $permissionScopes): array
    {
        $conflicts = [];
        $permissions = Permission::whereNotNull('requires_key')->get();

        foreach ($permissions as $perm) {
            $scope = $permissionScopes[$perm->key] ?? 'none';
            if ($scope === 'none') {
                continue;
            }
            $reqScope = $permissionScopes[$perm->requires_key] ?? 'none';
            if ((self::SCOPE_RANK[$reqScope] ?? 0) < (self::SCOPE_RANK[$scope] ?? 0)) {
                $conflicts[] = "A ação '{$perm->label}' ({$scope}) exige '{$perm->requires_key}' com alcance igual ou superior.";
            }
        }

        return $conflicts;
    }

    /**
     * Impede bloqueio/suspensão do último proprietário ativo da empresa.
     */
    public function ensureNotLastActiveOwner(User $user): void
    {
        if (!$user->is_owner) {
            return;
        }

        $otherActiveOwners = User::where('company_id', $user->company_id)
            ->where('id', '!=', $user->id)
            ->where('is_owner', true)
            ->where('active', true)
            ->whereNull('suspended_at')
            ->count();

        if ($otherActiveOwners === 0) {
            throw new InvalidArgumentException('Operação bloqueada: não é permitido suspender, excluir ou remover o último Proprietário ativo da empresa.');
        }
    }

    public function invalidateUserCache(int $userId): void
    {
        Cache::forget($this->cacheKey($userId));
    }

    public function invalidateRoleUsersCache(Role $role): void
    {
        $userIds = $role->users()->pluck('users.id');
        foreach ($userIds as $userId) {
            $this->invalidateUserCache((int) $userId);
        }
    }

    public function terminateUserSessions(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();
        }
        $this->invalidateUserCache($user->id);
    }

    public function isForbiddenForRestrictedTechnical(Permission $permission): bool
    {
        if ($permission->is_financial || $permission->is_sensitive_field) {
            return true;
        }
        if (in_array($permission->module, self::RESTRICTED_TECHNICAL_FORBIDDEN_MODULES, true)) {
            return true;
        }
        if (in_array($permission->key, self::RESTRICTED_TECHNICAL_FORBIDDEN_KEYS, true)) {
            return true;
        }

        return false;
    }

    private function getActiveRoles(User $user): Collection
    {
        return $user->activeRoles()->with('permissions')->get();
    }

    private function cacheKey(int $userId): string
    {
        return "sinal_rbac_v3_user_{$userId}";
    }
}
