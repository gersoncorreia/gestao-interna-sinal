<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('code', 40)->unique(); // OBR-2026-000001
            $table->string('name');
            $table->string('contract_number', 80)->nullable();
            $table->string('current_revision', 20)->default('R0');
            $table->string('status', 30)->default('draft');
            // draft, in_conference, approved, in_production, partial_delivery, completed, archived
            $table->text('memorial_notes')->nullable();
            $table->date('due_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'status']);
        });

        Schema::create('project_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('revision_label', 20)->default('R0');
            $table->string('original_filename');
            $table->string('file_hash', 64)->nullable();
            $table->json('column_mapping')->nullable();
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('linked_count')->default(0);
            $table->unsignedInteger('pending_count')->default(0);
            $table->unsignedInteger('divergent_count')->default(0);
            $table->unsignedInteger('duplicated_skipped')->default(0);
            $table->string('status', 30)->default('processed');
            $table->foreignId('imported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('project_stretches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('uf', 2);
            $table->string('city')->nullable();
            $table->string('highway_or_road')->nullable();
            $table->string('stretch_name');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'uf']);
        });

        Schema::create('project_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_stretch_id')->constrained('project_stretches')->cascadeOnDelete();
            $table->string('point_code', 60);
            $table->string('km_marker', 40)->nullable();
            $table->string('direction', 40)->nullable();
            $table->string('side', 40)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('status', 30)->default('pending'); // pending, produced, dispatched, installed, accepted, issue
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['project_stretch_id', 'point_code']);
        });

        Schema::create('project_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('project_stretch_id')->nullable()->constrained('project_stretches')->nullOnDelete();
            $table->foreignId('project_point_id')->nullable()->constrained('project_points')->nullOnDelete();
            $table->foreignId('project_import_id')->nullable()->constrained('project_imports')->nullOnDelete();
            $table->string('source_sheet', 80)->nullable();
            $table->unsignedInteger('source_row')->nullable();
            $table->string('row_fingerprint', 64)->nullable();
            $table->string('contract_item_code', 60)->nullable();
            $table->string('reference_code', 80);
            $table->string('variant', 60)->nullable();
            $table->string('description');
            $table->string('shape', 30)->default('rectangle'); // rectangle, octagon, triangle, circle, diamond, custom
            $table->decimal('width_mm', 10, 2)->nullable();
            $table->decimal('height_mm', 10, 2)->nullable();
            $table->decimal('area_m2', 10, 4)->nullable();
            $table->unsignedInteger('faces')->default(1);
            $table->unsignedInteger('quantity')->default(1);
            $table->string('substrate')->nullable();
            $table->string('film_type')->nullable();
            $table->string('support_type')->nullable();
            $table->string('fastening')->nullable();
            $table->string('finish')->nullable();
            $table->string('service_scope', 40)->default('sign_with_installation');
            // printing_only, ready_sign, sign_with_installation, outsourced
            $table->string('destination_label')->nullable();
            $table->date('due_date')->nullable();
            $table->unsignedInteger('qty_produced')->default(0);
            $table->unsignedInteger('qty_inspected')->default(0);
            $table->unsignedInteger('qty_dispatched')->default(0);
            $table->unsignedInteger('qty_delivered')->default(0);
            $table->unsignedInteger('qty_installed')->default(0);
            $table->unsignedInteger('qty_accepted')->default(0);
            $table->text('technical_notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'reference_code']);
            $table->index(['project_id', 'row_fingerprint']);
        });

        Schema::table('service_orders', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->after('id')->constrained('companies')->nullOnDelete();
            $table->string('code', 40)->nullable()->unique()->after('company_id'); // OS-2026-000001
            $table->foreignId('order_id')->nullable()->after('code')->constrained('orders')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->after('order_id')->constrained('projects')->nullOnDelete();
            $table->string('priority', 20)->default('normal')->after('status');
            $table->string('qr_token', 64)->nullable()->unique()->after('priority');
            $table->text('technical_instructions')->nullable()->after('description');
            $table->string('destination_summary')->nullable()->after('technical_instructions');
            $table->boolean('content_leak_flagged')->default(false)->after('destination_summary');
            $table->text('content_leak_reason')->nullable()->after('content_leak_flagged');
            $table->softDeletes();
        });

        Schema::create('mockups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('project_item_id')->nullable()->constrained('project_items')->nullOnDelete();
            $table->foreignId('service_order_id')->nullable()->constrained('service_orders')->nullOnDelete();
            $table->string('code', 40)->unique(); // ART-2026-000001
            $table->string('title');
            $table->string('status', 40)->default('in_creation');
            // pending_briefing, in_creation, awaiting_approval, revision_requested, approved, released_for_production
            $table->unsignedInteger('current_version')->default(1);
            $table->foreignId('assigned_designer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('technical_notes')->nullable();
            $table->boolean('content_leak_flagged')->default(false);
            $table->text('content_leak_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('mockup_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mockup_id')->constrained('mockups')->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->string('version_code', 50)->unique(); // ART-2026-000001-V1
            $table->string('file_path')->nullable();
            $table->string('preview_path')->nullable();
            $table->foreignId('media_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->string('status', 30)->default('draft'); // draft, submitted, revision_requested, approved, released
            $table->boolean('client_accepted_terms')->default(false);
            $table->string('approved_by_name')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->string('approved_ip', 45)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['mockup_id', 'version_number']);
        });

        Schema::create('service_order_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_order_id')->constrained('service_orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role_type', 30)->default('production'); // design, production, management, installation
            $table->string('stage_name', 60)->nullable();
            $table->string('status', 30)->default('assigned'); // assigned, in_progress, paused, done, issue
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        Schema::create('work_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_order_id')->constrained('service_orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('action', 30); // start, pause, finish, issue, material_request, loss, photo
            $table->unsignedInteger('quantity_produced')->nullable();
            $table->text('loss_description')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['service_order_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_logs');
        Schema::dropIfExists('service_order_assignments');
        Schema::dropIfExists('mockup_versions');
        Schema::dropIfExists('mockups');

        Schema::table('service_orders', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropForeign(['order_id']);
            $table->dropForeign(['project_id']);
            $table->dropColumn([
                'company_id', 'code', 'order_id', 'project_id', 'priority',
                'qr_token', 'technical_instructions', 'destination_summary',
                'content_leak_flagged', 'content_leak_reason', 'deleted_at',
            ]);
        });

        Schema::dropIfExists('project_items');
        Schema::dropIfExists('project_points');
        Schema::dropIfExists('project_stretches');
        Schema::dropIfExists('project_imports');
        Schema::dropIfExists('projects');
    }
};
