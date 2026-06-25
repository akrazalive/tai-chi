<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Persian (Farsi) language fields to all master tables.
     * Rollback: php artisan migrate:rollback --step=1
     */
    public function up(): void
    {
        // title_fa only
        $titleOnlyTables = [
            'body_types',
            'bothering_issues',
            'main_goals',
            'best_shapes',
            'weight_changes',
            'tai_chi_familiarities',
            'workout_preferences',
            'training_frequencies',
            'water_intakes',
            'energy_levels',
            'special_occasions',
        ];

        foreach ($titleOnlyTables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->string('title_fa', 255)->nullable()->after('title')
                  ->comment('Persian translation of title');
            });
        }

        // workout_durations: title_fa + duration_mins_fa
        Schema::table('workout_durations', function (Blueprint $table) {
            $table->string('title_fa', 255)->nullable()->after('title')
                  ->comment('Persian translation of title');
            $table->string('duration_mins_fa', 50)->nullable()->after('duration_mins')
                  ->comment('Persian display value of duration e.g. ۳۰');
        });

        // sleep_hours: title_fa + min_hours_fa + max_hours_fa
        Schema::table('sleep_hours', function (Blueprint $table) {
            $table->string('title_fa', 255)->nullable()->after('title')
                  ->comment('Persian translation of title');
            $table->string('min_hours_fa', 50)->nullable()->after('min_hours')
                  ->comment('Persian display value of min hours');
            $table->string('max_hours_fa', 50)->nullable()->after('max_hours')
                  ->comment('Persian display value of max hours');
        });
    }

    public function down(): void
    {
        $titleOnlyTables = [
            'body_types', 'bothering_issues', 'main_goals', 'best_shapes',
            'weight_changes', 'tai_chi_familiarities', 'workout_preferences',
            'training_frequencies', 'water_intakes', 'energy_levels', 'special_occasions',
        ];

        foreach ($titleOnlyTables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropColumn('title_fa');
            });
        }

        Schema::table('workout_durations', function (Blueprint $table) {
            $table->dropColumn(['title_fa', 'duration_mins_fa']);
        });

        Schema::table('sleep_hours', function (Blueprint $table) {
            $table->dropColumn(['title_fa', 'min_hours_fa', 'max_hours_fa']);
        });
    }
};
