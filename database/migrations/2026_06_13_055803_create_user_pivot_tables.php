<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_bothering_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('bothering_issue_id');
            $table->timestamps();
        });

        Schema::create('user_main_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('main_goal_id');
            $table->timestamps();
        });

        Schema::create('user_special_occasions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('special_occasion_id');
            $table->timestamps();
        });

        Schema::create('user_target_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('target_zone_id');
            $table->timestamps();
        });

        Schema::create('user_avoid_training_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('avoid_training_zone_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_bothering_issues');
        Schema::dropIfExists('user_main_goals');
        Schema::dropIfExists('user_special_occasions');
        Schema::dropIfExists('user_target_zones');
        Schema::dropIfExists('user_avoid_training_zones');
    }
};
