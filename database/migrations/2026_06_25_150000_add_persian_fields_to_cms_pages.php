<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Persian (Farsi) language fields to cms_pages table.
     * Rollback: php artisan migrate:rollback --step=1
     */
    public function up(): void
    {
        Schema::table('cms_pages', function (Blueprint $table) {
            $table->string('title_fa', 255)->nullable()->after('title')
                  ->comment('Persian translation of title');
            $table->longText('description_fa')->nullable()->after('description')
                  ->comment('Persian translation of description');
        });
    }

    public function down(): void
    {
        Schema::table('cms_pages', function (Blueprint $table) {
            $table->dropColumn(['title_fa', 'description_fa']);
        });
    }
};
