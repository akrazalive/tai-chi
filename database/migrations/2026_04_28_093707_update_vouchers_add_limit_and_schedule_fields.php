<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {

            // Limit type: total OR per user
            $table->string('voucher_limit_type')
                ->nullable()
                ->after('per_piece_price');

            // Per user limit
            $table->integer('per_user_limit')
                ->nullable()
                ->after('voucher_limit_type');

            // Start date
            $table->date('start_date')
                ->nullable()
                ->after('per_user_limit');

            // Minimum validity months (default 3)
            $table->integer('min_validity_months')
                ->default(3)
                ->after('start_date');
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {

            $table->dropColumn([
                'voucher_limit_type',
                'per_user_limit',
                'start_date',
                'min_validity_months'
            ]);
        });
    }
};