<?php

namespace App\Services;

use App\Models\User;

/**
 * Centraliza a arquitetura de navegação Top Bar (6 Pilares) + Barra de Sub-Tabs Contextual,
 * filtrando rigorosamente por permissões efetivas (Seção 110).
 */
class NavigationService
{
    /**
     * Retorna apenas os pilares e sub-tabs permitidos ao usuário autenticado.
     *
     * @return list<array{
     *   key: string,
     *   label: string,
     *   highlight: bool,
     *   active: bool,
     *   default_route: string,
     *   tabs: list<array{label: string, route: string, pattern: string, active: bool}>
     * }>
     */
    public function pillarsForUser(?User $user, ?string $currentRouteName = null): array
    {
        if (!$user) {
            return [];
        }

        $routeName = $currentRouteName ?? request()->route()?->getName() ?? '';

        $rawPillars = [
            [
                'key' => 'overview',
                'label' => 'Visão Geral',
                'highlight' => false,
                'tabs' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard', 'can' => true],
                    ['label' => 'Bancada de Artes', 'route' => 'design.workspace', 'pattern' => 'design.*', 'can' => $user->isRestrictedTechnical() && $user->hasPermission('mockups.create')],
                    ['label' => 'Command Center', 'route' => 'command-center.index', 'pattern' => 'command-center.*', 'can' => $user->hasPermission('command_center.view')],
                    ['label' => 'Relatórios & BI', 'route' => 'reports.index', 'pattern' => 'reports.*', 'can' => $user->hasPermission('reports.financial.view') || $user->hasPermission('reports.operational.view')],
                ],
            ],
            [
                'key' => 'commercial',
                'label' => 'Comercial',
                'highlight' => false,
                'tabs' => [
                    ['label' => 'CRM Kanban', 'route' => 'crm.index', 'pattern' => 'crm.*', 'can' => $user->hasPermission('crm.view')],
                    ['label' => 'Clientes 360°', 'route' => 'customers.index', 'pattern' => 'customers.*', 'can' => $user->hasPermission('customers.view_full')],
                    ['label' => 'Orçamentos', 'route' => 'quotes.index', 'pattern' => 'quotes.*', 'can' => $user->hasPermission('quotes.view')],
                    ['label' => 'Pedidos', 'route' => 'orders.index', 'pattern' => 'orders.*', 'can' => $user->hasPermission('orders.view_operational')],
                    ['label' => 'Catálogo', 'route' => 'catalog.index', 'pattern' => 'catalog.*', 'can' => $user->hasPermission('products.view')],
                ],
            ],
            [
                'key' => 'signage',
                'label' => 'Sinalização',
                'highlight' => false,
                'tabs' => [
                    ['label' => 'Obras & Projetos', 'route' => 'projects.index', 'pattern' => 'projects.*', 'can' => $user->hasPermission('projects.view')],
                    ['label' => 'Acervo & Drive', 'route' => 'media-library.index', 'pattern' => 'media-library.*', 'can' => $user->hasPermission('drive.view_preview')],
                    ['label' => 'Bancada de Artes', 'route' => 'design.workspace', 'pattern' => 'design.*', 'can' => !$user->isRestrictedTechnical() && $user->hasPermission('mockups.view')],
                ],
            ],
            [
                'key' => 'factory',
                'label' => 'Fábrica & Campo',
                'highlight' => false,
                'tabs' => [
                    ['label' => 'PCP & Máquinas', 'route' => 'pcp.index', 'pattern' => 'pcp.*', 'can' => $user->hasPermission('orders.view_operational')],
                    ['label' => 'Estoque & Qualidade', 'route' => 'operations.index', 'pattern' => 'operations.*', 'can' => $user->hasPermission('inventory.view_quantities') || $user->hasPermission('service_orders.inspect') || $user->hasPermission('orders.view_operational')],
                    ['label' => 'Expedição & Campo', 'route' => 'logistics.index', 'pattern' => 'logistics.*', 'can' => $user->hasPermission('orders.view_operational')],
                ],
            ],
            [
                'key' => 'finance_ai',
                'label' => 'Financeiro & IA',
                'highlight' => false,
                'tabs' => [
                    ['label' => 'Financeiro & PIX', 'route' => 'finance.index', 'pattern' => 'finance.*', 'can' => $user->hasPermission('reports.financial.view')],
                    ['label' => 'IA, Automações & Pós-venda', 'route' => 'intelligence.index', 'pattern' => 'intelligence.*', 'can' => $user->hasPermission('reports.operational.view')],
                ],
            ],
            [
                'key' => 'admin',
                'label' => 'Admin',
                'highlight' => true,
                'tabs' => [
                    ['label' => 'Equipe & Permissões', 'route' => 'team-permissions.index', 'pattern' => 'team-permissions.*', 'can' => $user->isOwner()],
                    ['label' => 'Site & Landing Page (CMS)', 'route' => 'admin.site-cms.index', 'pattern' => 'admin.site-cms.*', 'can' => $user->isOwner()],
                ],
            ],
        ];

        $pillars = [];
        foreach ($rawPillars as $pillar) {
            $visibleTabs = [];
            $pillarActive = false;

            foreach ($pillar['tabs'] as $tab) {
                if (!$tab['can']) {
                    continue;
                }
                $isActive = $this->matchesPattern($routeName, $tab['pattern']);
                if ($isActive) {
                    $pillarActive = true;
                }
                $visibleTabs[] = [
                    'label' => $tab['label'],
                    'route' => $tab['route'],
                    'pattern' => $tab['pattern'],
                    'active' => $isActive,
                ];
            }

            if (empty($visibleTabs)) {
                continue;
            }

            // Se estiver em uma OS técnica (/os-tecnica/{id}), mantém "Visão Geral" ativo
            if ($pillar['key'] === 'overview' && str_starts_with($routeName, 'technical.')) {
                $pillarActive = true;
            }

            $pillars[] = [
                'key' => $pillar['key'],
                'label' => $pillar['label'],
                'highlight' => $pillar['highlight'],
                'active' => $pillarActive,
                'default_route' => $visibleTabs[0]['route'],
                'tabs' => $visibleTabs,
            ];
        }

        return $pillars;
    }

    private function matchesPattern(string $routeName, string $pattern): bool
    {
        if ($pattern === $routeName) {
            return true;
        }
        if (str_ends_with($pattern, '.*')) {
            return str_starts_with($routeName, substr($pattern, 0, -1));
        }

        return false;
    }
}
