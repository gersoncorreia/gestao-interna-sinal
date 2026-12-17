<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_settings', function (Blueprint $table) {
            $table->json('home_content')->nullable()->after('hero_stats');
            $table->json('grafica_content')->nullable()->after('home_content');
            $table->string('home_hero_image', 255)->nullable()->after('favicon_path');
            $table->string('signage_hero_image', 255)->nullable()->after('home_hero_image');
            $table->string('grafica_hero_image', 255)->nullable()->after('signage_hero_image');
        });

        Schema::table('landing_blocks', function (Blueprint $table) {
            $table->string('page_key', 24)->default('sinalizacao')->after('company_id');
            $table->string('image_path', 255)->nullable()->after('description');
            $table->index(['company_id', 'page_key', 'section_type', 'active'], 'landing_blocks_page_section_idx');
        });
    }

    public function down(): void
    {
        Schema::table('landing_blocks', function (Blueprint $table) {
            $table->dropIndex('landing_blocks_page_section_idx');
            $table->dropColumn(['page_key', 'image_path']);
        });

        Schema::table('landing_settings', function (Blueprint $table) {
            $table->dropColumn([
                'home_content',
                'grafica_content',
                'home_hero_image',
                'signage_hero_image',
                'grafica_hero_image',
            ]);
        });
    }
};
