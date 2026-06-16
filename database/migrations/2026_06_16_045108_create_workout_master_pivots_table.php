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
        Schema::create('workout_main_goals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workout_id');
            $table->unsignedBigInteger('main_goal_id');
            $table->timestamps();

            $table->foreign('workout_id')->references('id')->on('workouts')->onDelete('cascade');
            $table->foreign('main_goal_id')->references('id')->on('main_goals')->onDelete('cascade');
            $table->unique(['workout_id', 'main_goal_id']);
        });

        Schema::create('workout_bothering_issues', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workout_id');
            $table->unsignedBigInteger('bothering_issue_id');
            $table->timestamps();

            $table->foreign('workout_id')->references('id')->on('workouts')->onDelete('cascade');
            $table->foreign('bothering_issue_id')->references('id')->on('bothering_issues')->onDelete('cascade');
            $table->unique(['workout_id', 'bothering_issue_id']);
        });

        Schema::create('workout_special_occasions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workout_id');
            $table->unsignedBigInteger('special_occasion_id');
            $table->timestamps();

            $table->foreign('workout_id')->references('id')->on('workouts')->onDelete('cascade');
            $table->foreign('special_occasion_id')->references('id')->on('special_occasions')->onDelete('cascade');
            $table->unique(['workout_id', 'special_occasion_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_special_occasions');
        Schema::dropIfExists('workout_bothering_issues');
        Schema::dropIfExists('workout_main_goals');
    }
};
