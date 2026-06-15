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
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->string('discount_badge_text')->nullable();
            $table->decimal('monthly_price', 10, 2)->nullable();
            $table->dateTime('offer_end_date')->nullable();
            $table->tinyInteger('is_newcomer_gift')->default(0);
            $table->string('gift_banner_text')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->dropColumn([
                'discount_badge_text',
                'monthly_price',
                'offer_end_date',
                'is_newcomer_gift',
                'gift_banner_text'
            ]);
        });
    }
};
