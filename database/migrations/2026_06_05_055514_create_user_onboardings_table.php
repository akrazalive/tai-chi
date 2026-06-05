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
        Schema::create('user_onboardings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->tinyInteger('gender')->comment('1-Male, 2-Female, 3-Others')->nullable();
            $table->json('target_zones')->nullable();
            $table->json('avoid_training_zones')->nullable();
            $table->decimal('height', 8, 2)->nullable();
            $table->string('height_unit')->nullable();
            $table->decimal('current_weight', 8, 2)->nullable();
            $table->string('weight_unit')->nullable();
            $table->decimal('target_weight', 8, 2)->nullable();
            $table->integer('age')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_onboardings');
    }
};
