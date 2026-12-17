<?php

namespace App\Livewire\TeamPermissions;

use App\Models\AuditLog;
use App\Models\DriveAllowedFolder;
use App\Models\DriveConnection;
use App\Models\Permission;
use App\Models\Role;
use App\Models\ServiceOrderAssignment;
use App\Models\Team;
use App\Models\User;
use App\Models\UserInvitation;
use App\Models\UserPermissionOverride;
use App\Services\AuditService;
use App\Services\AuthorizationService;
use App\Services\GoogleDriveService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $activeTab = 'pessoas'; // pessoas, perfis, permissoes, previa, historico, integracoes

    // Formulário Pessoa / Convite
    public bool $showUserModal = false;
    #[Locked]
    public ?int $editingUserId = null;
    public string $userName = '';
    public string $userEmail = '';
    public string $userJobTitle = '';
    public string $userPassword = '';
    public ?int $userTeamId = null;
    public ?int $userSupervisorId = null;
    public array $userRoleIds = [];

    // Modal Suspensão com Redistribuição (Seção 3.3)
    public bool $showSuspendModal = false;
    #[Locked]
    public ?int $suspendingUserId = null;
    public ?int $redistributeToUserId = null;
    public int $openTasksCount = 0;

    // Formulário Perfil
    public bool $showRoleModal = false;
    #[Locked]
    public ?int $editingRoleId = null;
    public string $roleName = '';
    public string $roleDescription = '';
    public bool $roleIsRestrictedTech = false;
    public bool $roleIsManagementReports = false;

    // Matriz de Permissões
    public ?int $selectedRoleId = null;
    public array $roleMatrix = []; // [permission_id => scope]
    public ?int $selectedOverrideUserId = null;
    public array $overrideEffects = []; // [permission_id => ['effect' => ..., 'scope' => ...]]

    // Prévia de Acesso ("Ver como usuário")
    public ?int $previewUserId = null;

    // Integração Google Drive
    public string $newFolderDriveId = '';
    public string $newFolderName = '';
    public string $newFolderCategory = 'signage_models';

    public function mount(): void
    {
        $user = Auth::user();
        if (!$user || !$user->isOwner()) {
            abort(403, 'Acesso exclusivo do Proprietário / Titular.');
        }

        $firstRole = Role::where('company_id', $user->company_id)->where('is_owner', false)->active()->first();
        if ($firstRole) {
            $this->selectRole($firstRole->id);
        }

        $firstMember = User::where('company_id', $user->company_id)->where('is_owner', false)->first();
        if ($firstMember) {
            $this->selectedOverrideUserId = $firstMember->id;
            $this->previewUserId = $firstMember->id;
            $this->loadUserOverrides($firstMember->id);
        }
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetErrorBag();
    }

    // ==================== PESSOAS ====================

    public function openCreateUser(): void
    {
        $this->reset(['editingUserId', 'userName', 'userEmail', 'userJobTitle', 'userPassword', 'userTeamId', 'userSupervisorId', 'userRoleIds']);
        $this->showUserModal = true;
    }

    public function openEditUser(int $userId): void
    {
        $target = User::where('company_id', Auth::user()->company_id)->with('roles')->findOrFail($userId);
        $this->editingUserId = $target->id;
        $this->userName = $target->name;
        $this->userEmail = $target->email;
        $this->userJobTitle = (string) $target->job_title;
        $this->userPassword = '';
        $this->userTeamId = $target->team_id;
        $this->userSupervisorId = $target->supervisor_id;
        $this->userRoleIds = $target->roles->pluck('id')->map(fn ($id) => (int) $id)->all();
        $this->showUserModal = true;
    }

    public function saveUser(AuthorizationService $authz, AuditService $audit): void
    {
        $owner = Auth::user();
        $rules = [
            'userName' => 'required|string|min:2|max:120',
            'userEmail' => 'required|email|unique:users,email,' . ($this->editingUserId ?? 'NULL'),
            'userJobTitle' => 'nullable|string|max:100',
            'userRoleIds' => 'array',
        ];
        if (!$this->editingUserId) {
            $rules['userPassword'] = 'required|string|min:6';
        }
        $this->validate($rules);

        try {
            $target = $this->editingUserId ? User::where('company_id', $owner->company_id)->findOrFail($this->editingUserId) : null;

            if (!$target || !$target->is_owner) {
                $authz->validateRoleCombination($this->userRoleIds);
            }

            DB::transaction(function () use ($owner, $target, $authz, $audit) {
                if ($target) {
                    $old = ['name' => $target->name, 'roles' => $target->roles()->pluck('roles.id')->all()];
                    $data = [
                        'name' => $this->userName,
                        'email' => $this->userEmail,
                        'job_title' => $this->userJobTitle ?: null,
                        'team_id' => $this->userTeamId ?: null,
                        'supervisor_id' => $this->userSupervisorId ?: null,
                    ];
                    if ($this->userPassword !== '') {
                        $data['password'] = $this->userPassword;
                    }
                    $target->update($data);

                    if (!$target->is_owner) {
                        $sync = [];
                        foreach ($this->userRoleIds as $rid) {
                            $sync[(int) $rid] = ['assigned_by' => $owner->id];
                        }
                        $target->roles()->sync($sync);
                    }

                    $authz->invalidateUserCache($target->id);
                    $audit->log('user.updated', 'team_permissions', 'edit_user', $target, $old, ['name' => $target->name, 'roles' => $this->userRoleIds], $target->id);
                } else {
                    $created = User::create([
                        'company_id' => $owner->company_id,
                        'branch_id' => $owner->branch_id,
                        'team_id' => $this->userTeamId ?: null,
                        'supervisor_id' => $this->userSupervisorId ?: $owner->id,
                        'name' => $this->userName,
                        'email' => $this->userEmail,
                        'job_title' => $this->userJobTitle ?: null,
                        'password' => $this->userPassword,
                        'active' => true,
                        'is_owner' => false,
                    ]);

                    $sync = [];
                    foreach ($this->userRoleIds as $rid) {
                        $sync[(int) $rid] = ['assigned_by' => $owner->id];
                    }
                    $created->roles()->sync($sync);

                    UserInvitation::create([
                        'company_id' => $owner->company_id,
                        'branch_id' => $owner->branch_id,
                        'email' => $created->email,
                        'name' => $created->name,
                        'job_title' => $created->job_title,
                        'role_ids' => $this->userRoleIds,
                        'token' => Str::random(48),
                        'invited_by' => $owner->id,
                        'expires_at' => now()->addDays(7),
                        'accepted_at' => now(),
                    ]);

                    $audit->log('user.created', 'team_permissions', 'create_user', $created, null, ['email' => $created->email, 'roles' => $this->userRoleIds], $created->id);
                }
            });

            $this->showUserModal = false;
            session()->flash('success', 'Usuário salvo e permissões atualizadas imediatamente.');
        } catch (InvalidArgumentException $e) {
            $this->addError('userRoleIds', $e->getMessage());
        }
    }

    public function prepareSuspendUser(int $userId, AuthorizationService $authz): void
    {
        $target = User::where('company_id', Auth::user()->company_id)->findOrFail($userId);

        try {
            $authz->ensureNotLastActiveOwner($target);
        } catch (InvalidArgumentException $e) {
            session()->flash('error', $e->getMessage());

            return;
        }

        $this->suspendingUserId = $target->id;
        $this->redistributeToUserId = Auth::id();
        $this->openTasksCount = ServiceOrderAssignment::where('user_id', $target->id)
            ->whereIn('status', ['assigned', 'in_progress', 'paused', 'issue'])
            ->count();
        $this->showSuspendModal = true;
    }

    public function confirmSuspendUser(AuthorizationService $authz, AuditService $audit): void
    {
        $owner = Auth::user();
        $target = User::where('company_id', $owner->company_id)->findOrFail($this->suspendingUserId);

        try {
            $authz->ensureNotLastActiveOwner($target);
        } catch (InvalidArgumentException $e) {
            session()->flash('error', $e->getMessage());
            $this->showSuspendModal = false;

            return;
        }

        $delegateId = $this->redistributeToUserId ?: $owner->id;

        DB::transaction(function () use ($target, $delegateId, $authz, $audit) {
            if ($this->openTasksCount > 0) {
                ServiceOrderAssignment::where('user_id', $target->id)
                    ->whereIn('status', ['assigned', 'in_progress', 'paused', 'issue'])
                    ->update(['user_id' => $delegateId]);
            }

            $target->update([
                'active' => false,
                'suspended_at' => now(),
            ]);

            $authz->terminateUserSessions($target);

            $audit->log(
                'user.suspended',
                'team_permissions',
                'suspend_user',
                $target,
                ['active' => true],
                ['active' => false, 'redistributed_tasks' => $this->openTasksCount, 'redistributed_to' => $delegateId],
                $target->id
            );
        });

        $this->showSuspendModal = false;
        session()->flash('success', "Usuário {$target->name} suspenso, sessões encerradas e tarefas redistribuídas.");
    }

    public function reactivateUser(int $userId, AuthorizationService $authz, AuditService $audit): void
    {
        $target = User::where('company_id', Auth::user()->company_id)->findOrFail($userId);
        $target->update(['active' => true, 'suspended_at' => null]);
        $authz->invalidateUserCache($target->id);
        $audit->log('user.reactivated', 'team_permissions', 'reactivate_user', $target, ['active' => false], ['active' => true], $target->id);
        session()->flash('success', "Usuário {$target->name} reativado.");
    }

    // ==================== PERFIS ====================

    public function openCreateRole(): void
    {
        $this->reset(['editingRoleId', 'roleName', 'roleDescription', 'roleIsRestrictedTech', 'roleIsManagementReports']);
        $this->showRoleModal = true;
    }

    public function saveRole(AuditService $audit): void
    {
        $this->validate([
            'roleName' => 'required|string|min:2|max:80',
            'roleDescription' => 'nullable|string|max:255',
        ]);

        $owner = Auth::user();

        if ($this->editingRoleId) {
            $role = Role::where('company_id', $owner->company_id)->where('is_owner', false)->findOrFail($this->editingRoleId);
            $old = $role->only(['name', 'description']);
            $role->update([
                'name' => $this->roleName,
                'description' => $this->roleDescription,
            ]);
            $audit->log('role.updated', 'team_permissions', 'edit_role', $role, $old, $role->only(['name', 'description']), null, $role->id);
        } else {
            // Seção 3.3 e Teste 1: Perfil novo começa SEM permissões!
            $role = Role::create([
                'company_id' => $owner->company_id,
                'name' => $this->roleName,
                'slug' => Str::slug($this->roleName) . '-' . Str::lower(Str::random(4)),
                'description' => $this->roleDescription,
                'is_owner' => false,
                'is_restricted_technical' => $this->roleIsRestrictedTech,
                'is_management_reports' => $this->roleIsManagementReports,
                'is_system' => false,
            ]);
            $audit->log('role.created', 'team_permissions', 'create_role', $role, null, ['name' => $role->name, 'permissions_count' => 0], null, $role->id);
            $this->selectRole($role->id);
        }

        $this->showRoleModal = false;
        session()->flash('success', 'Perfil criado vazio (sem permissões automáticas). Configure a matriz na aba Permissões.');
    }

    public function duplicateRole(int $roleId, AuditService $audit): void
    {
        $owner = Auth::user();
        $source = Role::where('company_id', $owner->company_id)->with('permissions')->findOrFail($roleId);
        if ($source->is_owner) {
            session()->flash('error', 'Não é permitido duplicar o privilégio de Proprietário/Titular.');

            return;
        }

        $copy = Role::create([
            'company_id' => $owner->company_id,
            'name' => $source->name . ' (Cópia)',
            'slug' => Str::slug($source->name) . '-copy-' . Str::lower(Str::random(4)),
            'description' => $source->description,
            'is_owner' => false,
            'is_restricted_technical' => $source->is_restricted_technical,
            'is_management_reports' => $source->is_management_reports,
            'is_system' => false,
        ]);

        $sync = [];
        foreach ($source->permissions as $p) {
            $sync[$p->id] = ['scope' => $p->pivot->scope];
        }
        $copy->permissions()->sync($sync);

        $audit->log('role.duplicated', 'team_permissions', 'duplicate_role', $copy, null, ['from_role_id' => $source->id], null, $copy->id);
        session()->flash('success', "Perfil '{$copy->name}' duplicado.");
    }

    public function archiveRole(int $roleId, AuthorizationService $authz, AuditService $audit): void
    {
        $role = Role::where('company_id', Auth::user()->company_id)->findOrFail($roleId);
        if ($role->is_owner || $role->is_system) {
            session()->flash('error', 'Perfis protegidos do sistema/proprietário não podem ser arquivados.');

            return;
        }
        $role->update(['archived_at' => now()]);
        $authz->invalidateRoleUsersCache($role);
        $audit->log('role.archived', 'team_permissions', 'archive_role', $role, null, ['archived_at' => now()->toDateTimeString()], null, $role->id);
        session()->flash('success', "Perfil '{$role->name}' arquivado.");
    }

    // ==================== PERMISSÕES & EXCEÇÕES ====================

    public function selectRole(int $roleId): void
    {
        $role = Role::where('company_id', Auth::user()->company_id)->with('permissions')->findOrFail($roleId);
        $this->selectedRoleId = $role->id;
        $this->roleMatrix = [];

        foreach (Permission::all() as $perm) {
            $attached = $role->permissions->firstWhere('id', $perm->id);
            $this->roleMatrix[$perm->id] = $attached ? $attached->pivot->scope : 'none';
        }
    }

    public function saveRoleMatrix(AuthorizationService $authz, AuditService $audit): void
    {
        if (!$this->selectedRoleId) {
            return;
        }

        $role = Role::where('company_id', Auth::user()->company_id)->where('is_owner', false)->findOrFail($this->selectedRoleId);
        $permissions = Permission::all()->keyBy('id');

        $scopesByKey = [];
        $sync = [];
        foreach ($this->roleMatrix as $permId => $scope) {
            $perm = $permissions->get((int) $permId);
            if (!$perm) {
                continue;
            }
            if ($role->is_restricted_technical && $authz->isForbiddenForRestrictedTechnical($perm)) {
                $scope = 'none';
            }
            $scopesByKey[$perm->key] = $scope;
            if ($scope !== 'none') {
                $sync[$perm->id] = ['scope' => $scope];
            }
        }

        $conflicts = $authz->validateDependencies($scopesByKey);
        if (!empty($conflicts)) {
            $this->addError('roleMatrix', implode(' ', $conflicts));

            return;
        }

        $old = $role->permissions()->pluck('role_permissions.scope', 'permissions.key')->all();
        $role->permissions()->sync($sync);
        $authz->invalidateRoleUsersCache($role);

        $affectedCount = $role->users()->count();
        $audit->log('role.permissions_updated', 'team_permissions', 'update_matrix', $role, $old, $scopesByKey, null, $role->id);

        session()->flash('success', "Matriz do perfil '{$role->name}' salva ({$affectedCount} usuário(s) atualizado(s) imediatamente).");
    }

    public function loadUserOverrides(int $userId): void
    {
        $this->selectedOverrideUserId = $userId;
        $user = User::where('company_id', Auth::user()->company_id)->with('permissionOverrides')->findOrFail($userId);
        $overrides = $user->permissionOverrides->keyBy('permission_id');

        $this->overrideEffects = [];
        foreach (Permission::all() as $perm) {
            $ov = $overrides->get($perm->id);
            $this->overrideEffects[$perm->id] = [
                'effect' => $ov ? $ov->effect : 'inherit',
                'scope' => $ov?->scope ?: 'company',
            ];
        }
    }

    public function saveUserOverride(int $permissionId, AuthorizationService $authz, AuditService $audit): void
    {
        if (!$this->selectedOverrideUserId) {
            return;
        }
        $target = User::where('company_id', Auth::user()->company_id)->findOrFail($this->selectedOverrideUserId);
        $perm = Permission::findOrFail($permissionId);

        $data = $this->overrideEffects[$permissionId] ?? ['effect' => 'inherit', 'scope' => 'company'];
        $effect = $data['effect'];
        $scope = $data['scope'] ?: 'company';

        if ($effect === 'allow' && $authz->isRestrictedTechnical($target) && $authz->isForbiddenForRestrictedTechnical($perm)) {
            session()->flash('error', "Bloqueado pela Seção 110: '{$perm->label}' não pode ser concedida a perfis de Design ou Produção.");
            $this->loadUserOverrides($target->id);

            return;
        }

        if ($effect === 'inherit') {
            UserPermissionOverride::where('user_id', $target->id)->where('permission_id', $perm->id)->delete();
        } else {
            UserPermissionOverride::updateOrCreate(
                ['user_id' => $target->id, 'permission_id' => $perm->id],
                ['effect' => $effect, 'scope' => $effect === 'allow' ? $scope : null, 'updated_by' => Auth::id()]
            );
        }

        $authz->invalidateUserCache($target->id);
        $audit->log('user.override_updated', 'team_permissions', 'override', $target, null, ['permission' => $perm->key, 'effect' => $effect, 'scope' => $scope], $target->id);
        session()->flash('success', "Exceção de '{$perm->label}' atualizada para {$target->name}.");
    }

    // ==================== GOOGLE DRIVE (SEÇÃO 108.2) ====================

    public function addAllowedFolder(AuditService $audit): void
    {
        $this->validate([
            'newFolderDriveId' => 'required|string|max:120',
            'newFolderName' => 'required|string|max:120',
            'newFolderCategory' => 'required|in:logos,signage_models,project_arts,other',
        ]);

        $companyId = Auth::user()->company_id;
        $conn = DriveConnection::firstOrCreate(
            ['company_id' => $companyId],
            ['name' => 'Google Drive — Acervo SINAL', 'status' => 'demo_local', 'read_only' => true, 'configured_by' => Auth::id()]
        );

        $folder = DriveAllowedFolder::updateOrCreate(
            ['drive_connection_id' => $conn->id, 'drive_folder_id' => trim($this->newFolderDriveId)],
            [
                'company_id' => $companyId,
                'name' => trim($this->newFolderName),
                'category' => $this->newFolderCategory,
                'scope_type' => 'company',
                'active' => true,
            ]
        );

        $audit->log('drive.folder_added', 'drive_admin', 'add_folder', $folder, null, $folder->only(['drive_folder_id', 'name', 'category']));
        $this->reset(['newFolderDriveId', 'newFolderName']);
        session()->flash('success', "Pasta '{$folder->name}' adicionada à lista de pastas autorizadas.");
    }

    public function syncDriveNow(GoogleDriveService $driveService): void
    {
        $conn = DriveConnection::where('company_id', Auth::user()->company_id)->first();
        if (!$conn) {
            return;
        }
        $res = $driveService->syncAllowedFolders($conn, Auth::user());
        session()->flash('success', $res['message']);
    }

    public function togglePauseDrive(AuditService $audit): void
    {
        $conn = DriveConnection::where('company_id', Auth::user()->company_id)->first();
        if (!$conn) {
            return;
        }
        $newStatus = $conn->status === 'paused' ? 'demo_local' : 'paused';
        $conn->update(['status' => $newStatus]);
        $audit->log('drive.status_toggled', 'drive_admin', 'pause', $conn, null, ['status' => $newStatus]);
        session()->flash('success', $newStatus === 'paused' ? 'Sincronização pausada.' : 'Sincronização retomada.');
    }

    public function disconnectDrive(GoogleDriveService $driveService): void
    {
        $conn = DriveConnection::where('company_id', Auth::user()->company_id)->first();
        if (!$conn) {
            return;
        }
        $driveService->disconnect($conn, Auth::user());
        session()->flash('success', 'Integração desconectada e originais marcados como indisponíveis (histórico e versões aprovadas preservados).');
    }

    public function render(AuthorizationService $authz, GoogleDriveService $driveService)
    {
        $companyId = Auth::user()->company_id;
        $users = User::where('company_id', $companyId)->with(['roles', 'team', 'supervisor'])->orderByDesc('is_owner')->orderBy('name')->get();
        $roles = Role::where('company_id', $companyId)->withCount('users')->orderByDesc('is_owner')->orderBy('name')->get();
        $teams = Team::where('company_id', $companyId)->get();
        $permissionsByModule = Permission::orderBy('module')->orderBy('id')->get()->groupBy('module');

        $selectedRole = $this->selectedRoleId ? $roles->firstWhere('id', $this->selectedRoleId) : null;
        $previewUser = $this->previewUserId ? $users->firstWhere('id', $this->previewUserId) : null;
        $previewMap = $previewUser ? $authz->getEffectivePermissionMap($previewUser) : [];
        $auditLogs = AuditLog::where('company_id', $companyId)->with('user')->latest('created_at')->limit(50)->get();
        $driveConnection = DriveConnection::where('company_id', $companyId)->with('folders')->first();

        return view('livewire.team-permissions.index', [
            'users' => $users,
            'roles' => $roles,
            'teams' => $teams,
            'permissionsByModule' => $permissionsByModule,
            'selectedRole' => $selectedRole,
            'previewUser' => $previewUser,
            'previewMap' => $previewMap,
            'auditLogs' => $auditLogs,
            'driveConnection' => $driveConnection,
            'hasOAuthConfigured' => $driveService->hasOAuthCredentialsConfigured(),
        ]);
    }
}
