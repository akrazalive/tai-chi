<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('voucher_redemption_codes', function (Blueprint $table) {
            $table->string('order_number', 20)->nullable()->after('code');
        });

        Schema::table('voucher_redemptions', function (Blueprint $table) {
            $table->string('order_number', 20)->nullable()->after('qr_code_string');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voucher_redemption_codes', function (Blueprint $table) {
            $table->dropColumn('order_number');
        });

        Schema::table('voucher_redemptions', function (Blueprint $table) {
            $table->dropColumn('order_number');
        });
    }
};
