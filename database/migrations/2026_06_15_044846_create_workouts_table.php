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
        Schema::create('workouts', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->integer('duration_mins')->nullable()->default(0);
            $table->integer('calories_burn_estimate')->nullable()->default(0);
            $table->string('difficulty_level')->nullable();
            $table->string('thumbnail_image')->nullable();
            $table->string('video_url')->nullable();
            $table->tinyInteger('is_premium')->default(0);
            $table->tinyInteger('is_new')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workouts');
    }
};
