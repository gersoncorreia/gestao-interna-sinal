<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            // Administração de Equipe e Permissões (exclusivo do Proprietário)
            ['team_permissions', 'manage', 'team_permissions.manage', 'Administrar equipe, perfis e permissões', true, false, false, null],

            // Dashboard / Command Center
            ['command_center', 'view', 'command_center.view', 'Visualizar Command Center Gerencial', false, false, false, null],

            // CRM
            ['crm', 'view', 'crm.view', 'Visualizar CRM e leads', false, false, false, null],
            ['crm', 'create', 'crm.create', 'Criar leads no CRM', false, false, false, 'crm.view'],
            ['crm', 'edit', 'crm.edit', 'Editar e mover leads no CRM', false, false, false, 'crm.view'],

            // Clientes
            ['customers', 'view_full', 'customers.view_full', 'Visualizar cadastro completo de clientes', false, false, false, null],
            ['customers', 'create', 'customers.create', 'Cadastrar clientes', false, false, false, 'customers.view_full'],
            ['customers', 'edit', 'customers.edit', 'Editar clientes e logomarcas', false, false, false, 'customers.view_full'],

            // Catálogo de Produtos
            ['products', 'view', 'products.view', 'Visualizar catálogo de produtos', false, false, false, null],
            ['products', 'manage', 'products.manage', 'Criar e editar produtos do catálogo', false, false, false, 'products.view'],

            // Orçamentos (Comercial / Financeiro)
            ['quotes', 'view', 'quotes.view', 'Visualizar orçamentos e valores', false, false, true, null],
            ['quotes', 'create', 'quotes.create', 'Criar orçamentos e versões', false, false, true, 'quotes.view'],
            ['quotes', 'edit_price', 'quotes.edit_price', 'Alterar preços em orçamentos', true, false, true, 'quotes.view'],
            ['quotes', 'discount', 'quotes.discount', 'Conceder descontos em orçamentos', true, false, true, 'quotes.view'],
            ['quotes', 'approve', 'quotes.approve', 'Aprovar e converter orçamento em pedido', true, false, true, 'quotes.view'],

            // Pedidos
            ['orders', 'view_commercial', 'orders.view_commercial', 'Visualizar pedidos com valores comerciais', false, false, true, null],
            ['orders', 'view_operational', 'orders.view_operational', 'Visualizar pedidos operacionais (filas e prazos)', false, false, false, null],
            ['orders', 'create', 'orders.create', 'Criar pedidos', false, false, false, 'orders.view_operational'],
            ['orders', 'edit', 'orders.edit', 'Editar pedidos e prazos', false, false, false, 'orders.view_operational'],
            ['orders', 'assign', 'orders.assign', 'Atribuir e redistribuir tarefas de pedidos', false, false, false, 'orders.view_operational'],
            ['orders', 'release_production', 'orders.release_production', 'Autorizar / liberar início da produção', true, false, false, 'orders.view_operational'],
            ['orders', 'authorize_urgency', 'orders.authorize_urgency', 'Autorizar urgência em pedido', true, false, false, 'orders.view_operational'],

            // Sinalização Vertical / Obras e Projetos
            ['projects', 'view', 'projects.view', 'Visualizar obras e projetos de sinalização', false, false, false, null],
            ['projects', 'create', 'projects.create', 'Criar obras e importar planilhas de projeto', false, false, false, 'projects.view'],
            ['projects', 'edit', 'projects.edit', 'Editar trechos, pontos e conferência de projeto', false, false, false, 'projects.view'],

            // Acervo & Google Drive (Seção 108)
            ['drive', 'view_preview', 'drive.view_preview', 'Ver prévias do acervo de referências', false, false, false, null],
            ['drive', 'bind_item', 'drive.bind_item', 'Vincular referência por código a um item', false, false, false, 'drive.view_preview'],
            ['drive', 'validate_standard', 'drive.validate_standard', 'Validar vínculo como padrão reutilizável', true, false, false, 'drive.bind_item'],
            ['drive', 'approve_technical', 'drive.approve_technical', 'Aprovar arquivo tecnicamente para produção', true, false, false, 'drive.view_preview'],
            ['drive', 'download_original', 'drive.download_original', 'Baixar arquivo original do acervo', true, false, false, 'drive.view_preview'],
            ['drive', 'open_origin', 'drive.open_origin', 'Abrir pasta/arquivo original no Google Drive', true, false, false, 'drive.view_preview'],
            ['drive_admin', 'manage_connection', 'drive.manage_connection', 'Administrar conexão OAuth e pastas do Google Drive', true, false, false, null],

            // 3 Documentos Técnicos Fechados (Seção 110.2)
            ['figure_sheets', 'view', 'figure_sheets.view', 'Consultar Folha de Figuras (sem valores)', false, false, false, null],
            ['mockups', 'view', 'mockups.view', 'Consultar Mockups (sem valores)', false, false, false, null],
            ['mockups', 'create', 'mockups.create', 'Criar e enviar versões de Mockup', false, false, false, 'mockups.view'],
            ['mockups', 'approve_technical', 'mockups.approve_technical', 'Aprovar e liberar Mockup para produção', true, false, false, 'mockups.view'],
            ['service_orders', 'view', 'service_orders.view', 'Consultar Ordem de Serviço (OS) sem valores', false, false, false, null],
            ['service_orders', 'create', 'service_orders.create', 'Criar OS técnica', false, false, false, 'service_orders.view'],
            ['service_orders', 'assign', 'service_orders.assign', 'Atribuir responsáveis na OS', false, false, false, 'service_orders.view'],
            ['service_orders', 'execute', 'service_orders.execute', 'Iniciar, pausar, concluir e apontar OS', false, false, false, 'service_orders.view'],
            ['service_orders', 'inspect', 'service_orders.inspect', 'Registrar inspeção e devolver retrabalho', false, false, false, 'service_orders.view'],

            // Estoque (preparação para exceções individuais, ex: Teste 4 da Seção 107.4)
            ['inventory', 'view_quantities', 'inventory.view_quantities', 'Consultar quantidades físicas de estoque (sem custos)', false, false, false, null],
            ['inventory', 'move', 'inventory.move', 'Movimentar e ajustar estoque', true, false, false, 'inventory.view_quantities'],

            // Financeiro (Ações críticas separadas da consulta a relatórios)
            ['financial', 'confirm_payment', 'financial.confirm_payment', 'Confirmar e registrar pagamentos', true, false, true, null],
            ['financial', 'refund', 'financial.refund', 'Conceder estornos financeiros', true, false, true, null],

            // Relatórios (Seção 110: Diretoria e Gerência consultam TODOS)
            ['reports', 'operational', 'reports.operational.view', 'Consultar relatórios operacionais e industriais', false, false, false, null],
            ['reports', 'projects', 'reports.projects.view', 'Consultar relatórios de obras e sinalização por UF', false, false, false, null],
            ['reports', 'commercial', 'reports.commercial.view', 'Consultar relatórios comerciais e conversão', false, false, true, null],
            ['reports', 'financial', 'reports.financial.view', 'Consultar relatórios financeiros, custos, margens e DRE', false, false, true, null],
            ['reports', 'export', 'reports.export', 'Exportar relatórios (CSV/XLSX/PDF)', false, false, true, 'reports.operational.view'],

            // Campos sensíveis independentes
            ['sensitive_fields', 'prices', 'sensitive_fields.prices', 'Visualizar preços de venda e totais monetários', false, true, true, null],
            ['sensitive_fields', 'costs_margins', 'sensitive_fields.costs_margins', 'Visualizar custos e margens de contribuição', false, true, true, null],
        ];

        foreach ($catalog as [$module, $action, $key, $label, $isCritical, $isSensitive, $isFinancial, $requiresKey]) {
            Permission::updateOrCreate(
                ['key' => $key],
                [
                    'module' => $module,
                    'action' => $action,
                    'label' => $label,
                    'is_critical' => $isCritical,
                    'is_sensitive_field' => $isSensitive,
                    'is_financial' => $isFinancial,
                    'requires_key' => $requiresKey,
                ]
            );
        }
    }
}
