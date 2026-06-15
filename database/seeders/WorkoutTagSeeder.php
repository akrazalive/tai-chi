<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkoutTagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            // Goals
            ['name' => 'Weight Loss',            'category' => 'goal',             'value' => 'weight_loss',         'sort_order' => 1],
            ['name' => 'Weight Gain / Strength', 'category' => 'goal',             'value' => 'weight_gain',         'sort_order' => 2],
            ['name' => 'Improve Balance',        'category' => 'goal',             'value' => 'improve_balance',     'sort_order' => 3],
            ['name' => 'Stress Relief',          'category' => 'goal',             'value' => 'stress_relief',       'sort_order' => 4],
            ['name' => 'Flexibility & Mobility', 'category' => 'goal',             'value' => 'flexibility',         'sort_order' => 5],
            ['name' => 'Improve Energy',         'category' => 'goal',             'value' => 'improve_energy',      'sort_order' => 6],
            ['name' => 'Better Sleep',           'category' => 'goal',             'value' => 'better_sleep',        'sort_order' => 7],
            ['name' => 'Event Preparation',      'category' => 'goal',             'value' => 'event_prep',          'sort_order' => 8],

            // Health Conditions
            ['name' => 'Back Pain Safe',         'category' => 'health_condition', 'value' => 'back_pain',           'sort_order' => 1],
            ['name' => 'Joint Pain Safe',        'category' => 'health_condition', 'value' => 'joint_pain',          'sort_order' => 2],
            ['name' => 'High Blood Pressure',    'category' => 'health_condition', 'value' => 'high_blood_pressure', 'sort_order' => 3],
            ['name' => 'Chronic Fatigue Safe',   'category' => 'health_condition', 'value' => 'chronic_fatigue',     'sort_order' => 4],
            ['name' => 'Anxiety / Poor Sleep',   'category' => 'health_condition', 'value' => 'anxiety',             'sort_order' => 5],

            // Focus Areas
            ['name' => 'Core & Posture',         'category' => 'focus_area',       'value' => 'core_posture',        'sort_order' => 1],
            ['name' => 'Lower Body',             'category' => 'focus_area',       'value' => 'lower_body',          'sort_order' => 2],
            ['name' => 'Upper Body',             'category' => 'focus_area',       'value' => 'upper_body',          'sort_order' => 3],
            ['name' => 'Breathing & Lungs',      'category' => 'focus_area',       'value' => 'breathing',           'sort_order' => 4],
            ['name' => 'Mindfulness & Meditation','category' => 'focus_area',      'value' => 'mindfulness',         'sort_order' => 5],
            ['name' => 'Full Body Flow',         'category' => 'focus_area',       'value' => 'full_body',           'sort_order' => 6],
        ];

        foreach ($tags as &$tag) {
            $tag['status'] = 1;
            $tag['created_at'] = now();
            $tag['updated_at'] = now();
        }

        DB::table('workout_tags')->insertOrIgnore($tags);

        $this->command->info('WorkoutTagSeeder: ' . count($tags) . ' tags seeded.');
    }
}
