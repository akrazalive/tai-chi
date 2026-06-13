<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('temp_users', function (Blueprint $table) {
            $table->string('temp_token')->nullable()->after('id')->unique();
            $table->integer('current_step')->default(1)->after('temp_token');
            $table->json('onboarding_data')->nullable()->after('current_step');
        });
    }

    public function down(): void
    {
        Schema::table('temp_users', function (Blueprint $table) {
            $table->dropColumn(['temp_token', 'current_step', 'onboarding_data']);
        });
    }
};
