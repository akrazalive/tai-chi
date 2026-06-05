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
        Schema::table('vendor_details', function (Blueprint $table) {
            $table->unsignedBigInteger('food_hygiene_rating_id')->nullable()->after('food_hygiene_rating');
            $table->tinyInteger('need_for_approval')->default(1)->comment('1=Pending Approval, 0=Approved');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_details', function (Blueprint $table) {
            $table->dropColumn(['food_hygiene_rating_id', 'need_for_approval']);
        });
    }
};
