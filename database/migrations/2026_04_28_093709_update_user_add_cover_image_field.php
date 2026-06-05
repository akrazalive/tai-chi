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
            $table->string('user_cover_image')
                ->nullable();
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