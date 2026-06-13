<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sleep_hours', function (Blueprint $table) {
            $table->integer('min_hours')->nullable()->after('title');
            $table->integer('max_hours')->nullable()->after('min_hours');
        });
    }

    public function down(): void
    {
        Schema::table('sleep_hours', function (Blueprint $table) {
            $table->dropColumn(['min_hours', 'max_hours']);
        });
    }
};
