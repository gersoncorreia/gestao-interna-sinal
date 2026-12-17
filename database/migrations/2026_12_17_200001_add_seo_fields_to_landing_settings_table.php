<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_settings', function (Blueprint $table) {
            $table->string('seo_title', 160)->nullable()->after('brand_tagline');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->text('seo_keywords')->nullable()->after('seo_description');
            $table->string('seo_robots', 40)->default('index, follow')->after('seo_keywords');
            $table->string('og_image_path')->nullable()->after('seo_robots');
            $table->string('favicon_path')->nullable()->after('og_image_path');
            $table->string('google_analytics_id', 40)->nullable()->after('favicon_path');
            $table->string('meta_pixel_id', 40)->nullable()->after('google_analytics_id');
        });
    }

    public function down(): void
    {
        Schema::table('landing_settings', function (Blueprint $table) {
            $table->dropColumn([
                'seo_title', 'seo_description', 'seo_keywords', 'seo_robots',
                'og_image_path', 'favicon_path', 'google_analytics_id', 'meta_pixel_id',
            ]);
        });
    }
};
