<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drive_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name')->default('Google Drive Principal');
            $table->string('provider', 40)->default('google_drive');
            $table->string('status', 30)->default('disconnected'); // disconnected, connected, paused, error, demo_local
            $table->string('account_email')->nullable();
            $table->text('access_token_encrypted')->nullable();
            $table->text('refresh_token_encrypted')->nullable();
            $table->timestamp('token_expires_at')->nullable();
            $table->boolean('read_only')->default(true);
            $table->timestamp('last_sync_at')->nullable();
            $table->string('last_sync_status', 30)->nullable();
            $table->text('last_error')->nullable();
            $table->string('sync_cursor')->nullable();
            $table->foreignId('configured_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('drive_allowed_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drive_connection_id')->constrained('drive_connections')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('drive_folder_id');
            $table->string('name');
            $table->string('category', 40)->default('signage_models'); // logos, signage_models, project_arts, other
            $table->string('scope_type', 30)->default('company');      // company, customer, contract, project
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamp('last_indexed_at')->nullable();
            $table->timestamps();

            $table->unique(['drive_connection_id', 'drive_folder_id']);
        });

        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('drive_connection_id')->nullable()->constrained('drive_connections')->nullOnDelete();
            $table->foreignId('drive_allowed_folder_id')->nullable()->constrained('drive_allowed_folders')->nullOnDelete();
            $table->string('drive_file_id')->nullable();
            $table->string('original_name');
            $table->string('mime_type', 120)->nullable();
            $table->string('extension', 20)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('asset_kind', 30)->default('reference_image'); // editable, reference_image, client_proof, print_ready
            $table->string('category', 40)->default('signage_models');    // logos, signage_models, project_arts, other
            $table->string('reference_code', 80)->nullable();
            $table->string('normalized_code', 80)->nullable();
            $table->string('variant', 60)->nullable();
            $table->string('revision', 30)->default('R0');
            $table->string('description')->nullable();
            $table->string('dimensions_text', 80)->nullable();
            $table->decimal('width_mm', 10, 2)->nullable();
            $table->decimal('height_mm', 10, 2)->nullable();
            $table->string('unit', 20)->default('mm');
            $table->string('shape', 30)->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('logo_variant', 40)->nullable(); // colorida, monocromatica, negativa
            $table->boolean('is_default_logo')->default(false);
            $table->string('preview_path')->nullable();
            $table->string('local_frozen_path')->nullable();
            $table->string('content_hash', 128)->nullable();
            $table->timestamp('drive_modified_at')->nullable();
            $table->string('availability_status', 30)->default('available'); // available, unavailable, needs_review
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->boolean('is_reusable_standard')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'normalized_code']);
            $table->index(['company_id', 'customer_id', 'category']);
            $table->index(['drive_connection_id', 'drive_file_id']);
        });

        Schema::create('media_asset_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_asset_id')->constrained('media_assets')->cascadeOnDelete();
            $table->string('version_label', 40);
            $table->string('drive_revision_id')->nullable();
            $table->string('original_name');
            $table->string('file_path')->nullable();
            $table->string('preview_path')->nullable();
            $table->string('content_hash', 128)->nullable();
            $table->unsignedInteger('page_number')->nullable();
            $table->string('board_label', 60)->nullable();
            $table->boolean('is_approved_for_production')->default(false);
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('reference_aliases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('media_asset_id')->constrained('media_assets')->cascadeOnDelete();
            $table->string('alias_code', 80);
            $table->string('normalized_alias', 80);
            $table->string('source_type', 30)->default('internal'); // internal, customer, project, norm
            $table->unsignedBigInteger('scope_customer_id')->nullable();
            $table->unsignedBigInteger('scope_project_id')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['company_id', 'normalized_alias']);
        });

        Schema::create('asset_bindings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('bindable_type');
            $table->unsignedBigInteger('bindable_id');
            $table->foreignId('media_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('media_asset_version_id')->nullable()->constrained('media_asset_versions')->nullOnDelete();
            $table->string('requested_code', 80);
            $table->string('normalized_code', 80);
            $table->string('status', 40)->default('sem_referencia');
            // sem_referencia, candidato_encontrado, aguardando_escolha, vinculado, divergente, atualizacao_disponivel, origem_indisponivel
            $table->json('match_criteria')->nullable();
            $table->text('divergence_notes')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['bindable_type', 'bindable_id']);
            $table->index(['company_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_bindings');
        Schema::dropIfExists('reference_aliases');
        Schema::dropIfExists('media_asset_versions');
        Schema::dropIfExists('media_assets');
        Schema::dropIfExists('drive_allowed_folders');
        Schema::dropIfExists('drive_connections');
    }
};
