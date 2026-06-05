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
            $table->string('average_saving_amount')->nullable()->default(200);
            
        });
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {

            $table->dropColumn([
                'average_saving_amount'
            ]);
        });
    }
};