<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Persian versions of numeric display fields to membership_plans.
     * Rollback: php artisan migrate:rollback --step=1
     */
    public function up(): void
    {
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->string('price_fa', 50)->nullable()->after('price')
                  ->comment('Persian display value of price e.g. ۳۹۹۹');
            $table->string('no_of_days_fa', 50)->nullable()->after('no_of_days')
                  ->comment('Persian display value of duration e.g. ۳۶۵');
            $table->string('trial_days_fa', 50)->nullable()->after('trial_days')
                  ->comment('Persian display value of trial days e.g. ۱۴');
            $table->string('monthly_price_fa', 50)->nullable()->after('monthly_price')
                  ->comment('Persian display value of monthly price e.g. ۳۳۳.۲۵');
        });
    }

    public function down(): void
    {
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->dropColumn([
                'price_fa',
                'no_of_days_fa',
                'trial_days_fa',
                'monthly_price_fa',
            ]);
        });
    }
};
