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
        Schema::table('user_onboardings', function (Blueprint $table) {
            $table->string('gentle_flow_rating')->nullable()->after('age');
            $table->string('breathing_rating')->nullable()->after('gentle_flow_rating');
            $table->string('balance_rating')->nullable()->after('breathing_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_onboardings', function (Blueprint $table) {
            $table->dropColumn(['gentle_flow_rating', 'breathing_rating', 'balance_rating']);
        });
    }
};
