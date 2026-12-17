<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ==================== FASE 5: FINANCEIRO COMPLETO, PIX, COMISSÕES & DRE ====================

        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('type', 20); // receivable (conta a receber), payable (conta a pagar)
            $table->string('code', 40)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->nullOnDelete();
            $table->string('cost_center', 80)->default('Operação');
            $table->string('account_plan', 80)->default('Receita de Vendas');
            $table->string('description');
            $table->string('payment_method', 30)->default('pix'); // pix, boleto, cartao, transferencia, dinheiro
            $table->unsignedInteger('installment_number')->default(1);
            $table->unsignedInteger('installments_total')->default(1);
            $table->decimal('amount', 14, 2);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->date('due_date');
            $table->timestamp('paid_at')->nullable();
            $table->string('status', 20)->default('aberto'); // aberto, parcial, pago, vencido, cancelado
            $table->text('pix_payload')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'type', 'status']);
            $table->index(['company_id', 'due_date']);
        });

        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained('users');
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->decimal('base_amount', 14, 2);
            $table->decimal('rate_pct', 5, 2)->default(3.00);
            $table->decimal('commission_amount', 14, 2);
            $table->string('status', 20)->default('pendente'); // pendente, liberada, paga
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        // ==================== FASE 6: AUTOMAÇÕES, WHATSAPP/MENSAGENS, PÓS-VENDA/NPS, RECLAMAÇÕES, PORTAL ====================

        Schema::create('automation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('trigger_event', 60); // quote.stale_2d, artwork.approved, stock.below_min, delivery.completed
            $table->json('condition_json')->nullable(); // ex: {"min_value": 1000}
            $table->string('action_type', 60); // create_task, notify_user, release_prepress, send_whatsapp_template
            $table->json('action_config')->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedInteger('executions_count')->default(0);
            $table->timestamp('last_executed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('message_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('channel', 30)->default('whatsapp'); // whatsapp, email, system, portal
            $table->string('template_key', 60)->nullable();
            $table->string('recipient');
            $table->text('body');
            $table->string('status', 20)->default('queued_demo'); // queued_demo, sent, failed
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('nps_surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->unsignedTinyInteger('score'); // 0 a 10
            $table->text('comment')->nullable();
            $table->timestamp('answered_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('protocol', 40)->unique(); // REC-2026-000001
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('status', 20)->default('aberto'); // aberto, analise, solucao, resolvido
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        // Token seguro para Portal do Cliente (rastreamento e aprovação digital)
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_token', 64)->nullable()->unique()->after('code');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('tracking_token');
        });

        Schema::dropIfExists('complaints');
        Schema::dropIfExists('nps_surveys');
        Schema::dropIfExists('message_logs');
        Schema::dropIfExists('automation_rules');
        Schema::dropIfExists('commissions');
        Schema::dropIfExists('financial_transactions');
    }
};
