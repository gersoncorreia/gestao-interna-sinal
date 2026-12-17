<?php

namespace Database\Seeders;

use App\Models\AssetBinding;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Department;
use App\Models\DriveAllowedFolder;
use App\Models\DriveConnection;
use App\Models\Lead;
use App\Models\MediaAsset;
use App\Models\MediaAssetVersion;
use App\Models\Mockup;
use App\Models\MockupVersion;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Permission;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\ProjectPoint;
use App\Models\ProjectStretch;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\QuoteVersion;
use App\Models\ReferenceAlias;
use App\Models\Role;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderAssignment;
use App\Models\ServiceType;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class V3DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PermissionCatalogSeeder::class);

        // 1. Empresa, Filial e Equipes
        $company = Company::firstOrCreate(
            ['name' => 'SINAL Sinalização Vertical & Comunicação Visual'],
            [
                'trade_name' => 'SINAL (Ambiente Demo)',
                'cnpj' => '00.000.000/0001-00',
                'active' => true,
                'settings' => ['demo_mode' => true],
            ]
        );

        $branch = Branch::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Matriz Operacional'],
            ['uf' => 'AC', 'city' => 'Rio Branco', 'active' => true]
        );

        $teamGestao = Team::firstOrCreate(['company_id' => $company->id, 'name' => 'Diretoria e Gestão'], ['branch_id' => $branch->id]);
        $teamDesign = Team::firstOrCreate(['company_id' => $company->id, 'name' => 'Design e Artes'], ['branch_id' => $branch->id]);
        $teamProd = Team::firstOrCreate(['company_id' => $company->id, 'name' => 'Chão de Fábrica'], ['branch_id' => $branch->id]);

        // Compatibilidade com tabelas legadas
        $deptAdmin = Department::firstOrCreate(['name' => 'Administração']);
        $deptArte = Department::firstOrCreate(['name' => 'Arte']);
        $deptProd = Department::firstOrCreate(['name' => 'Produção']);
        $deptGer = Department::firstOrCreate(['name' => 'Gerência']);

        $profAdmin = Profile::firstOrCreate(['name' => 'Administrador']);
        $profGer = Profile::firstOrCreate(['name' => 'Gerência']);
        $profArte = Profile::firstOrCreate(['name' => 'Arte']);
        $profProd = Profile::firstOrCreate(['name' => 'Produção']);

        $stPlaca = ServiceType::firstOrCreate(['name' => 'Sinalização Vertical'], ['description' => 'Placas rodoviárias e urbanas de regulamentação, advertência e indicação']);
        ServiceType::firstOrCreate(['name' => 'Banner / Lona'], ['description' => 'Impressão em grandes formatos']);
        ServiceType::firstOrCreate(['name' => 'Adesivação / Envelopamento'], ['description' => 'Recorte eletrônico e aplicação']);

        // 2. Os 4 Perfis Padrão (Seção 3.1)
        $roleOwner = Role::updateOrCreate(
            ['company_id' => $company->id, 'slug' => 'proprietario-diretoria'],
            [
                'name' => 'Proprietário / Diretoria',
                'description' => 'Acesso integral à empresa e administração exclusiva de equipe e permissões.',
                'is_owner' => true,
                'is_restricted_technical' => false,
                'is_management_reports' => true,
                'is_system' => true,
            ]
        );

        $roleManager = Role::updateOrCreate(
            ['company_id' => $company->id, 'slug' => 'gerencia'],
            [
                'name' => 'Gerência',
                'description' => 'Fiscaliza operações, filas, qualidade, expedição e consulta TODOS os relatórios (inclusive financeiros). Sem alteração de preços/pagamentos ou admin de equipe.',
                'is_owner' => false,
                'is_restricted_technical' => false,
                'is_management_reports' => true,
                'is_system' => true,
            ]
        );

        $roleDesign = Role::updateOrCreate(
            ['company_id' => $company->id, 'slug' => 'design'],
            [
                'name' => 'Design',
                'description' => 'Acessa exclusivamente Folha de Figuras, Mockups atribuídos e OS sem valores (Seção 110).',
                'is_owner' => false,
                'is_restricted_technical' => true,
                'is_management_reports' => false,
                'is_system' => true,
            ]
        );

        $roleProduction = Role::updateOrCreate(
            ['company_id' => $company->id, 'slug' => 'producao'],
            [
                'name' => 'Produção',
                'description' => 'Acessa exclusivamente Folha de Figuras, Mockups liberados e OS sem valores das tarefas atribuídas (Seção 110).',
                'is_owner' => false,
                'is_restricted_technical' => true,
                'is_management_reports' => false,
                'is_system' => true,
            ]
        );

        $permsByKey = Permission::all()->keyBy('key');

        // Permissões iniciais da Gerência (Seção 3.1 + Seção 110)
        $managerPerms = [
            'command_center.view' => 'company',
            'customers.view_full' => 'company',
            'products.view' => 'company',
            'quotes.view' => 'company',
            'orders.view_commercial' => 'company',
            'orders.view_operational' => 'company',
            'orders.assign' => 'company',
            'projects.view' => 'company',
            'projects.edit' => 'company',
            'drive.view_preview' => 'company',
            'drive.bind_item' => 'company',
            'figure_sheets.view' => 'company',
            'mockups.view' => 'company',
            'service_orders.view' => 'company',
            'service_orders.create' => 'company',
            'service_orders.assign' => 'company',
            'service_orders.inspect' => 'company',
            'reports.operational.view' => 'company',
            'reports.projects.view' => 'company',
            'reports.commercial.view' => 'company',
            'reports.financial.view' => 'company',
            'sensitive_fields.prices' => 'company',
            'sensitive_fields.costs_margins' => 'company',
        ];
        $this->syncRolePerms($roleManager, $managerPerms, $permsByKey);

        // Permissões iniciais do Design (Seção 3.1 + Seção 110)
        $designPerms = [
            'figure_sheets.view' => 'assigned',
            'mockups.view' => 'assigned',
            'mockups.create' => 'assigned',
            'service_orders.view' => 'assigned',
            'drive.view_preview' => 'assigned',
            'drive.bind_item' => 'assigned',
        ];
        $this->syncRolePerms($roleDesign, $designPerms, $permsByKey);

        // Permissões iniciais da Produção (Seção 3.1 + Seção 110)
        $productionPerms = [
            'figure_sheets.view' => 'assigned',
            'mockups.view' => 'assigned',
            'service_orders.view' => 'assigned',
            'service_orders.execute' => 'assigned',
        ];
        $this->syncRolePerms($roleProduction, $productionPerms, $permsByKey);

        // 3. As 5 Contas Individuais Iniciais (Demo)
        $owner = User::updateOrCreate(
            ['email' => 'dono@demo.sinal.local'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'team_id' => $teamGestao->id,
                'name' => 'Proprietário (Demo)',
                'job_title' => 'Proprietário / Diretoria',
                'password' => 'sinal123',
                'department_id' => $deptAdmin->id,
                'profile_id' => $profAdmin->id,
                'active' => true,
                'is_owner' => true,
                'suspended_at' => null,
            ]
        );
        $owner->roles()->sync([$roleOwner->id => ['assigned_by' => $owner->id]]);

        $manager = User::updateOrCreate(
            ['email' => 'gerente@demo.sinal.local'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'team_id' => $teamGestao->id,
                'supervisor_id' => $owner->id,
                'name' => 'Gerente Operacional (Demo)',
                'job_title' => 'Gerente',
                'password' => 'sinal123',
                'department_id' => $deptGer->id,
                'profile_id' => $profGer->id,
                'active' => true,
                'is_owner' => false,
                'suspended_at' => null,
            ]
        );
        $manager->roles()->sync([$roleManager->id => ['assigned_by' => $owner->id]]);

        $designer = User::updateOrCreate(
            ['email' => 'designer@demo.sinal.local'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'team_id' => $teamDesign->id,
                'supervisor_id' => $manager->id,
                'name' => 'Designer de Artes (Demo)',
                'job_title' => 'Designer',
                'password' => 'sinal123',
                'department_id' => $deptArte->id,
                'profile_id' => $profArte->id,
                'active' => true,
                'is_owner' => false,
                'suspended_at' => null,
            ]
        );
        $designer->roles()->sync([$roleDesign->id => ['assigned_by' => $owner->id]]);

        $prod1 = User::updateOrCreate(
            ['email' => 'producao1@demo.sinal.local'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'team_id' => $teamProd->id,
                'supervisor_id' => $manager->id,
                'name' => 'Produção 1 (Demo)',
                'job_title' => 'Operador de Produção',
                'password' => 'sinal123',
                'department_id' => $deptProd->id,
                'profile_id' => $profProd->id,
                'active' => true,
                'is_owner' => false,
                'suspended_at' => null,
            ]
        );
        $prod1->roles()->sync([$roleProduction->id => ['assigned_by' => $owner->id]]);

        $prod2 = User::updateOrCreate(
            ['email' => 'producao2@demo.sinal.local'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'team_id' => $teamProd->id,
                'supervisor_id' => $manager->id,
                'name' => 'Produção 2 (Demo)',
                'job_title' => 'Operador de Produção',
                'password' => 'sinal123',
                'department_id' => $deptProd->id,
                'profile_id' => $profProd->id,
                'active' => true,
                'is_owner' => false,
                'suspended_at' => null,
            ]
        );
        $prod2->roles()->sync([$roleProduction->id => ['assigned_by' => $owner->id]]);

        // 4. Clientes com nomes semelhantes (Teste 1 da Seção 111)
        $cliAlfa = Customer::firstOrCreate(
            ['code' => 'CLI-000001'],
            [
                'company_id' => $company->id,
                'person_type' => 'pj',
                'document' => '11.222.333/0001-01',
                'legal_name' => 'Construtora Alfa Rodovias Ltda',
                'trade_name' => 'Alfa Rodovias',
                'email' => 'obras@alfarodovias.demo',
                'whatsapp' => '(68) 99999-0001',
                'city' => 'Rio Branco',
                'uf' => 'AC',
                'segment' => 'Infraestrutura Rodoviária',
                'classification' => 'A',
                'payment_terms' => '50% entrada + 50% na entrega',
                'seller_id' => $owner->id,
            ]
        );

        $cliAlfaSul = Customer::firstOrCreate(
            ['code' => 'CLI-000002'],
            [
                'company_id' => $company->id,
                'person_type' => 'pj',
                'document' => '22.333.444/0001-02',
                'legal_name' => 'Construtora Alfa Sul Engenharia Ltda',
                'trade_name' => 'Alfa Sul Engenharia',
                'email' => 'compras@alfasul.demo',
                'whatsapp' => '(69) 99999-0002',
                'city' => 'Porto Velho',
                'uf' => 'RO',
                'segment' => 'Obras Viárias',
                'classification' => 'A',
                'payment_terms' => '30 dias boleto',
                'seller_id' => $owner->id,
            ]
        );

        // 5. Conexão Google Drive (Modo Demonstração Local — Seção 108.2)
        $driveConn = DriveConnection::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Google Drive — Acervo SINAL'],
            [
                'status' => 'demo_local',
                'read_only' => true,
                'last_sync_at' => now(),
                'last_sync_status' => 'demo_seeded',
                'configured_by' => $owner->id,
            ]
        );

        $folderLogos = DriveAllowedFolder::firstOrCreate(
            ['drive_connection_id' => $driveConn->id, 'drive_folder_id' => 'demo-folder-logos'],
            ['company_id' => $company->id, 'name' => '01_Logomarcas_Clientes', 'category' => 'logos', 'scope_type' => 'company', 'last_indexed_at' => now()]
        );

        $folderModels = DriveAllowedFolder::firstOrCreate(
            ['drive_connection_id' => $driveConn->id, 'drive_folder_id' => 'demo-folder-sinalizacao'],
            ['company_id' => $company->id, 'name' => '02_Modelos_Sinalizacao_Vertical', 'category' => 'signage_models', 'scope_type' => 'company', 'last_indexed_at' => now()]
        );

        // Logomarcas isoladas por cliente (Teste 1 da Seção 111)
        MediaAsset::firstOrCreate(
            ['company_id' => $company->id, 'drive_file_id' => 'demo-logo-alfa-color'],
            [
                'drive_connection_id' => $driveConn->id,
                'drive_allowed_folder_id' => $folderLogos->id,
                'original_name' => 'LOGO_ALFA_RODOVIAS_COLOR.svg',
                'mime_type' => 'image/svg+xml',
                'extension' => 'svg',
                'asset_kind' => 'print_ready',
                'category' => 'logos',
                'reference_code' => 'LOGO-ALFA-01',
                'normalized_code' => 'LOGO-ALFA-01',
                'description' => 'Logomarca Oficial Alfa Rodovias (Colorida)',
                'customer_id' => $cliAlfa->id,
                'logo_variant' => 'colorida',
                'is_default_logo' => true,
                'availability_status' => 'available',
                'validated_by' => $owner->id,
                'validated_at' => now(),
                'is_reusable_standard' => true,
            ]
        );

        MediaAsset::firstOrCreate(
            ['company_id' => $company->id, 'drive_file_id' => 'demo-logo-alfasul-color'],
            [
                'drive_connection_id' => $driveConn->id,
                'drive_allowed_folder_id' => $folderLogos->id,
                'original_name' => 'LOGO_ALFA_SUL_ENGENHARIA_COLOR.svg',
                'mime_type' => 'image/svg+xml',
                'extension' => 'svg',
                'asset_kind' => 'print_ready',
                'category' => 'logos',
                'reference_code' => 'LOGO-ALFASUL-01',
                'normalized_code' => 'LOGO-ALFASUL-01',
                'description' => 'Logomarca Oficial Alfa Sul Engenharia (Colorida)',
                'customer_id' => $cliAlfaSul->id,
                'logo_variant' => 'colorida',
                'is_default_logo' => true,
                'availability_status' => 'available',
                'validated_by' => $owner->id,
                'validated_at' => now(),
                'is_reusable_standard' => true,
            ]
        );

        // Modelos de Placas de Sinalização Vertical
        $assetR1 = MediaAsset::firstOrCreate(
            ['company_id' => $company->id, 'drive_file_id' => 'demo-sign-r1-800'],
            [
                'drive_connection_id' => $driveConn->id,
                'drive_allowed_folder_id' => $folderModels->id,
                'original_name' => 'R-1_PARADA_OBRIGATORIA_800x800_R1.pdf',
                'mime_type' => 'application/pdf',
                'extension' => 'pdf',
                'asset_kind' => 'print_ready',
                'category' => 'signage_models',
                'reference_code' => 'R-1',
                'normalized_code' => 'R-1',
                'variant' => '800x800mm',
                'revision' => 'R1',
                'description' => 'Parada Obrigatória (Octogonal 800mm)',
                'dimensions_text' => '800 x 800 mm',
                'width_mm' => 800,
                'height_mm' => 800,
                'shape' => 'octagon',
                'availability_status' => 'available',
                'validated_by' => $owner->id,
                'validated_at' => now(),
                'is_reusable_standard' => true,
                'content_hash' => hash('sha256', 'demo-sign-r1-800-v1'),
            ]
        );

        $assetR1Version = MediaAssetVersion::firstOrCreate(
            ['media_asset_id' => $assetR1->id, 'version_label' => 'R1'],
            [
                'drive_revision_id' => 'rev-1',
                'original_name' => $assetR1->original_name,
                'content_hash' => $assetR1->content_hash,
                'is_approved_for_production' => true,
                'approved_by' => $owner->id,
                'approved_at' => now(),
            ]
        );

        $assetR19_600 = MediaAsset::firstOrCreate(
            ['company_id' => $company->id, 'drive_file_id' => 'demo-sign-r19-80km-600'],
            [
                'drive_connection_id' => $driveConn->id,
                'drive_allowed_folder_id' => $folderModels->id,
                'original_name' => 'R-19_80KM_600mm_R0.pdf',
                'mime_type' => 'application/pdf',
                'extension' => 'pdf',
                'asset_kind' => 'print_ready',
                'category' => 'signage_models',
                'reference_code' => 'R-19',
                'normalized_code' => 'R-19',
                'variant' => '80km/h - 600mm',
                'revision' => 'R0',
                'description' => 'Velocidade Máxima Permitida 80 km/h (Circular 600mm)',
                'dimensions_text' => '600 x 600 mm',
                'width_mm' => 600,
                'height_mm' => 600,
                'shape' => 'circle',
                'availability_status' => 'available',
                'validated_by' => $owner->id,
                'validated_at' => now(),
                'is_reusable_standard' => true,
                'content_hash' => hash('sha256', 'demo-sign-r19-600'),
            ]
        );

        $assetR19_800 = MediaAsset::firstOrCreate(
            ['company_id' => $company->id, 'drive_file_id' => 'demo-sign-r19-80km-800'],
            [
                'drive_connection_id' => $driveConn->id,
                'drive_allowed_folder_id' => $folderModels->id,
                'original_name' => 'R-19_80KM_800mm_R0.pdf',
                'mime_type' => 'application/pdf',
                'extension' => 'pdf',
                'asset_kind' => 'print_ready',
                'category' => 'signage_models',
                'reference_code' => 'R-19',
                'normalized_code' => 'R-19',
                'variant' => '80km/h - 800mm',
                'revision' => 'R0',
                'description' => 'Velocidade Máxima Permitida 80 km/h (Circular 800mm)',
                'dimensions_text' => '800 x 800 mm',
                'width_mm' => 800,
                'height_mm' => 800,
                'shape' => 'circle',
                'availability_status' => 'available',
                'validated_by' => $owner->id,
                'validated_at' => now(),
                'is_reusable_standard' => true,
                'content_hash' => hash('sha256', 'demo-sign-r19-800'),
            ]
        );

        MediaAsset::firstOrCreate(
            ['company_id' => $company->id, 'drive_file_id' => 'demo-sign-a18-001'],
            [
                'drive_connection_id' => $driveConn->id,
                'drive_allowed_folder_id' => $folderModels->id,
                'original_name' => '001_A-18_SALIENCIA_LOMBADA_800x800.cdr',
                'mime_type' => 'application/octet-stream',
                'extension' => 'cdr',
                'asset_kind' => 'editable',
                'category' => 'signage_models',
                'reference_code' => '001-A18',
                'normalized_code' => '001-A18',
                'variant' => '800x800mm',
                'revision' => 'R0',
                'description' => 'Saliência ou Lombada (Losango 800x800mm — preserva zeros à esquerda)',
                'dimensions_text' => '800 x 800 mm',
                'width_mm' => 800,
                'height_mm' => 800,
                'shape' => 'diamond',
                'availability_status' => 'available',
                'validated_by' => $owner->id,
                'validated_at' => now(),
                'is_reusable_standard' => true,
            ]
        );

        ReferenceAlias::firstOrCreate(
            ['company_id' => $company->id, 'normalized_alias' => 'R01'],
            [
                'media_asset_id' => $assetR1->id,
                'alias_code' => 'R01',
                'source_type' => 'norm',
                'active' => true,
            ]
        );

        // 6. Catálogo de Produtos
        $catSinal = ProductCategory::firstOrCreate(
            ['company_id' => $company->id, 'slug' => 'sinalizacao-vertical'],
            ['name' => 'Sinalização Vertical', 'segment' => 'Sinalização']
        );
        $catComVis = ProductCategory::firstOrCreate(
            ['company_id' => $company->id, 'slug' => 'comunicacao-visual'],
            ['name' => 'Comunicação Visual', 'segment' => 'Comunicação Visual']
        );

        $prodPlacaAcm = Product::firstOrCreate(
            ['sku' => 'SIN-ACM-001'],
            [
                'company_id' => $company->id,
                'category_id' => $catSinal->id,
                'name' => 'Placa de Sinalização Vertical em ACM 3mm + Película Refletiva GT',
                'segment' => 'Sinalização Vertical',
                'material' => 'ACM 3mm + Película Grau Técnico Prismático',
                'process_type' => 'Impressão UV + Corte Router + Aplicação',
                'pricing_mode' => 'm2',
                'unit' => 'm²',
                'default_width_mm' => 800,
                'default_height_mm' => 800,
                'cost_price' => 185.00,
                'sale_price' => 340.00,
                'min_price' => 260.00,
                'lead_time_days' => 5,
            ]
        );

        $prodImprVinil = Product::firstOrCreate(
            ['sku' => 'SIN-IMP-002'],
            [
                'company_id' => $company->id,
                'category_id' => $catComVis->id,
                'name' => 'Impressão Digital em Vinil Refletivo (Somente Impressão)',
                'segment' => 'Impressão Grandes Formatos',
                'material' => 'Vinil Refletivo',
                'process_type' => 'Impressão Solvente/UV',
                'pricing_mode' => 'm2',
                'unit' => 'm²',
                'cost_price' => 65.00,
                'sale_price' => 135.00,
                'min_price' => 105.00,
                'lead_time_days' => 2,
            ]
        );

        // 7. Leads no CRM
        Lead::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Eng. Marcos — Lote BR-364'],
            [
                'customer_id' => $cliAlfa->id,
                'owner_id' => $owner->id,
                'stage' => 'negociacao',
                'origin' => 'Indicação',
                'company_name' => 'Construtora Alfa Rodovias Ltda',
                'whatsapp' => '(68) 99999-0001',
                'city' => 'Rio Branco',
                'uf' => 'AC',
                'interest' => '120 placas de regulamentação e advertência com implantação em AC e RO',
                'estimated_value' => 48500.00,
                'probability' => 75,
                'next_activity_at' => now()->addDays(1),
                'next_activity_notes' => 'Confirmar revisão R1 da planilha de trechos',
            ]
        );

        // 8. Orçamento Versionado (V1 -> V2) + Pedido Convertido
        $quote = Quote::firstOrCreate(
            ['code' => 'ORC-2026-000001'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'customer_id' => $cliAlfa->id,
                'seller_id' => $owner->id,
                'current_version' => 2,
                'status' => 'converted',
                'valid_until' => now()->addDays(15),
                'payment_condition' => '50% entrada + 50% entrega',
                'delivery_term' => '12 dias úteis',
                'subtotal_amount' => 14200.00,
                'discount_amount' => 400.00,
                'total_amount' => 13800.00,
                'total_cost' => 7600.00,
                'margin_pct' => 44.93,
                'public_token' => Str::random(40),
                'approved_at' => now()->subDay(),
                'approved_by_name' => 'Eng. Marcos (Alfa Rodovias)',
            ]
        );

        if ($quote->items()->count() === 0) {
            QuoteItem::create([
                'quote_id' => $quote->id,
                'version_number' => 2,
                'product_id' => $prodPlacaAcm->id,
                'reference_code' => 'R-1',
                'description' => 'Placa R-1 Parada Obrigatória 800x800mm (Implantação BR-364 AC)',
                'service_scope' => 'sign_with_installation',
                'width_mm' => 800,
                'height_mm' => 800,
                'quantity' => 15,
                'unit' => 'un',
                'material' => 'ACM 3mm + Película GT',
                'unit_cost' => 260.00,
                'unit_price' => 520.00,
                'total_price' => 7800.00,
            ]);
            QuoteItem::create([
                'quote_id' => $quote->id,
                'version_number' => 2,
                'product_id' => $prodImprVinil->id,
                'reference_code' => 'R-19',
                'description' => 'Impressão Vinil Refletivo R-19 80km/h (Somente Impressão RO)',
                'service_scope' => 'printing_only',
                'width_mm' => 600,
                'height_mm' => 600,
                'quantity' => 20,
                'unit' => 'un',
                'material' => 'Vinil Refletivo GT',
                'unit_cost' => 185.00,
                'unit_price' => 320.00,
                'total_price' => 6400.00,
            ]);
            QuoteVersion::create([
                'quote_id' => $quote->id,
                'version_number' => 1,
                'code_version' => 'ORC-2026-000001-V1',
                'snapshot_json' => ['note' => 'Versão inicial antes do desconto de volume'],
                'subtotal_amount' => 14200.00,
                'discount_amount' => 0,
                'total_amount' => 14200.00,
                'created_by' => $owner->id,
                'change_reason' => 'Emissão inicial',
            ]);
            QuoteVersion::create([
                'quote_id' => $quote->id,
                'version_number' => 2,
                'code_version' => 'ORC-2026-000001-V2',
                'snapshot_json' => ['note' => 'Versão aprovada com ajuste comercial'],
                'subtotal_amount' => 14200.00,
                'discount_amount' => 400.00,
                'total_amount' => 13800.00,
                'created_by' => $owner->id,
                'change_reason' => 'Desconto comercial aprovado pelo dono',
            ]);
        }

        $order = Order::firstOrCreate(
            ['code' => 'PV-2026-000001'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'source_quote_id' => $quote->id,
                'customer_id' => $cliAlfa->id,
                'seller_id' => $owner->id,
                'manager_id' => $manager->id,
                'status' => 'in_production',
                'priority' => 'high',
                'requires_down_payment' => true,
                'down_payment_confirmed' => true,
                'requires_artwork_approval' => true,
                'artwork_approved' => true,
                'due_date' => now()->addDays(10),
                'payment_condition' => '50% entrada + 50% entrega',
                'subtotal_amount' => 14200.00,
                'discount_amount' => 400.00,
                'total_amount' => 13800.00,
                'total_cost' => 7600.00,
                'margin_pct' => 44.93,
                'destination_uf' => 'AC',
                'destination_city' => 'Rio Branco / Porto Velho',
                'next_action' => 'Concluir produção lote AC e expedir impressão RO',
                'technical_notes' => 'Conferir película prismática Tipo III conforme memorial.',
                'created_by' => $owner->id,
            ]
        );

        if ($order->items()->count() === 0) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $prodPlacaAcm->id,
                'reference_code' => 'R-1',
                'description' => 'Placa R-1 Parada Obrigatória 800x800mm',
                'service_scope' => 'sign_with_installation',
                'width_mm' => 800,
                'height_mm' => 800,
                'quantity' => 15,
                'unit' => 'un',
                'material' => 'ACM 3mm',
                'film_type' => 'Película Grau Técnico Prismático',
                'unit_cost' => 260.00,
                'unit_price' => 520.00,
                'total_price' => 7800.00,
            ]);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $prodImprVinil->id,
                'reference_code' => 'R-19',
                'description' => 'Impressão Vinil Refletivo R-19 80km/h',
                'service_scope' => 'printing_only',
                'width_mm' => 600,
                'height_mm' => 600,
                'quantity' => 20,
                'unit' => 'un',
                'material' => 'Vinil Refletivo GT',
                'unit_cost' => 185.00,
                'unit_price' => 320.00,
                'total_price' => 6400.00,
            ]);
        }

        // 9. Obra de Sinalização Vertical em 2 UFs (Teste 8 da Seção 111)
        $project = Project::firstOrCreate(
            ['code' => 'OBR-2026-000001'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch->id,
                'customer_id' => $cliAlfa->id,
                'order_id' => $order->id,
                'name' => 'Sinalização Vertical BR-364 — Lote Interestadual AC/RO',
                'contract_number' => 'CT-DNIT-2026-88',
                'current_revision' => 'R1',
                'status' => 'in_production',
                'due_date' => now()->addDays(10),
                'created_by' => $owner->id,
            ]
        );

        $stretchAC = ProjectStretch::firstOrCreate(
            ['project_id' => $project->id, 'uf' => 'AC', 'stretch_name' => 'Trecho Rio Branco - Sena Madureira'],
            ['city' => 'Rio Branco', 'highway_or_road' => 'BR-364']
        );
        $stretchRO = ProjectStretch::firstOrCreate(
            ['project_id' => $project->id, 'uf' => 'RO', 'stretch_name' => 'Trecho Porto Velho - Extrema'],
            ['city' => 'Porto Velho', 'highway_or_road' => 'BR-364']
        );

        $ptAC1 = ProjectPoint::firstOrCreate(
            ['project_stretch_id' => $stretchAC->id, 'point_code' => 'PT-AC-01'],
            ['km_marker' => 'KM 12+400', 'direction' => 'Crescente', 'side' => 'Direito', 'status' => 'pending']
        );
        $ptRO1 = ProjectPoint::firstOrCreate(
            ['project_stretch_id' => $stretchRO->id, 'point_code' => 'PT-RO-01'],
            ['km_marker' => 'KM 88+100', 'direction' => 'Decrescente', 'side' => 'Esquerdo', 'status' => 'produced']
        );

        if ($project->items()->count() === 0) {
            $pi1 = ProjectItem::create([
                'project_id' => $project->id,
                'project_stretch_id' => $stretchAC->id,
                'project_point_id' => $ptAC1->id,
                'reference_code' => 'R-1',
                'variant' => '800x800mm',
                'description' => 'Parada Obrigatória Octogonal',
                'shape' => 'octagon',
                'width_mm' => 800,
                'height_mm' => 800,
                'area_m2' => ProjectItem::calculateAreaM2('octagon', 800, 800),
                'faces' => 1,
                'quantity' => 15,
                'substrate' => 'ACM 3mm',
                'film_type' => 'Película GT Prismática',
                'support_type' => 'Poste galvanizado 2"',
                'service_scope' => 'sign_with_installation',
                'destination_label' => 'AC - Rio Branco (BR-364 KM 12)',
                'due_date' => now()->addDays(10),
                'qty_produced' => 10,
                'qty_inspected' => 8,
            ]);

            AssetBinding::create([
                'company_id' => $company->id,
                'bindable_type' => ProjectItem::class,
                'bindable_id' => $pi1->id,
                'media_asset_id' => $assetR1->id,
                'media_asset_version_id' => $assetR1Version->id,
                'requested_code' => 'R-1',
                'normalized_code' => 'R-1',
                'status' => 'vinculado',
                'resolved_by' => $owner->id,
                'resolved_at' => now(),
            ]);

            $pi2 = ProjectItem::create([
                'project_id' => $project->id,
                'project_stretch_id' => $stretchRO->id,
                'project_point_id' => $ptRO1->id,
                'reference_code' => 'R-19',
                'variant' => '80km/h - 600mm',
                'description' => 'Velocidade Máxima Permitida 80 km/h',
                'shape' => 'circle',
                'width_mm' => 600,
                'height_mm' => 600,
                'area_m2' => ProjectItem::calculateAreaM2('circle', 600, 600),
                'faces' => 1,
                'quantity' => 20,
                'substrate' => 'Vinil Refletivo',
                'film_type' => 'Película GT',
                'service_scope' => 'printing_only',
                'destination_label' => 'RO - Porto Velho (Retirada/Transportadora)',
                'due_date' => now()->addDays(5),
                'qty_produced' => 20,
                'qty_inspected' => 20,
                'qty_dispatched' => 10,
            ]);

            AssetBinding::create([
                'company_id' => $company->id,
                'bindable_type' => ProjectItem::class,
                'bindable_id' => $pi2->id,
                'media_asset_id' => $assetR19_600->id,
                'requested_code' => 'R-19',
                'normalized_code' => 'R-19',
                'status' => 'vinculado',
                'resolved_by' => $owner->id,
                'resolved_at' => now(),
            ]);
        }

        // 10. OS Técnicas sem valores (Isolamento Produção 1 vs Produção 2 — Teste 3 da Seção 107.4)
        $os1 = ServiceOrder::firstOrCreate(
            ['code' => 'OS-2026-000001'],
            [
                'company_id' => $company->id,
                'order_id' => $order->id,
                'project_id' => $project->id,
                'title' => 'Fabricação Placas R-1 (Lote AC — BR-364)',
                'description' => 'Corte octogonal ACM 3mm + aplicação película prismática R-1 800x800mm (15 un).',
                'technical_instructions' => 'Usar gabarito octogonal 800mm. Aplicar película sem bolhas e conferir borda branca.',
                'destination_summary' => 'AC — Rio Branco (BR-364 KM 12+400)',
                'created_by' => $owner->id,
                'service_type_id' => $stPlaca->id,
                'status' => 'Em Produção',
                'priority' => 'high',
                'qr_token' => Str::random(32),
                'due_date' => now()->addDays(6),
            ]
        );

        $os2 = ServiceOrder::firstOrCreate(
            ['code' => 'OS-2026-000002'],
            [
                'company_id' => $company->id,
                'order_id' => $order->id,
                'project_id' => $project->id,
                'title' => 'Impressão Vinil Refletivo R-19 (Lote RO)',
                'description' => 'Somente impressão digital de 20 unidades R-19 80km/h circular 600mm.',
                'technical_instructions' => 'Impressão UV com sangria de 5mm, corte contorno circular 600mm.',
                'destination_summary' => 'RO — Porto Velho (Expedição)',
                'created_by' => $owner->id,
                'service_type_id' => $stPlaca->id,
                'status' => 'Em Produção',
                'priority' => 'normal',
                'qr_token' => Str::random(32),
                'due_date' => now()->addDays(4),
            ]
        );

        // Atribuições exclusivas: OS-1 -> Produção 1 + Designer | OS-2 -> Produção 2
        ServiceOrderAssignment::firstOrCreate(
            ['service_order_id' => $os1->id, 'user_id' => $prod1->id],
            ['role_type' => 'production', 'stage_name' => 'Corte e Aplicação', 'status' => 'in_progress', 'started_at' => now()->subHours(2)]
        );
        ServiceOrderAssignment::firstOrCreate(
            ['service_order_id' => $os1->id, 'user_id' => $designer->id],
            ['role_type' => 'design', 'stage_name' => 'Revisão de Mockup', 'status' => 'done']
        );
        ServiceOrderAssignment::firstOrCreate(
            ['service_order_id' => $os2->id, 'user_id' => $prod2->id],
            ['role_type' => 'production', 'stage_name' => 'Impressão UV', 'status' => 'assigned']
        );

        // Mockup vinculado à OS-1
        $mockup = Mockup::firstOrCreate(
            ['code' => 'ART-2026-000001'],
            [
                'company_id' => $company->id,
                'order_id' => $order->id,
                'project_id' => $project->id,
                'service_order_id' => $os1->id,
                'title' => 'Mockup Técnico — Placa R-1 Parada Obrigatória 800x800mm',
                'status' => 'released_for_production',
                'current_version' => 1,
                'assigned_designer_id' => $designer->id,
                'technical_notes' => 'Dimensão 800x800mm, octogonal, cor vermelho refletivo + legenda branca.',
            ]
        );

        MockupVersion::firstOrCreate(
            ['mockup_id' => $mockup->id, 'version_number' => 1],
            [
                'version_code' => 'ART-2026-000001-V1',
                'media_asset_id' => $assetR1->id,
                'status' => 'released',
                'client_accepted_terms' => true,
                'approved_by_name' => 'Eng. Marcos (Alfa Rodovias)',
                'approved_at' => now()->subDay(),
                'created_by' => $designer->id,
                'notes' => 'Versão liberada para produção sem valores.',
            ]
        );
    }

    private function syncRolePerms(Role $role, array $permsWithScopes, $permsByKey): void
    {
        $syncData = [];
        foreach ($permsWithScopes as $key => $scope) {
            if (isset($permsByKey[$key])) {
                $syncData[$permsByKey[$key]->id] = ['scope' => $scope];
            }
        }
        $role->permissions()->sync($syncData);
    }
}
