<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ==================== FASE 2: ARTES, PRÉ-IMPRESSÃO, MÁQUINAS, OP & PCP ====================

        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('name');
            $table->string('model')->nullable();
            $table->string('asset_tag', 60)->nullable();
            $table->string('sector', 60)->default('Impressão');
            $table->decimal('capacity_per_hour', 10, 2)->default(20); // m²/h ou un/h
            $table->string('capacity_unit', 20)->default('m2/h');
            $table->string('status', 30)->default('disponivel'); // disponivel, em_producao, setup, manutencao, parada, indisponivel
            $table->decimal('hour_meter', 10, 2)->default(0);
            $table->date('last_maintenance_at')->nullable();
            $table->date('next_maintenance_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('machine_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->string('type', 20)->default('preventiva'); // preventiva, corretiva
            $table->string('technician')->nullable();
            $table->text('parts_used')->nullable();
            $table->decimal('cost', 14, 2)->default(0);
            $table->text('report')->nullable();
            $table->timestamp('performed_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('prepress_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('mockup_id')->constrained('mockups')->cascadeOnDelete();
            $table->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('checklist_items'); // medidas, sangria, resolucao, cmyk, fontes, margens, corte, etc.
            $table->string('status', 30)->default('pendente'); // pendente, reprovado_tecnicamente, liberado_producao
            $table->text('notes')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('production_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('service_order_id')->nullable()->constrained('service_orders')->nullOnDelete();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->string('code', 40)->unique(); // OP-2026-000001
            $table->string('title');
            $table->string('pcp_stage', 40)->default('fila');
            // fila, separacao, impressao, secagem, corte, laminacao, acabamento, montagem, qc, expedicao
            $table->string('priority', 20)->default('normal');
            $table->boolean('is_urgent')->default(false);
            $table->foreignId('urgency_authorized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('planned_area_m2', 10, 2)->default(0);
            $table->unsignedInteger('planned_minutes')->default(60);
            $table->unsignedInteger('actual_minutes')->default(0);
            $table->date('due_date')->nullable();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'pcp_stage']);
        });

        // ==================== FASE 3: ESTOQUE, RESERVA, COMPRAS, QC, RETRABALHO & DESPERDÍCIO ====================

        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('sku', 40)->unique();
            $table->string('name');
            $table->string('category', 60)->default('Insumos'); // ACM, Vinil, Lona, Tinta, Pelicula, Suporte...
            $table->string('unit', 20)->default('un'); // un, chapa, bobina, m2, m, litro, kg, caixa
            $table->decimal('qty_on_hand', 12, 3)->default(0);
            $table->decimal('qty_reserved', 12, 3)->default(0);
            $table->decimal('min_stock', 12, 3)->default(5);
            $table->decimal('max_stock', 12, 3)->nullable();
            $table->decimal('unit_cost', 14, 2)->default(0);
            $table->string('location', 80)->nullable();
            $table->string('lot_number', 60)->nullable();
            $table->date('expires_at')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->foreignId('production_order_id')->nullable()->constrained('production_orders')->nullOnDelete();
            $table->string('type', 20); // entrada, saida, reserva, consumo, perda, transferencia, ajuste, devolucao
            $table->decimal('quantity', 12, 3);
            $table->decimal('balance_after', 12, 3)->default(0);
            $table->string('reason')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('document', 24)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('payment_terms')->nullable();
            $table->unsignedInteger('lead_time_days')->default(5);
            $table->unsignedTinyInteger('rating')->default(5);
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('code', 40)->unique(); // PC-2026-000001
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('inventory_item_id')->nullable()->constrained('inventory_items')->nullOnDelete();
            $table->string('description');
            $table->decimal('quantity', 12, 3)->default(1);
            $table->decimal('unit_cost', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->string('status', 30)->default('solicitado'); // solicitado, aprovado, pedido, recebido, cancelado
            $table->date('expected_date')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('quality_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('production_order_id')->constrained('production_orders')->cascadeOnDelete();
            $table->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('checklist_items');
            $table->string('result', 20); // aprovado, reprovado
            $table->text('notes')->nullable();
            $table->timestamp('inspected_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('reworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('production_order_id')->constrained('production_orders')->cascadeOnDelete();
            $table->foreignId('quality_check_id')->nullable()->constrained('quality_checks')->nullOnDelete();
            $table->string('classification', 40); // comercial, cliente, arte, pre_impressao, impressao, maquina, acabamento, transporte, instalacao
            $table->text('reason');
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('material_lost_qty', 10, 2)->default(0);
            $table->decimal('estimated_cost', 14, 2)->default(0);
            $table->string('status', 20)->default('aberto'); // aberto, em_execucao, resolvido
            $table->timestamps();
        });

        Schema::create('waste_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->nullable()->constrained('inventory_items')->nullOnDelete();
            $table->foreignId('production_order_id')->nullable()->constrained('production_orders')->nullOnDelete();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('quantity', 10, 2)->default(0);
            $table->string('unit', 20)->default('m2');
            $table->decimal('estimated_cost', 14, 2)->default(0);
            $table->string('reason');
            $table->timestamp('recorded_at')->useCurrent();
        });

        // ==================== FASE 4: EXPEDIÇÃO, ENTREGAS & IMPLANTAÇÃO EM CAMPO ====================

        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('code', 40)->unique(); // ENT-2026-000001
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->string('modality', 30)->default('entrega_propria'); // retirada, entrega_propria, transportadora, correios, motoboy, instalacao
            $table->string('destination_uf', 2)->nullable();
            $table->string('destination_city')->nullable();
            $table->string('destination_address')->nullable();
            $table->unsignedInteger('volumes')->default(1);
            $table->decimal('weight_kg', 10, 2)->nullable();
            $table->string('driver_or_carrier')->nullable();
            $table->string('status', 30)->default('pronto_expedicao'); // pronto_expedicao, em_transito, entregue, parcial
            $table->string('receiver_name')->nullable();
            $table->string('receiver_document', 30)->nullable();
            $table->text('signature_data')->nullable();
            $table->string('proof_photo_path')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->foreignId('dispatched_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('installations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('code', 40)->unique(); // OI-2026-000001
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('project_point_id')->nullable()->constrained('project_points')->nullOnDelete();
            $table->foreignId('project_item_id')->nullable()->constrained('project_items')->nullOnDelete();
            $table->string('uf', 2)->nullable();
            $table->string('location_description');
            $table->string('team_or_installer')->nullable();
            $table->date('scheduled_date')->nullable();
            $table->string('status', 30)->default('agendada'); // agendada, em_campo, parcial, concluida, pendencia, aceita
            $table->unsignedInteger('qty_installed')->default(0);
            $table->boolean('checklist_before')->default(false);
            $table->boolean('checklist_during')->default(false);
            $table->boolean('checklist_after')->default(false);
            $table->string('photo_before_path')->nullable();
            $table->string('photo_during_path')->nullable();
            $table->string('photo_after_path')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('occurrence_notes')->nullable();
            $table->string('accepted_by_name')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installations');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('waste_records');
        Schema::dropIfExists('reworks');
        Schema::dropIfExists('quality_checks');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('inventory_movements');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('production_orders');
        Schema::dropIfExists('prepress_checklists');
        Schema::dropIfExists('machine_maintenances');
        Schema::dropIfExists('machines');
    }
};
