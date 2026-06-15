<?php

namespace App\Services;

use App\Models\User;
use App\Models\Workout;
use App\Models\UserDailyPlan;
use App\Models\TrainingFrequency;
use App\Models\WorkoutDuration;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * WorkoutRecommendationEngine
 *
 * Generates a personalized 30-day workout plan for a user based on their
 * onboarding profile. Uses a Rule Engine (scoring) approach.
 *
 * Scoring breakdown (max 100 pts per workout):
 *   - GoalMatch:         40 pts  (+10 per matching goal tag, up to 4)
 *   - DifficultyMatch:   25 pts  (based on tai_chi_familiarity + training_frequency)
 *   - HealthMatch:       20 pts  (+10 per matching health_condition tag)
 *   - DurationMatch:     10 pts  (preferred duration matches workout range)
 *   - SpecialOccasion:    5 pts  (user has occasion + workout has event tag)
 *
 * 30-Day Structure:
 *   Phase 1 (Days 1–10):  Foundation workouts + rest on Days 3, 7
 *   Phase 2 (Days 11–20): Building workouts + rest on Day 14
 *   Phase 3 (Days 21–30): Flow workouts + rest on Day 28
 *   Workouts repeat if not enough tagged workouts exist.
 */
class WorkoutRecommendationEngine
{
    /**
     * The user to generate the plan for.
     */
    private User $user;

    /**
     * Derived user profile for scoring (pre-calculated once, reused).
     */
    private array $profile = [];

    /**
     * Rest days map: phase => [day_numbers_within_phase]
     * Day numbers are relative within each 10-day phase.
     */
    private const REST_DAY_MAP = [
        'phase_1' => [3, 7],   // Days 3 and 7 of phase 1 (absolute: 3, 7)
        'phase_2' => [4],      // Day 14 (4th day within phase 2)
        'phase_3' => [8],      // Day 28 (8th day within phase 3)
    ];

    /**
     * Daily focus notes - rotated through to give variety on repeated workouts.
     */
    private const DAILY_NOTES = [
        'Focus on your breathing rhythm today.',
        'Pay attention to your posture and alignment.',
        'Move slowly and feel each transition.',
        'Stay mindful — connect breath to movement.',
        'Focus on balance and core stability.',
        'Let your movements flow naturally.',
        'Visualize energy flowing through your body.',
        'Focus on the quality of movement, not speed.',
        'Today, notice where your body feels tension.',
        'Keep your movements soft and relaxed.',
    ];

    public function __construct(User $user)
    {
        $this->user = $user->loadMissing([
            'onboarding', 'bothering_issues', 'main_goals', 'special_occasions',
            'trainingFrequency', 'workoutDuration', 'taiChiFamiliarity',
        ]);
        $this->profile = $this->buildProfile();
    }

    /**
     * Generate and persist the 30-day plan for the user.
     * If a plan already exists (regeneration), it is wiped and rebuilt.
     */
    public function generate(): void
    {
        DB::transaction(function () {
            // Clear existing plan for this user (regeneration support)
            UserDailyPlan::where('user_id', $this->user->id)->delete();

            $schedule = $this->buildSchedule();
            $signupDate = Carbon::now();

            $inserts = [];
            foreach ($schedule as $dayNumber => $item) {
                $inserts[] = [
                    'user_id'        => $this->user->id,
                    'day_number'     => $dayNumber,
                    'workout_id'     => $item['workout_id'],
                    'status'         => 'pending',
                    'scheduled_date' => $signupDate->copy()->addDays($dayNumber - 1)->toDateString(),
                    'daily_note'     => $item['note'],
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }

            UserDailyPlan::insert($inserts);
        });

        Log::info("WorkoutRecommendationEngine: Generated 30-day plan for user #{$this->user->id}");
    }

    /**
     * Build the full 30-day schedule array.
     * Returns: [ day_number => ['workout_id' => int|null, 'note' => string] ]
     */
    private function buildSchedule(): array
    {
        $phases = ['phase_1', 'phase_2', 'phase_3'];
        $schedule = [];
        $globalDay = 1;

        foreach ($phases as $phaseIndex => $phase) {
            $restDaysInPhase = self::REST_DAY_MAP[$phase];
            $scoredWorkouts = $this->getScoredWorkoutsForPhase($phase);
            $workoutPool = array_values($scoredWorkouts); // reset keys
            $noteIndex = 0;

            for ($dayInPhase = 1; $dayInPhase <= 10; $dayInPhase++) {
                if (in_array($dayInPhase, $restDaysInPhase)) {
                    // Rest day
                    $schedule[$globalDay] = ['workout_id' => null, 'note' => 'Take a break today. Light stretching or walking is fine.'];
                } else {
                    if (empty($workoutPool)) {
                        // No tagged workouts at all — fallback to any active workout
                        $fallback = Workout::where('status', 1)->inRandomOrder()->first();
                        $schedule[$globalDay] = [
                            'workout_id' => $fallback?->id,
                            'note' => self::DAILY_NOTES[$noteIndex % count(self::DAILY_NOTES)],
                        ];
                    } else {
                        // Cycle through the scored pool (repeats if needed)
                        $poolIndex = ($noteIndex) % count($workoutPool);
                        $schedule[$globalDay] = [
                            'workout_id' => $workoutPool[$poolIndex]['id'],
                            'note' => self::DAILY_NOTES[$noteIndex % count(self::DAILY_NOTES)],
                        ];
                    }
                    $noteIndex++;
                }
                $globalDay++;
            }
        }

        return $schedule;
    }

    /**
     * Score all active workouts tagged to a specific phase, return sorted DESC.
     */
    private function getScoredWorkoutsForPhase(string $phase): array
    {
        $workouts = Workout::where('status', 1)
            ->where('phase', $phase)
            ->with('tags')
            ->get();

        $scored = [];
        foreach ($workouts as $workout) {
            $scored[] = [
                'id'    => $workout->id,
                'score' => $this->scoreWorkout($workout),
            ];
        }

        usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);

        return $scored;
    }

