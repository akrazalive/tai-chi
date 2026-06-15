<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_daily_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('day_number'); // 1–30
            $table->unsignedBigInteger('workout_id')->nullable(); // null = rest day
            $table->enum('status', ['pending', 'completed', 'skipped'])->default('pending');
            $table->date('scheduled_date')->nullable(); // signup_date + day_number
            $table->timestamp('completed_at')->nullable();
            $table->text('daily_note')->nullable(); // e.g. "Focus on breathing today"
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('workout_id')->references('id')->on('workouts')->onDelete('set null');
            $table->index(['user_id', 'day_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_daily_plans');
    }
};
