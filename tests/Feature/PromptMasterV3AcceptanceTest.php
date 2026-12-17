<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\DriveConnection;
use App\Models\MediaAsset;
use App\Models\Mockup;
use App\Models\Order;
use App\Models\Permission;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\Role;
use App\Models\ServiceOrder;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\Services\AuthorizationService;
use App\Services\CommercialService;
use App\Services\GoogleDriveService;
use App\Services\ProjectImportService;
use App\Services\ReferenceResolverService;
use Database\Seeders\V3DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class PromptMasterV3AcceptanceTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $manager;
    private User $designer;
    private User $prod1;
    private User $prod2;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(V3DemoSeeder::class);

        $this->owner = User::where('email', 'dono@demo.sinal.local')->firstOrFail();
        $this->manager = User::where('email', 'gerente@demo.sinal.local')->firstOrFail();
        $this->designer = User::where('email', 'designer@demo.sinal.local')->firstOrFail();
        $this->prod1 = User::where('email', 'producao1@demo.sinal.local')->firstOrFail();
        $this->prod2 = User::where('email', 'producao2@demo.sinal.local')->firstOrFail();
    }

    /** @test Teste 107.4 #1 — Perfil vazio começa sem nenhuma permissão */
    public function empty_role_grants_zero_permissions(): void
    {
        $role = Role::create([
            'company_id' => $this->owner->company_id,
            'name' => 'Perfil Novo Vazio',
            'slug' => 'perfil-novo-vazio',
        ]);

        $user = User::factory()->create([
            'company_id' => $this->owner->company_id,
            'active' => true,
            'is_owner' => false,
        ]);
        $user->roles()->sync([$role->id]);

        $this->assertFalse($user->hasPermission('orders.view_operational'));
        $this->assertFalse($user->hasPermission('quotes.view'));
        $this->assertFalse($user->hasPermission('reports.financial.view'));
        $this->assertFalse($user->hasPermission('service_orders.view'));
    }

    /** @test Teste 107.4 #3 — Isolamento estrito entre Produção 1 e Produção 2 (URL direta e QR Code) */
    public function production_operators_cannot_access_each_others_exclusive_service_orders(): void
    {
        $os1 = ServiceOrder::where('code', 'OS-2026-000001')->firstOrFail(); // Produção 1
        $os2 = ServiceOrder::where('code', 'OS-2026-000002')->firstOrFail(); // Produção 2

        // Produção 1 acessa OS-1, bloqueado na OS-2 (tela, PDF e QR Code)
        $this->actingAs($this->prod1)->get(route('technical.os.show', $os1->id))->assertOk();
        $this->actingAs($this->prod1)->get(route('technical.os.show', $os2->id))->assertForbidden();
        $this->actingAs($this->prod1)->get(route('documents.technical-os', $os2->id))->assertForbidden();
        $this->actingAs($this->prod1)->get(route('technical.os.qr', $os2->qr_token))->assertForbidden();

        // Produção 2 acessa OS-2, bloqueado na OS-1
        $this->actingAs($this->prod2)->get(route('technical.os.show', $os2->id))->assertOk();
        $this->actingAs($this->prod2)->get(route('technical.os.show', $os1->id))->assertForbidden();
    }

    /** @test Teste 107.4 #4 — Exceção individual de estoque físico só para Produção 1 */
    public function individual_override_allows_inventory_only_for_prod1_and_reverts_when_removed(): void
    {
        $authz = app(AuthorizationService::class);
        $invPerm = Permission::where('key', 'inventory.view_quantities')->firstOrFail();

        $this->assertFalse($this->prod1->hasPermission('inventory.view_quantities'));
        $this->assertFalse($this->prod2->hasPermission('inventory.view_quantities'));

        UserPermissionOverride::create([
            'user_id' => $this->prod1->id,
            'permission_id' => $invPerm->id,
            'effect' => 'allow',
            'scope' => 'company',
            'updated_by' => $this->owner->id,
        ]);
        $authz->invalidateUserCache($this->prod1->id);

        $this->assertTrue($this->prod1->hasPermission('inventory.view_quantities'));
        $this->assertFalse($this->prod2->hasPermission('inventory.view_quantities'));

        UserPermissionOverride::where('user_id', $this->prod1->id)->where('permission_id', $invPerm->id)->delete();
        $authz->invalidateUserCache($this->prod1->id);

        $this->assertFalse($this->prod1->hasPermission('inventory.view_quantities'));
    }

    /** @test Teste 107.4 #5 — Bloqueio individual prevalece sobre dois perfis acumulados */
    public function individual_deny_overrides_multiple_roles_granting_permission(): void
    {
        $authz = app(AuthorizationService::class);
        $perm = Permission::where('key', 'products.view')->firstOrFail();

        $r1 = Role::create(['company_id' => $this->owner->company_id, 'name' => 'Comercial A', 'slug' => 'com-a']);
        $r2 = Role::create(['company_id' => $this->owner->company_id, 'name' => 'Comercial B', 'slug' => 'com-b']);
        $r1->permissions()->sync([$perm->id => ['scope' => 'company']]);
        $r2->permissions()->sync([$perm->id => ['scope' => 'company']]);

        $user = User::factory()->create(['company_id' => $this->owner->company_id, 'active' => true]);
        $user->roles()->sync([$r1->id, $r2->id]);

        $this->assertTrue($user->hasPermission('products.view'));

        UserPermissionOverride::create([
            'user_id' => $user->id,
            'permission_id' => $perm->id,
            'effect' => 'deny',
            'updated_by' => $this->owner->id,
        ]);
        $authz->invalidateUserCache($user->id);

        $this->assertFalse($user->hasPermission('products.view'));
    }

    /** @test Teste 107.4 #6 e 111 #7 — Gerência e Diretoria consultam todos os relatórios (incl. financeiros); Gerente não altera preços/pagamentos nem administra equipe */
    public function manager_and_owner_access_all_reports_but_manager_cannot_manage_team_or_edit_prices(): void
    {
        $this->actingAs($this->owner)->get(route('reports.index'))->assertOk()->assertSee('Faturamento Total');
        $this->actingAs($this->manager)->get(route('reports.index'))->assertOk()->assertSee('Faturamento Total');
        $this->actingAs($this->manager)->get(route('command-center.index'))->assertOk();

        // Gerente não pode administrar equipe nem alterar preços/confirmar pagamentos
        $this->actingAs($this->manager)->get(route('team-permissions.index'))->assertForbidden();
        $this->assertFalse($this->manager->hasPermission('quotes.edit_price'));
        $this->assertFalse($this->manager->hasPermission('financial.confirm_payment'));
        $this->assertFalse($this->manager->hasPermission('team_permissions.manage'));
    }

    /** @test Teste 107.4 #7 e 111 #6 — Design e Produção bloqueados em relatórios, orçamentos, CRM e combinações incompatíveis (Seção 110) */
    public function design_and_production_are_strictly_blocked_from_commercial_and_financial_routes_and_incompatible_roles(): void
    {
        foreach ([$this->designer, $this->prod1, $this->prod2] as $techUser) {
            $this->actingAs($techUser)->get(route('reports.index'))->assertForbidden();
            $this->actingAs($techUser)->get(route('quotes.index'))->assertForbidden();
            $this->actingAs($techUser)->get(route('crm.index'))->assertForbidden();
            $this->actingAs($techUser)->get(route('customers.index'))->assertForbidden();
            $this->actingAs($techUser)->get(route('command-center.index'))->assertForbidden();
            $this->actingAs($techUser)->get(route('team-permissions.index'))->assertForbidden();
            $this->assertFalse($techUser->canViewFinancialData());
        }

        // Tentar acumular Design + Gerência deve ser rejeitado pela Seção 110
        $authz = app(AuthorizationService::class);
        $roleDesign = Role::where('slug', 'design')->firstOrFail();
        $roleManager = Role::where('slug', 'gerencia')->firstOrFail();

        $this->expectException(InvalidArgumentException::class);
        $authz->validateRoleCombination([$roleDesign->id, $roleManager->id]);
    }

    /** @test Teste 107.4 #8 e #9 — Proteção do último proprietário e suspensão imediata */
    public function last_active_owner_is_protected_and_suspended_user_loses_access_immediately(): void
    {
        $authz = app(AuthorizationService::class);

        try {
            $authz->ensureNotLastActiveOwner($this->owner);
            $this->fail('Deveria bloquear suspensão do último proprietário ativo.');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('último Proprietário ativo', $e->getMessage());
        }

        // Suspender Produção 2 encerra acesso na próxima requisição
        $this->prod2->update(['active' => false, 'suspended_at' => now()]);
        $this->actingAs($this->prod2)->get(route('dashboard'))->assertRedirect(route('login'));
    }

    /** @test Teste 107.4 #11 e #13 — Versionamento de orçamento, conversão idempotente (sem duplo clique) e trava de produção */
    public function quote_versioning_idempotent_conversion_and_production_blockers_work(): void
    {
        $commercial = app(CommercialService::class);
        $customer = Customer::where('code', 'CLI-000001')->firstOrFail();

        $quote = $commercial->createQuote(
            ['customer_id' => $customer->id],
            [['reference_code' => 'R-1', 'description' => 'Placa Teste', 'quantity' => 5, 'unit_cost' => 100, 'unit_price' => 250]],
            $this->owner
        );

        $commercial->createNewVersion($quote, 50.00, 'Desconto teste', $this->owner);
        $this->assertEquals(2, $quote->versions()->count());

        // Simula duplo clique na conversão para pedido
        $orderA = $commercial->convertQuoteToOrder($quote, $this->owner);
        $orderB = $commercial->convertQuoteToOrder($quote, $this->owner);
        $this->assertEquals($orderA->id, $orderB->id);
        $this->assertEquals(1, Order::where('source_quote_id', $quote->id)->count());

        // Produção permanece bloqueada enquanto falta sinal e arte aprovada
        $this->assertFalse($orderA->canStartProduction());
        $this->assertCount(2, $orderA->productionBlockers());
    }

    /** @test Teste 111 #1 — Dois clientes com nomes semelhantes não cruzam logomarcas */
    public function similar_customer_names_never_cross_logos(): void
    {
        $resolver = app(ReferenceResolverService::class);
        $alfa = Customer::where('code', 'CLI-000001')->firstOrFail();
        $alfaSul = Customer::where('code', 'CLI-000002')->firstOrFail();

        $logosAlfa = $resolver->resolveCustomerLogos($this->owner->company_id, $alfa->id);
        $logosAlfaSul = $resolver->resolveCustomerLogos($this->owner->company_id, $alfaSul->id);

        $this->assertCount(1, $logosAlfa);
        $this->assertCount(1, $logosAlfaSul);
        $this->assertEquals('LOGO-ALFA-01', $logosAlfa->first()->reference_code);
        $this->assertEquals('LOGO-ALFASUL-01', $logosAlfaSul->first()->reference_code);
    }

    /** @test Teste 111 #2 e #3 — Importação em lote com 3 pontos e 2 medidas, reimportação sem duplicar e código inexistente */
    public function batch_import_preserves_points_separates_measures_and_avoids_duplication_on_reimport(): void
    {
        $importer = app(ProjectImportService::class);
        $customer = Customer::where('code', 'CLI-000001')->firstOrFail();
        $project = Project::create([
            'company_id' => $this->owner->company_id,
            'customer_id' => $customer->id,
            'code' => 'OBR-2026-999001',
            'name' => 'Obra Teste Importação',
            'created_by' => $this->owner->id,
        ]);

        $rows = [
            ['uf' => 'AC', 'trecho' => 'BR-364', 'ponto' => 'P1', 'codigo' => 'R-19', 'largura_mm' => 600, 'altura_mm' => 600, 'quantidade' => 2, 'formato' => 'circle', 'servico' => 'printing_only'],
            ['uf' => 'AC', 'trecho' => 'BR-364', 'ponto' => 'P2', 'codigo' => 'R-19', 'largura_mm' => 600, 'altura_mm' => 600, 'quantidade' => 3, 'formato' => 'circle', 'servico' => 'ready_sign'],
            ['uf' => 'RO', 'trecho' => 'BR-364', 'ponto' => 'P3', 'codigo' => 'R-19', 'largura_mm' => 800, 'altura_mm' => 800, 'quantidade' => 4, 'formato' => 'circle', 'servico' => 'sign_with_installation'],
            ['uf' => 'RO', 'trecho' => 'BR-364', 'ponto' => 'P4', 'codigo' => 'NAO-EXISTE-99', 'largura_mm' => 500, 'altura_mm' => 500, 'quantidade' => 1, 'formato' => 'rectangle', 'servico' => 'sign_with_installation'],
        ];

        $imp1 = $importer->importRows($project, $rows, 'lote.xlsx', 'R1', 'hash1', $this->owner);
        $this->assertEquals(3, $imp1->linked_count);
        $this->assertEquals(1, $imp1->pending_count); // NAO-EXISTE-99 sem referência
        $this->assertEquals(0, $imp1->duplicated_skipped);
        $this->assertEquals(4, $project->items()->count());

        // Reimportar a mesma planilha não duplica nenhuma linha
        $imp2 = $importer->importRows($project, $rows, 'lote.xlsx', 'R1', 'hash1', $this->owner);
        $this->assertEquals(4, $imp2->duplicated_skipped);
        $this->assertEquals(4, $project->items()->count());

        // Teste 111 #8: distingue "Não contratado" de "Pendente"
        $itemPrint = ProjectItem::where('project_id', $project->id)->where('service_scope', 'printing_only')->firstOrFail();
        $itemInstall = ProjectItem::where('project_id', $project->id)->where('service_scope', 'sign_with_installation')->firstOrFail();
        $this->assertEquals('Não contratado', $itemPrint->installationStatusLabel());
        $this->assertEquals('Pendente', $itemInstall->installationStatusLabel());
    }

    /** @test Teste 111 #4 — Renomear no Drive mantém ID estável, nova revisão não altera versão aprovada, desconectar marca indisponível */
    public function drive_rename_revision_and_disconnect_preserve_approved_versions_and_audit(): void
    {
        $driveService = app(GoogleDriveService::class);
        $asset = MediaAsset::where('reference_code', 'R-1')->firstOrFail();
        $approvedBefore = $asset->versions()->where('is_approved_for_production', true)->firstOrFail();

        $newVer = $driveService->handleFileRevisionUpdate($asset, 'R-1_RENOMEADO_R2.pdf', 'R2');
        $this->assertFalse($newVer->is_approved_for_production);
        $this->assertTrue($approvedBefore->fresh()->is_approved_for_production);
        $this->assertEquals('demo-sign-r1-800', $asset->fresh()->drive_file_id);

        $conn = DriveConnection::findOrFail($asset->drive_connection_id);
        $driveService->disconnect($conn, $this->owner);
        $this->assertEquals('disconnected', $conn->fresh()->status);
        $this->assertEquals('unavailable', $asset->fresh()->availability_status);
    }

    /** @test Teste 111 #5 — Os 3 documentos técnicos não exibem valores e ContentLeakGuard bloqueia preço vazado em observação */
    public function technical_documents_have_no_prices_and_leak_guard_blocks_price_in_notes(): void
    {
        $project = Project::where('code', 'OBR-2026-000001')->firstOrFail();
        $os1 = ServiceOrder::where('code', 'OS-2026-000001')->firstOrFail();
        $mockup = Mockup::where('code', 'ART-2026-000001')->firstOrFail();

        $respFig = $this->actingAs($this->prod1)->get(route('documents.figure-sheet', $project->id))->assertOk();
        $respFig->assertDontSee('R$');

        $respOs = $this->actingAs($this->prod1)->get(route('documents.technical-os', $os1->id))->assertOk();
        $respOs->assertDontSee('R$');

        $respMk = $this->actingAs($this->prod1)->get(route('documents.mockup', $mockup->id))->assertOk();
        $respMk->assertDontSee('R$');

        // Inserir preço de teste na observação técnica da OS deve bloquear para Produção 1 (423 Locked)
        $os1->update(['technical_instructions' => 'Atenção: cliente pagou R$ 1.500,00 neste lote.']);
        $this->actingAs($this->prod1)->get(route('documents.technical-os', $os1->id))->assertStatus(423);
        $this->assertTrue($os1->fresh()->content_leak_flagged);
    }
}