    /**
     * Score a single workout against the user's profile.
     */
    private function scoreWorkout(Workout $workout): int
    {
        $score = 0;

        // --- 1. Goal Match (max 40 pts) ---
        $goalTags = $workout->getTagsByCategory('goal');
        $userGoals = $this->profile['goal_values'];
        foreach ($userGoals as $userGoal) {
            if (in_array($userGoal, $goalTags)) {
                $score += 10;
            }
        }
        $score = min($score, 40); // cap

        // --- 2. Difficulty Match (max 25 pts) ---
        $intensityTag = $workout->intensity; // 'low' | 'moderate' | 'high'
        $preferredIntensity = $this->profile['preferred_intensity'];
        if ($intensityTag === $preferredIntensity) {
            $score += 25;
        } elseif (
            ($preferredIntensity === 'low'      && $intensityTag === 'moderate') ||
            ($preferredIntensity === 'moderate' && in_array($intensityTag, ['low', 'high']))
        ) {
            $score += 10;
        }

        // --- 3. Health Condition Match (max 20 pts) ---
        $healthTags = $workout->getTagsByCategory('health_condition');
        $userConditions = $this->profile['health_conditions'];
        foreach ($userConditions as $condition) {
            if (in_array($condition, $healthTags)) {
                $score += 10;
            }
        }
        $score = min($score, $score); // no separate cap — health adds on top

        // --- 4. Duration Match (max 10 pts) ---
        $workoutDurationSeconds = $workout->duration_seconds ?: ($workout->duration_mins * 60);
        $preferredSeconds = $this->profile['preferred_duration_seconds'];
        if ($preferredSeconds > 0) {
            $diff = abs($workoutDurationSeconds - $preferredSeconds);
            if ($diff <= 120)       $score += 10; // within 2 minutes
            elseif ($diff <= 300)   $score += 5;  // within 5 minutes
        }

        // --- 5. Special Occasion Boost (max 5 pts) ---
        if ($this->profile['has_special_occasion']) {
            $goalTags = $workout->getTagsByCategory('goal');
            if (in_array('event_prep', $goalTags)) {
                $score += 5;
            }
        }

        return $score;
    }

    /**
     * Pre-calculate and cache the user's profile for scoring.
     */
    private function buildProfile(): array
    {
        $user = $this->user;

        // User's main goals → map to tag values
        $goalValues = $user->main_goals->map(function ($goal) {
            return strtolower(str_replace([' ', '-', '&'], '_', $goal->title));
        })->toArray();

        // User's health conditions from bothering_issues → map to tag values
        $healthConditions = $user->bothering_issues->map(function ($issue) {
            return strtolower(str_replace([' ', '-', '&'], '_', $issue->title));
        })->toArray();

        // Derive preferred intensity from familiarity + training frequency
        $preferredIntensity = $this->derivePreferredIntensity();

        // Derive preferred duration in seconds from WorkoutDuration record
        $preferredDurationSeconds = 0;
        if ($user->workoutDuration) {
            // WorkoutDuration title is like "10 Mins", "20 Mins" etc.
            preg_match('/(\d+)/', $user->workoutDuration->title ?? '', $matches);
            $preferredDurationSeconds = isset($matches[1]) ? (int)$matches[1] * 60 : 0;
        }

        // Special occasions
        $hasSpecialOccasion = $user->special_occasions->isNotEmpty();

        return [
            'goal_values'                => $goalValues,
            'health_conditions'          => $healthConditions,
            'preferred_intensity'        => $preferredIntensity,
            'preferred_duration_seconds' => $preferredDurationSeconds,
            'has_special_occasion'       => $hasSpecialOccasion,
        ];
    }

    /**
     * Derive preferred workout intensity from Tai Chi familiarity and training frequency.
     */
    private function derivePreferredIntensity(): string
    {
        $familiarityTitle = strtolower($this->user->taiChiFamiliarity->title ?? '');
        $frequencyTitle   = strtolower($this->user->trainingFrequency->title ?? '');

        // Start with a base from familiarity
        if (str_contains($familiarityTitle, 'beginner') || str_contains($familiarityTitle, 'never')) {
            $base = 'low';
        } elseif (str_contains($familiarityTitle, 'intermediate') || str_contains($familiarityTitle, 'some')) {
            $base = 'moderate';
        } else {
            $base = 'high';
        }

        // Adjust down if they rarely exercise
        if (str_contains($frequencyTitle, 'rarely') || str_contains($frequencyTitle, 'never')) {
            if ($base === 'moderate') $base = 'low';
            if ($base === 'high')     $base = 'moderate';
        }

        return $base;
    }
}
