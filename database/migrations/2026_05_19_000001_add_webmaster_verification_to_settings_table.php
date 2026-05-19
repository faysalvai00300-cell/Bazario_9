<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'google_site_verification')) {
                $table->string('google_site_verification')->nullable()->after('seo_meta_keywords');
            }
            if (!Schema::hasColumn('settings', 'bing_site_verification')) {
                $table->string('bing_site_verification')->nullable()->after('google_site_verification');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumnIfExists('google_site_verification');
            $table->dropColumnIfExists('bing_site_verification');
        });
    }
};
