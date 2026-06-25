<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Persian (Farsi) fields to faqs table.
     * Rollback: php artisan migrate:rollback --step=1
     */
    public function up(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->text('question_fa')->nullable()->after('question')
                  ->comment('Persian translation of question');
            $table->text('answer_fa')->nullable()->after('answer')
                  ->comment('Persian translation of answer');
        });
    }

    public function down(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn(['question_fa', 'answer_fa']);
        });
    }
};
