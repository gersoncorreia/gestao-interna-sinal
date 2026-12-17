<?php

namespace Tests\Feature;

use App\Models\AutomationRule;
use App\Models\Commission;
use App\Models\FinancialTransaction;
use App\Models\Installation;
use App\Models\InventoryItem;
use App\Models\Mockup;
use App\Models\Order;
use App\Models\ProductionOrder;
use App\Models\PurchaseOrder;
use App\Models\Quote;
use App\Models\Shipment;
use App\Models\User;
use App\Services\FinanceAndBiService;
use App\Services\IntelligenceService;
use App\Services\InventoryService;
use App\Services\LogisticsService;
use App\Services\ProductionService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PromptMasterV3Phases2To6Test extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $manager;
    private User $designer;
    private User $prod1;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->owner = User::where('email', 'dono@demo.sinal.local')->firstOrFail();
        $this->manager = User::where('email', 'gerente@demo.sinal.local')->firstOrFail();
        $this->designer = User::where('email', 'designer@demo.sinal.local')->firstOrFail();
        $this->prod1 = User::where('email', 'producao1@demo.sinal.local')->firstOrFail();
    }

    #[Test]
    public function phase_2_sheet_calculator_pcp_prepress_and_mockup_versioning_work(): void
    {
        $prod = app(ProductionService::class);

        // Seção 10: Chapa 5000x1500 vs Peça 450x650
        $calc = $prod->calculateSheetOptimization(5000, 1500, 450, 650);
        $this->assertGreaterThan(0, $calc['qty']);
        $this->assertGreaterThan(0, $calc['efficiency_pct']);

        // Versionamento imutável de mockup
        $mockup = Mockup::where('code', 'ART-2026-000001')->firstOrFail();
        $v2 = $prod->submitMockupVersion($mockup, 'Revisão de legenda', $this->designer);
        $this->assertEquals('ART-2026-000001-V2', $v2->version_code);
        $this->assertEquals(2, $mockup->versions()->count());

        // Acesso às telas da Fase 2
        $this->actingAs($this->owner)->get(route('pcp.index'))->assertOk();
        $this->actingAs($this->manager)->get(route('pcp.index'))->assertOk();
        $this->actingAs($this->prod1)->get(route('pcp.index'))->assertForbidden();
    }

    #[Test]
    public function phase_3_stock_reservation_purchase_receive_and_qc_rework_work(): void
    {
        $inv = app(InventoryService::class);
        $prod = app(ProductionService::class);

        $acm = InventoryItem::where('sku', 'INS-ACM-3MM')->firstOrFail(); // 8 chapas em estoque
        $op = ProductionOrder::where('code', 'OP-2026-000001')->firstOrFail();

        // Seção 32: reservar 6 de 8 deixa exatamente 2 disponíveis
        $inv->reserveForOp($acm, 6, $op, $this->owner);
        $this->assertEquals(2.0, $acm->fresh()->availableQty());

        // Tentar reservar mais 3 deve falhar (disponível = 2)
        try {
            $inv->reserveForOp($acm, 3, $op, $this->owner);
            $this->fail('Deveria impedir reserva acima do saldo disponível.');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('insuficiente', $e->getMessage());
        }

        // Receber pedido de compra (+10 chapas) eleva disponível para 12
        $po = PurchaseOrder::where('code', 'PC-2026-000001')->firstOrFail();
        $inv->receivePurchaseOrder($po, $this->owner);
        $this->assertEquals(12.0, $acm->fresh()->availableQty());

        // Reprovação no QC abre retrabalho automático e impede pular para Expedição
        $res = $prod->recordQualityCheck($op, ['cor' => false], false, 'Cor fora do padrão', 'impressao', 2, 240, $this->manager);
        $this->assertNotNull($res['rework']);
        $this->assertEquals('aberto', $res['rework']->status);

        $this->expectException(InvalidArgumentException::class);
        $prod->movePcpStage($op->fresh(), 'expedicao', $this->manager);
    }

    #[Test]
    public function phase_4_shipment_proof_and_field_installation_acceptance_work(): void
    {
        $logistics = app(LogisticsService::class);

        $shipment = Shipment::where('code', 'ENT-2026-000001')->firstOrFail();
        $logistics->confirmDelivery($shipment, 'Carlos Obra RO', '123.456.789-00', 'ASSINATURA-BASE64', $this->owner);
        $this->assertEquals('entregue', $shipment->fresh()->status);

        $inst = Installation::where('code', 'OI-2026-000001')->firstOrFail();
        $logistics->recordFieldInstallation($inst, [
            'status' => 'aceita',
            'qty_installed' => 15,
            'checklist_before' => true,
            'checklist_during' => true,
            'checklist_after' => true,
            'accepted_by_name' => 'Eng. Fiscal DNIT',
        ], $this->owner);

        $inst->refresh();
        $this->assertEquals('aceita', $inst->status);
        $this->assertEquals(15, $inst->item->qty_accepted);
        $this->assertEquals('accepted', $inst->point->status);

        $this->actingAs($this->owner)->get(route('logistics.index'))->assertOk();
    }

    #[Test]
    public function phase_5_finance_pix_commission_dre_abc_and_section_110_restrictions_work(): void
    {
        $fin = app(FinanceAndBiService::class);
        $order = Order::where('code', 'PV-2026-000001')->firstOrFail();

        $tx = $fin->createTransaction([
            'type' => 'receivable',
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'description' => 'Saldo final PV-2026-000001',
            'amount' => 6900.00,
            'payment_method' => 'pix',
        ], $this->owner);

        $this->assertNotEmpty($tx->pix_payload);

        $fin->confirmPayment($tx, 6900.00, $this->owner);
        $this->assertEquals('pago', $tx->fresh()->status);
        $this->assertEquals(1, Commission::where('order_id', $order->id)->count());

        $dre = $fin->buildDreSummary($this->owner->company_id);
        $abc = $fin->buildAbcCurve($this->owner->company_id);
        $this->assertGreaterThan(0, $dre['receitas_recebidas']);
        $this->assertNotEmpty($abc['customers']);

        // Seção 110: Dono e Gerente acessam Financeiro/BI; Design e Produção recebem 403
        $this->actingAs($this->owner)->get(route('finance.index'))->assertOk();
        $this->actingAs($this->manager)->get(route('finance.index'))->assertOk();
        $this->actingAs($this->designer)->get(route('finance.index'))->assertForbidden();
        $this->actingAs($this->prod1)->get(route('finance.index'))->assertForbidden();
    }

    #[Test]
    public function phase_6_client_portal_automations_demand_forecast_and_ai_assistant_work(): void
    {
        $order = Order::where('code', 'PV-2026-000001')->firstOrFail();
        $quote = Quote::where('code', 'ORC-2026-000001')->firstOrFail();

        // Portal do Cliente externo (rastreamento sem custos/margens + aprovação de orçamento)
        $this->get(route('portal.order.track', $order->tracking_token))
            ->assertOk()
            ->assertSee($order->code)
            ->assertDontSee('Margem');

        $this->get(route('portal.quote.show', $quote->public_token))
            ->assertOk()
            ->assertSee($quote->code);

        // IA Gerencial + Automações + Previsão
        $ai = app(IntelligenceService::class);
        $reply = $ai->askManagementAssistant('Qual produto dá maior margem?', $this->manager);
        $this->assertStringContainsString('margem', mb_strtolower($reply));

        $forecast = $ai->forecastDemand($this->owner->company_id);
        $this->assertArrayHasKey('open_signage_m2', $forecast);

        $rule = AutomationRule::firstOrFail();
        $log = $ai->runRule($rule, $this->owner);
        $this->assertEquals('queued_demo', $log->status);

        // Seção 110: Design/Produção bloqueados na Inteligência
        $this->actingAs($this->owner)->get(route('intelligence.index'))->assertOk();
        $this->actingAs($this->manager)->get(route('intelligence.index'))->assertOk();
        $this->actingAs($this->designer)->get(route('intelligence.index'))->assertForbidden();
        $this->actingAs($this->prod1)->get(route('intelligence.index'))->assertForbidden();
    }
}
