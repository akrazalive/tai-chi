<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Persian fields to exercises table.
     * Rollback: php artisan migrate:rollback --step=1
     */
    public function up(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->string('group_name_fa', 255)->nullable()->after('group_name')
                  ->comment('Persian translation of group name');
            $table->string('title_fa', 255)->nullable()->after('title')
                  ->comment('Persian translation of exercise title');
            $table->json('instructions_fa')->nullable()->after('instructions')
                  ->comment('Persian translation of instructions array');
        });
    }

    public function down(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->dropColumn(['group_name_fa', 'title_fa', 'instructions_fa']);
        });
    }
};
