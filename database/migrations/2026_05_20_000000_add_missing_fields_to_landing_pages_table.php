<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            if (!Schema::hasColumn('landing_pages', 'view_count')) {
                $table->integer('view_count')->default(0)->after('is_active');
            }
            if (!Schema::hasColumn('landing_pages', 'whatsapp_number')) {
                $table->string('whatsapp_number')->nullable()->after('cta_text');
            }
            if (!Schema::hasColumn('landing_pages', 'promo_code')) {
                $table->string('promo_code')->nullable()->after('cta_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->dropColumn(['view_count', 'whatsapp_number', 'promo_code']);
        });
    }
};
