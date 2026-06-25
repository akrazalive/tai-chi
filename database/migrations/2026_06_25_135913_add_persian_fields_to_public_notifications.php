<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Persian (Farsi) fields to public_notifications table.
     * Rollback: php artisan migrate:rollback --step=1
     */
    public function up(): void
    {
        Schema::table('public_notifications', function (Blueprint $table) {
            $table->string('title_fa', 255)->nullable()->after('title')
                  ->comment('Persian translation of title');
            $table->text('description_fa')->nullable()->after('description')
                  ->comment('Persian translation of description');
        });
    }

    public function down(): void
    {
        Schema::table('public_notifications', function (Blueprint $table) {
            $table->dropColumn(['title_fa', 'description_fa']);
        });
    }
};
