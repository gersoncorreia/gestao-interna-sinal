<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('code', 30)->unique(); // CLI-000001
            $table->string('person_type', 10)->default('pj'); // pf, pj
            $table->string('document', 24)->nullable();
            $table->string('legal_name');
            $table->string('trade_name')->nullable();
            $table->string('state_registration', 40)->nullable();
            $table->string('municipal_registration', 40)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->json('address_json')->nullable();
            $table->string('city')->nullable();
            $table->string('uf', 2)->nullable();
            $table->string('segment')->nullable();
            $table->string('classification', 20)->nullable(); // A, B, C
            $table->decimal('default_discount_pct', 5, 2)->default(0);
            $table->decimal('credit_limit', 14, 2)->nullable();
            $table->string('payment_terms')->nullable();
            $table->foreignId('seller_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'legal_name']);
        });

        Schema::create('customer_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->string('name');
            $table->string('role')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('stage', 40)->default('novo_lead');
            // novo_lead, primeiro_contato, briefing, orcamento, proposta_enviada, negociacao, aguardando_decisao, ganho, perdido
            $table->string('origin', 60)->nullable();
            $table->string('campaign', 100)->nullable();
            $table->string('name');
            $table->string('company_name')->nullable();
            $table->string('document', 24)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('city')->nullable();
            $table->string('uf', 2)->nullable();
            $table->text('interest')->nullable();
            $table->decimal('estimated_value', 14, 2)->nullable();
            $table->unsignedTinyInteger('probability')->default(20);
            $table->timestamp('last_contact_at')->nullable();
            $table->timestamp('next_activity_at')->nullable();
            $table->text('next_activity_notes')->nullable();
            $table->text('loss_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'stage']);
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('segment')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->unique(['company_id', 'slug']);
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->string('sku', 40)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('segment')->nullable();
            $table->string('material')->nullable();
            $table->string('process_type')->nullable();
            $table->string('pricing_mode', 30)->default('unit'); // unit, m2, linear_m, thousand, hour, service, composition
            $table->string('unit', 20)->default('un');
            $table->decimal('default_width_mm', 10, 2)->nullable();
            $table->decimal('default_height_mm', 10, 2)->nullable();
            $table->decimal('thickness_mm', 8, 2)->nullable();
            $table->decimal('min_quantity', 12, 2)->default(1);
            $table->unsignedInteger('lead_time_days')->default(3);
            $table->decimal('cost_price', 14, 2)->default(0);
            $table->decimal('sale_price', 14, 2)->default(0);
            $table->decimal('min_price', 14, 2)->default(0);
            $table->json('finish_options')->nullable();
            $table->text('production_rules')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'active']);
        });

        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('code', 40)->unique(); // ORC-2026-000001
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->foreignId('seller_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('current_version')->default(1);
            $table->string('status', 30)->default('draft'); // draft, sent, revision_requested, approved, rejected, converted, expired
            $table->date('valid_until')->nullable();
            $table->string('payment_condition')->nullable();
            $table->string('delivery_term')->nullable();
            $table->decimal('freight_amount', 14, 2)->default(0);
            $table->decimal('installation_amount', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('subtotal_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('total_cost', 14, 2)->default(0);
            $table->decimal('margin_pct', 6, 2)->default(0);
            $table->string('public_token', 64)->unique();
            $table->timestamp('approved_at')->nullable();
            $table->string('approved_by_name')->nullable();
            $table->string('approved_ip', 45)->nullable();
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'status']);
        });

        Schema::create('quote_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained('quotes')->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->string('code_version', 50)->unique(); // ORC-2026-000001-V1
            $table->json('snapshot_json');
            $table->decimal('subtotal_amount', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('change_reason')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['quote_id', 'version_number']);
        });

        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained('quotes')->cascadeOnDelete();
            $table->unsignedInteger('version_number')->default(1);
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('reference_code', 80)->nullable();
            $table->string('description');
            $table->string('service_scope', 40)->default('ready_sign');
            // printing_only, ready_sign, sign_with_installation, outsourced
            $table->decimal('width_mm', 10, 2)->nullable();
            $table->decimal('height_mm', 10, 2)->nullable();
            $table->unsignedInteger('faces')->default(1);
            $table->decimal('quantity', 12, 2)->default(1);
            $table->string('unit', 20)->default('un');
            $table->string('material')->nullable();
            $table->string('finish')->nullable();
            $table->decimal('unit_cost', 14, 2)->default(0);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('total_price', 14, 2)->default(0);
            $table->text('technical_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('code', 40)->unique(); // PV-2026-000001
            $table->foreignId('source_quote_id')->nullable()->unique()->constrained('quotes')->nullOnDelete();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('seller_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 40)->default('pending_review');
            $table->string('priority', 20)->default('normal'); // low, normal, high, urgent
            $table->boolean('requires_down_payment')->default(false);
            $table->boolean('down_payment_confirmed')->default(false);
            $table->boolean('requires_artwork_approval')->default(true);
            $table->boolean('artwork_approved')->default(false);
            $table->boolean('manager_blocked')->default(false);
            $table->text('block_reason')->nullable();
            $table->date('due_date')->nullable();
            $table->string('payment_condition')->nullable();
            $table->decimal('subtotal_amount', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('total_cost', 14, 2)->default(0);
            $table->decimal('margin_pct', 6, 2)->default(0);
            $table->string('destination_uf', 2)->nullable();
            $table->string('destination_city')->nullable();
            $table->string('next_action')->nullable();
            $table->text('commercial_notes')->nullable();
            $table->text('technical_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'destination_uf']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->unsignedBigInteger('project_item_id')->nullable();
            $table->string('reference_code', 80)->nullable();
            $table->string('description');
            $table->string('service_scope', 40)->default('ready_sign');
            $table->decimal('width_mm', 10, 2)->nullable();
            $table->decimal('height_mm', 10, 2)->nullable();
            $table->unsignedInteger('faces')->default(1);
            $table->decimal('quantity', 12, 2)->default(1);
            $table->string('unit', 20)->default('un');
            $table->string('material')->nullable();
            $table->string('film_type')->nullable();
            $table->string('finish')->nullable();
            $table->decimal('unit_cost', 14, 2)->default(0);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('total_price', 14, 2)->default(0);
            $table->text('technical_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('quote_items');
        Schema::dropIfExists('quote_versions');
        Schema::dropIfExists('quotes');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('customer_contacts');
        Schema::dropIfExists('customers');
    }
};
