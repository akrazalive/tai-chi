<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Limit type: total OR per user
            $table->integer('send_public_notifications')->nullable()->default(1);
            $table->integer('send_renewal_reminder')->nullable()->default(1);
            $table->integer('send_new_voucher')->nullable()->default(1);
            $table->integer('voucher_expiry_reminder')->nullable()->default(1);
        });
    }

    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {

            $table->dropColumn([
                'user_cover_image'
            ]);
        });
    }
};