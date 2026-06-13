<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bothering_issues', 'main_goals', 'special_occasion_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('bothering_issues')->nullable();
            $table->string('main_goals')->nullable();
            $table->unsignedBigInteger('special_occasion_id')->nullable();
        });
    }
};
