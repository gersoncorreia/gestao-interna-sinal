<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('brand_name')->default('SINAL');
            $table->string('brand_tagline')->default('Sinalização Vertical & Comunicação Visual');
            $table->string('hero_badge')->default('DNIT · CONTRAN · ABNT NBR 14644');
            $table->string('hero_title')->default('Sinalização Vertical Industrial do Projeto à Implantação em Campo');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_cta_primary')->default('Solicitar Orçamento Técnico');
            $table->string('hero_cta_secondary')->default('Falar no WhatsApp');
            $table->json('hero_stats')->nullable(); // [{"label": "...", "value": "..."}]
            $table->string('whatsapp_number', 30)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('cnpj', 24)->nullable();
            $table->json('social_links')->nullable();
            // Feature flags para ativar/desativar funcionalidades públicas da frente do site
            $table->json('feature_flags')->nullable();
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('landing_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('section_type', 40); // service, material, step, portfolio, faq
            $table->string('badge', 60)->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('meta')->nullable(); // ex: {"uf": "AC/RO", "durability": "10 anos", "scope": "..."}
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['company_id', 'section_type', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_blocks');
        Schema::dropIfExists('landing_settings');
    }
};
