<?php

namespace Database\Seeders;

use App\Models\AutomationRule;
use App\Models\Company;
use App\Models\Customer;
use App\Models\FinancialTransaction;
use App\Models\Installation;
use App\Models\InventoryItem;
use App\Models\Machine;
use App\Models\NpsSurvey;
use App\Models\Order;
use App\Models\ProductionOrder;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\ProjectPoint;
use App\Models\PurchaseOrder;
use App\Models\ServiceOrder;
use App\Models\Shipment;
use App\Models\Supplier;
use App\Models\User;
use App\Services\FinanceAndBiService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class V3FullPhasesDemoSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        $owner = User::where('email', 'dono@demo.sinal.local')->first();
        $prod1 = User::where('email', 'producao1@demo.sinal.local')->first();
        $customer = Customer::where('code', 'CLI-000001')->first();
        $order = Order::where('code', 'PV-2026-000001')->first();
        $project = Project::where('code', 'OBR-2026-000001')->first();
        $os1 = ServiceOrder::where('code', 'OS-2026-000001')->first();

        if (!$company || !$owner) {
            return;
        }

        if ($order && !$order->tracking_token) {
            $order->update(['tracking_token' => Str::random(32)]);
        }

        // Fase 2: Máquinas e OP no PCP
        $uv = Machine::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Impressora UV Grandes Formatos'],
            ['model' => 'UV-3200 Industrial', 'sector' => 'Impressão', 'capacity_per_hour' => 25, 'capacity_unit' => 'm2/h', 'status' => 'em_producao', 'next_maintenance_at' => now()->addDays(20)]
        );
        Machine::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Router CNC ACM'],
            ['model' => 'CNC-3020', 'sector' => 'Corte', 'capacity_per_hour' => 15, 'capacity_unit' => 'm2/h', 'status' => 'disponivel', 'next_maintenance_at' => now()->addDays(30)]
        );

        ProductionOrder::firstOrCreate(
            ['code' => 'OP-2026-000001'],
            [
                'company_id' => $company->id,
                'order_id' => $order?->id,
                'service_order_id' => $os1?->id,
                'machine_id' => $uv->id,
                'title' => 'Lote Placas R-1 Octogonais (BR-364 AC)',
                'pcp_stage' => 'impressao',
                'priority' => 'high',
                'planned_area_m2' => 10.5,
                'planned_minutes' => $uv->estimatedMinutesForArea(10.5),
                'due_date' => now()->addDays(6),
                'assigned_user_id' => $prod1?->id,
            ]
        );

        // Fase 3: Estoque, Fornecedor e Compra
        $acm = InventoryItem::firstOrCreate(
            ['sku' => 'INS-ACM-3MM'],
            [
                'company_id' => $company->id,
                'name' => 'Chapa ACM 3mm 5000x1500mm',
                'category' => 'ACM',
                'unit' => 'chapa',
                'qty_on_hand' => 8,
                'qty_reserved' => 0,
                'min_stock' => 4,
                'unit_cost' => 420.00,
                'location' => 'Depósito A - Rack 1',
                'lot_number' => 'LOTE-ACM-2601',
            ]
        );
        InventoryItem::firstOrCreate(
            ['sku' => 'INS-PEL-GT'],
            [
                'company_id' => $company->id,
                'name' => 'Película Refletiva Grau Técnico Prismática',
                'category' => 'Pelicula',
                'unit' => 'm2',
                'qty_on_hand' => 35,
                'qty_reserved' => 5,
                'min_stock' => 15,
                'unit_cost' => 78.00,
                'location' => 'Depósito B - Bobinas',
                'lot_number' => 'LOTE-PEL-2602',
                'expires_at' => now()->addMonths(10),
            ]
        );

        $supplier = Supplier::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Distribuidora Nacional de ACM & Refletivos'],
            ['document' => '33.444.555/0001-03', 'email' => 'vendas@distribuidora.demo', 'payment_terms' => '28/56 dias', 'lead_time_days' => 7]
        );

        PurchaseOrder::firstOrCreate(
            ['code' => 'PC-2026-000001'],
            [
                'company_id' => $company->id,
                'supplier_id' => $supplier->id,
                'inventory_item_id' => $acm->id,
                'description' => 'Reposição 10 chapas ACM 3mm',
                'quantity' => 10,
                'unit_cost' => 420.00,
                'total_amount' => 4200.00,
                'status' => 'pedido',
                'expected_date' => now()->addDays(5),
                'requested_by' => $owner->id,
                'approved_by' => $owner->id,
            ]
        );

        // Fase 4: Expedição (RO) e Implantação em Campo (AC)
        Shipment::firstOrCreate(
            ['code' => 'ENT-2026-000001'],
            [
                'company_id' => $company->id,
                'order_id' => $order?->id,
                'project_id' => $project?->id,
                'modality' => 'transportadora',
                'destination_uf' => 'RO',
                'destination_city' => 'Porto Velho',
                'volumes' => 2,
                'weight_kg' => 18.5,
                'driver_or_carrier' => 'Expresso Norte Cargas',
                'status' => 'pronto_expedicao',
                'dispatched_by' => $owner->id,
            ]
        );

        $ptAc = ProjectPoint::where('point_code', 'PT-AC-01')->first();
        $itemAc = ProjectItem::where('reference_code', 'R-1')->first();
        if ($project) {
            Installation::firstOrCreate(
                ['code' => 'OI-2026-000001'],
                [
                    'company_id' => $company->id,
                    'project_id' => $project->id,
                    'project_point_id' => $ptAc?->id,
                    'project_item_id' => $itemAc?->id,
                    'uf' => 'AC',
                    'location_description' => 'BR-364 KM 12+400 — Sentido Crescente (Lado Direito)',
                    'team_or_installer' => 'Equipe Campo SINAL',
                    'scheduled_date' => now()->addDays(8),
                    'status' => 'agendada',
                ]
            );
        }

        // Fase 5: Financeiro (Receber com PIX + Pagar)
        $fin = app(FinanceAndBiService::class);
        FinancialTransaction::firstOrCreate(
            ['code' => 'CR-2026-000001'],
            [
                'company_id' => $company->id,
                'type' => 'receivable',
                'customer_id' => $customer?->id,
                'order_id' => $order?->id,
                'cost_center' => 'Sinalização Vertical',
                'account_plan' => 'Receita de Obras',
                'description' => 'Parcela 1/2 — Pedido PV-2026-000001 (Entrada 50%)',
                'payment_method' => 'pix',
                'amount' => 6900.00,
                'paid_amount' => 6900.00,
                'due_date' => now()->subDay(),
                'paid_at' => now()->subDay(),
                'status' => 'pago',
                'pix_payload' => $fin->generatePixPayload('CR2026000001', 6900.00),
                'created_by' => $owner->id,
            ]
        );
        FinancialTransaction::firstOrCreate(
            ['code' => 'CP-2026-000001'],
            [
                'company_id' => $company->id,
                'type' => 'payable',
                'supplier_id' => $supplier->id,
                'cost_center' => 'Produção',
                'account_plan' => 'Matéria-Prima ACM',
                'description' => 'Compra chapas ACM 3mm — PC-2026-000001',
                'payment_method' => 'boleto',
                'amount' => 4200.00,
                'paid_amount' => 0,
                'due_date' => now()->addDays(15),
                'status' => 'aberto',
                'created_by' => $owner->id,
            ]
        );

        // Fase 6: Automação e NPS
        AutomationRule::firstOrCreate(
            ['company_id' => $company->id, 'name' => 'Follow-up orçamento sem resposta 2 dias (> R$ 1.000)'],
            [
                'trigger_event' => 'quote.stale_2d',
                'condition_json' => ['min_value' => 1000],
                'action_type' => 'create_task',
                'active' => true,
            ]
        );

        if ($customer) {
            NpsSurvey::firstOrCreate(
                ['company_id' => $company->id, 'customer_id' => $customer->id, 'order_id' => $order?->id],
                ['score' => 10, 'comment' => 'Excelente qualidade na película refletiva e rapidez no projeto.', 'answered_at' => now()]
            );
        }
    }
}
