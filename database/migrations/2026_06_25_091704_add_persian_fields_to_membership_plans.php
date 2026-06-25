<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Persian (Farsi) language fields to membership_plans.
     * Rollback: php artisan migrate:rollback --step=1
     */
    public function up(): void
    {
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->string('title_fa', 255)->nullable()->after('title')
                  ->comment('Persian translation of title');
            $table->string('subtitle_fa', 255)->nullable()->after('subtitle')
                  ->comment('Persian translation of subtitle');
            $table->text('description_fa')->nullable()->after('description')
                  ->comment('Persian translation of description');
            $table->string('discount_badge_text_fa', 255)->nullable()->after('discount_badge_text')
                  ->comment('Persian translation of discount badge text');
            $table->string('gift_banner_text_fa', 255)->nullable()->after('gift_banner_text')
                  ->comment('Persian translation of gift banner text');
        });
    }

    /**
     * Reverse — drops all Persian columns cleanly.
     */
    public function down(): void
    {
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->dropColumn([
                'title_fa',
                'subtitle_fa',
                'description_fa',
                'discount_badge_text_fa',
                'gift_banner_text_fa',
            ]);
        });
    }
};
