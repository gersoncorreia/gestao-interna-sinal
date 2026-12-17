<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Mockup;
use App\Models\Permission;
use App\Models\Profile;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class SinalUsersSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        if (! $company) {
            return;
        }

        $branch = Branch::where('company_id', $company->id)->first();
        $teamGestao = Team::firstOrCreate(['company_id' => $company->id, 'name' => 'Diretoria e Gestão'], ['branch_id' => $branch?->id]);
        $teamComercial = Team::firstOrCreate(['company_id' => $company->id, 'name' => 'Comercial e Vendas'], ['branch_id' => $branch?->id]);
        $teamDesign = Team::firstOrCreate(['company_id' => $company->id, 'name' => 'Design e Artes'], ['branch_id' => $branch?->id]);

        $deptAdmin = Department::firstOrCreate(['name' => 'Administração']);
        $deptGer = Department::firstOrCreate(['name' => 'Gerência']);
        $deptVendas = Department::firstOrCreate(['name' => 'Comercial']);
        $deptArte = Department::firstOrCreate(['name' => 'Arte']);

        $profAdmin = Profile::firstOrCreate(['name' => 'Administrador']);
        $profGer = Profile::firstOrCreate(['name' => 'Gerência']);
        $profVendas = Profile::firstOrCreate(['name' => 'Comercial']);
        $profArte = Profile::firstOrCreate(['name' => 'Arte']);

        $roleOwner = Role::where('company_id', $company->id)->where('slug', 'proprietario-diretoria')->firstOrFail();
        $roleManager = Role::where('company_id', $company->id)->where('slug', 'gerencia')->firstOrFail();
        $roleDesign = Role::where('company_id', $company->id)->where('slug', 'design')->firstOrFail();

        // Perfil Comercial / Vendas para vendas@sinalac.com.br
        $roleSales = Role::updateOrCreate(
            ['company_id' => $company->id, 'slug' => 'comercial-vendas'],
            [
                'name' => 'Comercial / Vendas',
                'description' => 'Atendimento comercial, CRM, clientes, catálogo, orçamentos, pedidos e acompanhamento de obras.',
                'is_owner' => false,
                'is_restricted_technical' => false,
                'is_management_reports' => false,
                'is_system' => true,
            ]
        );

        $permsByKey = Permission::all()->keyBy('key');
        $salesPerms = [
            'command_center.view' => 'company',
            'crm.view' => 'company',
            'crm.create' => 'company',
            'crm.edit' => 'company',
            'customers.view_full' => 'company',
            'customers.create' => 'company',
            'customers.edit' => 'company',
            'products.view' => 'company',
            'quotes.view' => 'company',
            'quotes.create' => 'company',
            'quotes.edit' => 'company',
            'quotes.send' => 'company',
            'quotes.convert' => 'company',
            'orders.view_commercial' => 'company',
            'orders.view_operational' => 'company',
            'orders.create' => 'company',
            'projects.view' => 'company',
            'projects.create' => 'company',
            'projects.edit' => 'company',
            'drive.view_preview' => 'company',
            'figure_sheets.view' => 'company',
            'mockups.view' => 'company',
            'reports.commercial.view' => 'company',
            'sensitive_fields.prices' => 'company',
        ];

        $syncData = [];
        foreach ($salesPerms as $key => $scope) {
            if (isset($permsByKey[$key])) {
                $syncData[$permsByKey[$key]->id] = ['scope' => $scope];
            }
        }
        $roleSales->permissions()->sync($syncData);

        $defaultPassword = 'Sinal#2025#';

        // 1. Administração (Dono / Acesso Integral)
        $admin = User::updateOrCreate(
            ['email' => 'administracao@sinalac.com.br'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch?->id,
                'team_id' => $teamGestao->id,
                'department_id' => $deptAdmin->id,
                'profile_id' => $profAdmin->id,
                'name' => 'Administração SINAL',
                'job_title' => 'Diretoria Administrativa',
                'password' => $defaultPassword,
                'active' => true,
                'is_owner' => true,
                'suspended_at' => null,
            ]
        );
        $admin->roles()->sync([$roleOwner->id]);

        // 2. Gerência (Operações + Todos os Relatórios)
        $gerencia = User::updateOrCreate(
            ['email' => 'gerencia@sinalac.com.br'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch?->id,
                'team_id' => $teamGestao->id,
                'department_id' => $deptGer->id,
                'profile_id' => $profGer->id,
                'name' => 'Gerência SINAL',
                'job_title' => 'Gerência Geral',
                'password' => $defaultPassword,
                'active' => true,
                'is_owner' => false,
                'suspended_at' => null,
            ]
        );
        $gerencia->roles()->sync([$roleManager->id]);

        // 3. Comercial / Vendas
        $vendas = User::updateOrCreate(
            ['email' => 'vendas@sinalac.com.br'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch?->id,
                'team_id' => $teamComercial->id,
                'department_id' => $deptVendas->id,
                'profile_id' => $profVendas->id,
                'name' => 'Vendas SINAL',
                'job_title' => 'Consultor Comercial',
                'password' => $defaultPassword,
                'active' => true,
                'is_owner' => false,
                'suspended_at' => null,
            ]
        );
        $vendas->roles()->sync([$roleSales->id]);

        // 4. Artes / Design (Restrito Técnico — Seção 110)
        $artes = User::updateOrCreate(
            ['email' => 'artes@sinalac.com.br'],
            [
                'company_id' => $company->id,
                'branch_id' => $branch?->id,
                'team_id' => $teamDesign->id,
                'department_id' => $deptArte->id,
                'profile_id' => $profArte->id,
                'name' => 'Artes SINAL',
                'job_title' => 'Designer de Sinalização',
                'password' => $defaultPassword,
                'active' => true,
                'is_owner' => false,
                'suspended_at' => null,
            ]
        );
        $artes->roles()->sync([$roleDesign->id]);

        // Garante que o usuário de artes já veja uma arte exemplo em /minhas-artes na demonstração
        $sampleMockup = Mockup::where('company_id', $company->id)->first();
        if ($sampleMockup && ! Mockup::where('company_id', $company->id)->where('assigned_designer_id', $artes->id)->exists()) {
            Mockup::firstOrCreate(
                ['company_id' => $company->id, 'code' => 'MK-SINAL-DEMO-01'],
                [
                    'order_id' => $sampleMockup->order_id,
                    'project_id' => $sampleMockup->project_id,
                    'assigned_designer_id' => $artes->id,
                    'title' => 'Layout Placa Regulamentação R-1 + R-19 — BR-364',
                    'status' => 'em_criacao',
                    'current_version' => 1,
                    'public_token' => \Illuminate\Support\Str::random(32),
                    'technical_notes' => 'Película refletiva Grau Técnico Prismático Tipo I-A, substrato ACM 3mm, furação padrão DNIT.',
                ]
            );
        }
    }
}
