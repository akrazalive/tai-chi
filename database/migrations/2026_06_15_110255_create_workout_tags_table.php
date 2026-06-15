<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workout_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // category: 'goal' | 'health_condition' | 'focus_area' | 'phase' | 'intensity'
            $table->string('category');
            $table->string('value')->nullable()->comment('machine-readable key, e.g. weight_loss, phase_1, low');
            $table->integer('sort_order')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_tags');
    }
};
