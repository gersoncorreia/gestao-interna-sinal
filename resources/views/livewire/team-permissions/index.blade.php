<div class="space-y-6">
    <!-- Cabeçalho -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Administração Exclusiva do Proprietário</span>
            <h1 class="text-2xl font-black text-[var(--text-main)]">Equipe e Permissões</h1>
            <p class="text-sm text-[var(--text-muted)]">Gerencie pessoas, perfis, alcances, exceções individuais, prévia de acesso, auditoria e integração Google Drive.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button wire:click="openCreateUser" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                + Nova Pessoa
            </button>
            <button wire:click="openCreateRole" class="px-4 py-2 rounded-lg bg-[var(--bg-card)] border border-[var(--border-main)] text-[var(--text-main)] text-sm font-semibold hover:border-primary transition">
                + Novo Perfil Vazio
            </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="p-3 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="p-3 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-400 text-sm">{{ session('error') }}</div>
    @endif

    <!-- Abas -->
    <div class="flex flex-wrap gap-2 border-b border-[var(--border-main)] pb-2">
        @foreach ([
            'pessoas' => 'Pessoas',
            'perfis' => 'Perfis',
            'permissoes' => 'Permissões & Exceções',
            'previa' => 'Prévia de Acesso (Ver como usuário)',
            'historico' => 'Histórico / Auditoria',
            'integracoes' => 'Integrações → Google Drive',
        ] as $key => $label)
            <button wire:click="setTab('{{ $key }}')"
                class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ $activeTab === $key ? 'bg-primary text-white' : 'bg-[var(--bg-card)] text-[var(--text-muted)] hover:text-[var(--text-main)]' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- ABA 1: PESSOAS -->
    @if ($activeTab === 'pessoas')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[var(--border-main)] text-xs uppercase text-[var(--text-muted)]">
                    <tr>
                        <th class="p-4">Colaborador</th>
                        <th class="p-4">Função / Equipe</th>
                        <th class="p-4">Perfis Ativos</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @foreach ($users as $u)
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-[var(--text-main)] flex items-center gap-2">
                                    {{ $u->name }}
                                    @if ($u->is_owner)
                                        <span class="px-2 py-0.5 text-[10px] rounded bg-amber-500/20 text-amber-400 font-bold uppercase">Titular Protegido</span>
                                    @endif
                                </div>
                                <div class="text-xs text-[var(--text-muted)]">{{ $u->email }}</div>
                            </td>
                            <td class="p-4">
                                <div class="text-[var(--text-main)]">{{ $u->job_title ?: '—' }}</div>
                                <div class="text-xs text-[var(--text-muted)]">{{ $u->team?->name ?: 'Sem equipe' }}</div>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($u->roles as $r)
                                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $r->is_restricted_technical ? 'bg-sky-500/15 text-sky-400' : 'bg-primary/15 text-primary' }}">
                                            {{ $r->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="p-4">
                                @if ($u->isActiveAccount())
                                    <span class="px-2 py-1 rounded text-xs bg-emerald-500/15 text-emerald-400 font-semibold">Ativo</span>
                                @else
                                    <span class="px-2 py-1 rounded text-xs bg-rose-500/15 text-rose-400 font-semibold">Suspenso</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <button wire:click="openEditUser({{ $u->id }})" class="text-xs font-semibold text-primary hover:underline">Editar</button>
                                @if (!$u->is_owner)
                                    @if ($u->isActiveAccount())
                                        <button wire:click="prepareSuspendUser({{ $u->id }})" class="text-xs font-semibold text-rose-400 hover:underline">Suspender</button>
                                    @else
                                        <button wire:click="reactivateUser({{ $u->id }})" class="text-xs font-semibold text-emerald-400 hover:underline">Reativar</button>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- ABA 2: PERFIS -->
    @if ($activeTab === 'perfis')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($roles as $role)
                <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 flex flex-col justify-between gap-4 {{ $role->archived_at ? 'opacity-60' : '' }}">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-lg text-[var(--text-main)]">{{ $role->name }}</h3>
                            <span class="text-xs px-2 py-0.5 rounded bg-[var(--bg-main)] text-[var(--text-muted)]">{{ $role->users_count }} pessoa(s)</span>
                        </div>
                        <p class="text-xs text-[var(--text-muted)] mt-1">{{ $role->description ?: 'Perfil configurável.' }}</p>
                        <div class="flex flex-wrap gap-1 mt-3">
                            @if ($role->is_owner)
                                <span class="text-[10px] px-2 py-0.5 rounded bg-amber-500/20 text-amber-400 font-bold uppercase">Titular Protegido</span>
                            @endif
                            @if ($role->is_restricted_technical)
                                <span class="text-[10px] px-2 py-0.5 rounded bg-rose-500/15 text-rose-400 font-bold uppercase">Seção 110: Sem Preços / 3 Docs</span>
                            @endif
                            @if ($role->is_management_reports)
                                <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-400 font-bold uppercase">Seção 110: Todos os Relatórios</span>
                            @endif
                            @if ($role->archived_at)
                                <span class="text-[10px] px-2 py-0.5 rounded bg-zinc-500/20 text-zinc-400 font-bold uppercase">Arquivado</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 pt-3 border-t border-[var(--border-main)]">
                        @if (!$role->is_owner && !$role->archived_at)
                            <button wire:click="selectRole({{ $role->id }}); setTab('permissoes')" class="text-xs font-semibold text-primary hover:underline">Configurar Matriz</button>
                            <button wire:click="duplicateRole({{ $role->id }})" class="text-xs font-semibold text-[var(--text-muted)] hover:text-[var(--text-main)]">Duplicar</button>
                            @if (!$role->is_system)
                                <button wire:click="archiveRole({{ $role->id }})" class="text-xs font-semibold text-rose-400 hover:underline">Arquivar</button>
                            @endif
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- ABA 3: PERMISSÕES & EXCEÇÕES -->
    @if ($activeTab === 'permissoes')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Matriz do Perfil -->
            <div class="lg:col-span-2 bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-[var(--text-main)]">Matriz de Permissões por Perfil</h3>
                        @if ($selectedRole)
                            <p class="text-xs text-[var(--text-muted)]">
                                Impacto imediato: <strong>{{ $selectedRole->users_count }}</strong> pessoa(s) vinculada(s) a <strong>{{ $selectedRole->name }}</strong>.
                            </p>
                        @endif
                    </div>
                    <select wire:change="selectRole($event.target.value)" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-sm px-3 py-2 text-[var(--text-main)]">
                        @foreach ($roles->where('is_owner', false)->whereNull('archived_at') as $r)
                            <option value="{{ $r->id }}" @selected($selectedRoleId === $r->id)>{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>

                @error('roleMatrix')
                    <div class="p-3 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-400 text-xs">{{ $message }}</div>
                @enderror

                @if ($selectedRole)
                    @if ($selectedRole->is_restricted_technical)
                        <div class="p-3 rounded-lg bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs">
                            <strong>Regra Fixa (Seção 110):</strong> Perfis técnicos restritos (Design e Produção) nunca podem acessar preços, valores monetários, orçamentos ou relatórios.
                        </div>
                    @endif

                    <div class="space-y-4 max-h-[560px] overflow-y-auto pr-1">
                        @foreach ($permissionsByModule as $module => $perms)
                            <div class="border border-[var(--border-main)] rounded-lg p-3">
                                <div class="text-xs font-black uppercase tracking-wider text-primary mb-2">{{ strtoupper($module) }}</div>
                                <div class="space-y-2">
                                    @foreach ($perms as $perm)
                                        @php
                                            $locked110 = $selectedRole->is_restricted_technical && app(\App\Services\AuthorizationService::class)->isForbiddenForRestrictedTechnical($perm);
                                        @endphp
                                        <div class="flex items-center justify-between gap-2 text-xs py-1 border-b border-[var(--border-main)]/50 last:border-0">
                                            <div>
                                                <span class="font-medium text-[var(--text-main)]">{{ $perm->label }}</span>
                                                @if ($perm->is_critical)
                                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-400 text-[10px]">Crítica</span>
                                                @endif
                                                @if ($locked110)
                                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-rose-500/20 text-rose-400 text-[10px]">Bloqueio Fixo 110</span>
                                                @endif
                                            </div>
                                            <select wire:model="roleMatrix.{{ $perm->id }}" @disabled($locked110 || $perm->module === 'team_permissions')
                                                class="rounded bg-[var(--bg-main)] border border-[var(--border-main)] px-2 py-1 text-xs text-[var(--text-main)] disabled:opacity-40">
                                                <option value="none">Nenhum</option>
                                                <option value="assigned">Atribuídos</option>
                                                <option value="team">Equipe</option>
                                                <option value="branch">Filial</option>
                                                <option value="company">Empresa</option>
                                            </select>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-3 flex justify-end">
                        <button wire:click="saveRoleMatrix" class="px-5 py-2 rounded-lg bg-primary text-white text-sm font-bold hover:opacity-90">
                            Salvar Matriz do Perfil
                        </button>
                    </div>
                @endif
            </div>

            <!-- Exceções Individuais -->
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4">
                <h3 class="font-bold text-[var(--text-main)]">Exceções Individuais</h3>
                <p class="text-xs text-[var(--text-muted)]">Substitua ou bloqueie permissões pontualmente para uma pessoa (ex: liberar consulta física de estoque apenas para Produção 1).</p>

                <select wire:change="loadUserOverrides($event.target.value)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-sm px-3 py-2 text-[var(--text-main)]">
                    @foreach ($users->where('is_owner', false) as $u)
                        <option value="{{ $u->id }}" @selected($selectedOverrideUserId === $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>

                <div class="space-y-2 max-h-[500px] overflow-y-auto pr-1">
                    @foreach ($permissionsByModule->flatten() as $perm)
                        @if ($perm->module !== 'team_permissions')
                            <div class="p-2 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] space-y-1.5">
                                <div class="text-xs font-semibold text-[var(--text-main)]">{{ $perm->label }}</div>
                                <div class="flex items-center gap-2">
                                    <select wire:model="overrideEffects.{{ $perm->id }}.effect" class="rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1 text-xs text-[var(--text-main)]">
                                        <option value="inherit">Herdar</option>
                                        <option value="allow">Permitir</option>
                                        <option value="deny">Bloquear</option>
                                    </select>
                                    <select wire:model="overrideEffects.{{ $perm->id }}.scope" class="rounded bg-[var(--bg-card)] border border-[var(--border-main)] px-2 py-1 text-xs text-[var(--text-main)]">
                                        <option value="assigned">Atribuídos</option>
                                        <option value="team">Equipe</option>
                                        <option value="branch">Filial</option>
                                        <option value="company">Empresa</option>
                                    </select>
                                    <button wire:click="saveUserOverride({{ $perm->id }})" class="ml-auto px-2 py-1 rounded bg-primary/20 text-primary text-xs font-bold hover:bg-primary hover:text-white transition">
                                        Aplicar
                                    </button>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- ABA 4: PRÉVIA DE ACESSO (VER COMO USUÁRIO) -->
    @if ($activeTab === 'previa')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-[var(--text-main)]">Prévia de Acesso (Somente Leitura)</h3>
                    <p class="text-xs text-[var(--text-muted)]">Veja exatamente quais menus, documentos e ações o usuário selecionado enxerga, sem entrar na conta dele.</p>
                </div>
                <select wire:model.live="previewUserId" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-sm px-3 py-2 text-[var(--text-main)]">
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->job_title ?: $u->email }})</option>
                    @endforeach
                </select>
            </div>

            @if ($previewUser)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)]">
                        <div class="text-xs text-[var(--text-muted)] uppercase">Documentos Permitidos</div>
                        @if ($previewUser->isRestrictedTechnical())
                            <div class="mt-2 space-y-1 text-xs text-sky-400 font-semibold">
                                <div>✓ Folha de Figuras (sem valores)</div>
                                <div>✓ Mockups (sem valores)</div>
                                <div>✓ OS Técnica (sem valores)</div>
                                <div class="text-rose-400 pt-1">✕ Preços, Orçamentos, Relatórios e Drive bloqueados (Seção 110)</div>
                            </div>
                        @else
                            <div class="mt-2 space-y-1 text-xs text-emerald-400 font-semibold">
                                <div>✓ Todos os Relatórios (inclusive financeiros)</div>
                                <div>✓ Orçamentos e Pedidos com valores</div>
                                <div>✓ Documentos Técnicos e Operacionais</div>
                            </div>
                        @endif
                    </div>

                    <div class="md:col-span-2 p-4 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] max-h-[420px] overflow-y-auto overflow-x-auto">
                        <div class="text-xs font-bold uppercase text-[var(--text-muted)] mb-2">Permissões Efetivas e Origem</div>
                        <table class="w-full text-xs">
                            <tbody class="divide-y divide-[var(--border-main)]">
                                @foreach ($previewMap as $permKey => $info)
                                    <tr>
                                        <td class="py-1.5 font-mono text-[var(--text-main)]">{{ $permKey }}</td>
                                        <td class="py-1.5">
                                            <span class="px-2 py-0.5 rounded font-semibold {{ $info['scope'] === 'none' ? 'bg-rose-500/15 text-rose-400' : 'bg-emerald-500/15 text-emerald-400' }}">
                                                {{ $info['scope'] }}
                                            </span>
                                        </td>
                                        <td class="py-1.5 text-[var(--text-muted)]">{{ $info['source'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- ABA 5: HISTÓRICO / AUDITORIA -->
    @if ($activeTab === 'historico')
        <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[var(--border-main)] uppercase text-[var(--text-muted)]">
                    <tr>
                        <th class="p-3">Data / Hora</th>
                        <th class="p-3">Autor</th>
                        <th class="p-3">Evento / Módulo</th>
                        <th class="p-3">IP / Dispositivo</th>
                        <th class="p-3">Detalhes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-main)]">
                    @forelse ($auditLogs as $log)
                        <tr>
                            <td class="p-3 text-[var(--text-muted)] whitespace-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="p-3 font-semibold text-[var(--text-main)]">{{ $log->user?->name ?? 'Sistema' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded bg-primary/15 text-primary font-mono">{{ $log->event }}</span>
                                <span class="text-[var(--text-muted)] ml-1">{{ $log->module }}</span>
                            </td>
                            <td class="p-3 text-[var(--text-muted)]">{{ $log->ip_address ?: '—' }} ({{ $log->device ?: 'web' }})</td>
                            <td class="p-3 font-mono text-[11px] text-[var(--text-muted)] max-w-md truncate">{{ json_encode($log->new_values, JSON_UNESCAPED_UNICODE) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-[var(--text-muted)]">Nenhum evento registrado ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <!-- ABA 6: INTEGRAÇÕES -> GOOGLE DRIVE (SEÇÃO 108.2) -->
    @if ($activeTab === 'integracoes')
        <div class="space-y-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-lg text-[var(--text-main)]">Integração Oficial — Google Drive (Somente Leitura)</h3>
                        <p class="text-xs text-[var(--text-muted)]">
                            Conector OAuth 2.0 com escopo mínimo <code>drive.readonly</code>. Nunca indexa o Drive inteiro; apenas pastas autorizadas abaixo.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($driveConnection)
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                                {{ $driveConnection->status === 'connected' ? 'bg-emerald-500/15 text-emerald-400' : ($driveConnection->status === 'demo_local' ? 'bg-amber-500/15 text-amber-400' : 'bg-rose-500/15 text-rose-400') }}">
                                Status: {{ $driveConnection->status === 'demo_local' ? 'Modo Demo Local (OAuth pendente)' : $driveConnection->status }}
                            </span>
                        @endif
                        <button wire:click="syncDriveNow" class="px-3 py-1.5 rounded-lg bg-primary text-white text-xs font-bold">Sincronizar Agora</button>
                        <button wire:click="togglePauseDrive" class="px-3 py-1.5 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] text-xs font-semibold text-[var(--text-main)]">Pausar / Retomar</button>
                        <button wire:click="disconnectDrive" class="px-3 py-1.5 rounded-lg bg-rose-500/15 text-rose-400 text-xs font-bold">Desconectar</button>
                    </div>
                </div>

                @if (!$hasOAuthConfigured)
                    <div class="p-4 rounded-lg bg-amber-500/10 border border-amber-500/30 text-xs text-amber-200 space-y-1">
                        <div class="font-bold">Credenciais OAuth do Google Drive ainda não configuradas no <code>.env</code></div>
                        <p>Para conectar pastas reais sem torná-las públicas, defina <code>GOOGLE_DRIVE_CLIENT_ID</code>, <code>GOOGLE_DRIVE_CLIENT_SECRET</code> e <code>GOOGLE_DRIVE_REDIRECT_URI</code> no servidor. Enquanto isso, o sistema opera claramente identificado em <strong>Modo de Demonstração Local</strong>.</p>
                        <p class="text-[var(--text-muted)]">Lembrete (Seção 110.3): permissões diretas preexistentes no Google Drive precisam ser verificadas separadamente pelo administrador; a aplicação não altera compartilhamentos do Drive.</p>
                    </div>
                @endif

                <!-- Adicionar Pasta Autorizada -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 pt-2">
                    <input wire:model="newFolderDriveId" type="text" placeholder="ID da pasta no Google Drive" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    <input wire:model="newFolderName" type="text" placeholder="Nome amigável da pasta" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                    <select wire:model="newFolderCategory" class="rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-xs text-[var(--text-main)]">
                        <option value="logos">Logomarcas</option>
                        <option value="signage_models">Modelos de Sinalização</option>
                        <option value="project_arts">Artes de Projetos</option>
                        <option value="other">Outro</option>
                    </select>
                    <button wire:click="addAllowedFolder" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">+ Autorizar Pasta</button>
                </div>

                <!-- Lista de Pastas Autorizadas -->
                @if ($driveConnection && $driveConnection->folders->count())
                    <div class="border border-[var(--border-main)] rounded-lg overflow-hidden">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[var(--bg-main)] text-[var(--text-muted)] uppercase">
                                <tr>
                                    <th class="p-3">Pasta</th>
                                    <th class="p-3">ID no Drive</th>
                                    <th class="p-3">Classificação</th>
                                    <th class="p-3">Última Indexação</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--border-main)]">
                                @foreach ($driveConnection->folders as $folder)
                                    <tr>
                                        <td class="p-3 font-semibold text-[var(--text-main)]">{{ $folder->name }}</td>
                                        <td class="p-3 font-mono text-[var(--text-muted)]">{{ $folder->drive_folder_id }}</td>
                                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-primary/15 text-primary font-semibold">{{ $folder->category }}</span></td>
                                        <td class="p-3 text-[var(--text-muted)]">{{ $folder->last_indexed_at?->format('d/m/Y H:i') ?? 'Pendente' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- MODAL CRIAR/EDITAR PESSOA -->
    @if ($showUserModal)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-lg w-full p-6 space-y-4">
                <h3 class="font-bold text-lg text-[var(--text-main)]">{{ $editingUserId ? 'Editar Pessoa' : 'Nova Pessoa / Convite' }}</h3>
                <div class="space-y-3">
                    <input wire:model="userName" type="text" placeholder="Nome completo" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="userEmail" type="email" placeholder="E-mail individual" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="userJobTitle" type="text" placeholder="Função (ex: Operador, Designer, Estoquista)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <input wire:model="userPassword" type="password" placeholder="{{ $editingUserId ? 'Nova senha (opcional)' : 'Senha inicial (mín. 6 caracteres)' }}" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">

                    <div>
                        <label class="text-xs font-bold text-[var(--text-muted)] uppercase block mb-1">Perfis Associados (múltiplos permitidos, respeitando Seção 110)</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($roles->where('is_owner', false)->whereNull('archived_at') as $r)
                                <label class="flex items-center gap-2 text-xs text-[var(--text-main)] p-2 rounded bg-[var(--bg-main)] border border-[var(--border-main)]">
                                    <input type="checkbox" wire:model="userRoleIds" value="{{ $r->id }}">
                                    <span>{{ $r->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('userRoleIds') <p class="text-xs text-rose-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button wire:click="$set('showUserModal', false)" class="px-4 py-2 rounded-lg text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="saveUser" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Salvar</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL CRIAR PERFIL VAZIO -->
    @if ($showRoleModal)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-md w-full p-6 space-y-4">
                <h3 class="font-bold text-lg text-[var(--text-main)]">Novo Perfil (Começa Vazio)</h3>
                <div class="space-y-3">
                    <input wire:model="roleName" type="text" placeholder="Nome do perfil (ex: Estoque, Implantação)" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                    <textarea wire:model="roleDescription" rows="2" placeholder="Descrição da responsabilidade" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]"></textarea>
                    <label class="flex items-center gap-2 text-xs text-[var(--text-main)]">
                        <input type="checkbox" wire:model="roleIsRestrictedTech">
                        <span>Aplicar bloqueio fixo técnico (Seção 110 — sem preços/orçamentos/relatórios)</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('showRoleModal', false)" class="px-4 py-2 rounded-lg text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="saveRole" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold">Criar Perfil Vazio</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL SUSPENDER COM REDISTRIBUIÇÃO -->
    @if ($showSuspendModal)
        <div class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
            <div class="bg-[var(--bg-card)] border border-[var(--border-main)] rounded-xl max-w-md w-full p-6 space-y-4">
                <h3 class="font-bold text-lg text-rose-400">Suspender Usuário e Redistribuir Fila</h3>
                <p class="text-xs text-[var(--text-muted)]">
                    Este colaborador possui <strong>{{ $openTasksCount }}</strong> tarefa(s) em aberto. A sessão será encerrada imediatamente e o histórico de autoria será preservado.
                </p>
                <div>
                    <label class="text-xs font-bold text-[var(--text-muted)] block mb-1">Redistribuir tarefas abertas para:</label>
                    <select wire:model="redistributeToUserId" class="w-full rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] px-3 py-2 text-sm text-[var(--text-main)]">
                        @foreach ($users->where('active', true)->where('id', '!=', $suspendingUserId) as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->job_title ?: 'Ativo' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('showSuspendModal', false)" class="px-4 py-2 rounded-lg text-xs text-[var(--text-muted)]">Cancelar</button>
                    <button wire:click="confirmSuspendUser" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-xs font-bold">Confirmar Suspensão</button>
                </div>
            </div>
        </div>
    @endif
</div>
