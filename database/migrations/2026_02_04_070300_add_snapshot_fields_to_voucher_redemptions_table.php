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
        Schema::table('voucher_redemptions', function (Blueprint $table) {
            $table->string('voucher_title')->after('voucher_id')->nullable();
            $table->string('offer_type')->after('voucher_title')->nullable();
            $table->decimal('discount_value', 15, 2)->after('offer_type')->nullable();
            $table->decimal('per_piece_price', 15, 2)->after('discount_value')->nullable();
            $table->text('qr_code_string')->after('per_piece_price')->nullable();
            $table->decimal('amount_saved', 15, 2)->after('amount_paid')->nullable();
            $table->renameColumn('amount_paid', 'bill_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voucher_redemptions', function (Blueprint $table) {
            $table->renameColumn('bill_amount', 'amount_paid');
            $table->dropColumn(['voucher_title', 'offer_type', 'discount_value', 'per_piece_price', 'qr_code_string', 'amount_saved']);
        });
    }
};
