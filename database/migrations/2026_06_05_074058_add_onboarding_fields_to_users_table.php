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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('body_type_id')->nullable();
            $table->string('bothering_issues')->nullable(); // comma-separated or json
            $table->string('main_goals')->nullable(); // comma-separated or json
            $table->unsignedBigInteger('best_shape_id')->nullable();
            $table->unsignedBigInteger('weight_change_id')->nullable();
            $table->unsignedBigInteger('tai_chi_familiarity_id')->nullable();
            $table->unsignedBigInteger('workout_preference_id')->nullable();
            $table->unsignedBigInteger('training_frequency_id')->nullable();
            $table->unsignedBigInteger('workout_duration_id')->nullable();
            $table->unsignedBigInteger('water_intake_id')->nullable();
            $table->unsignedBigInteger('energy_level_id')->nullable();
            $table->unsignedBigInteger('sleep_hour_id')->nullable();
            $table->unsignedBigInteger('special_occasion_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'body_type_id',
                'bothering_issues',
                'main_goals',
                'best_shape_id',
                'weight_change_id',
                'tai_chi_familiarity_id',
                'workout_preference_id',
                'training_frequency_id',
                'workout_duration_id',
                'water_intake_id',
                'energy_level_id',
                'sleep_hour_id',
                'special_occasion_id'
            ]);
        });
    }
};
