<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            // Progression phase for plan assignment
            $table->enum('phase', ['phase_1', 'phase_2', 'phase_3'])->nullable()->after('status');
            // Intensity classification (separate from difficulty_level)
            $table->enum('intensity', ['low', 'moderate', 'high'])->nullable()->after('phase');
        });
    }

    public function down(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            $table->dropColumn(['phase', 'intensity']);
        });
    }
};
