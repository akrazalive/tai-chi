<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('body_types', function (Blueprint $table) {
            $table->tinyInteger('gender')->default(1)->comment('1:Male, 2:Female, 3:Others')->after('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('body_types', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};
