<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\WorkoutRecommendationEngine;
use Illuminate\Console\Command;

class GenerateUserPlan extends Command
{
    protected $signature = 'plan:generate {user_id : The ID of the user to generate a plan for}';
    protected $description = 'Generate or regenerate a personalized 30-day workout plan for a user';

    public function handle(): int
    {
        $userId = $this->argument('user_id');
        $user = User::find($userId);

        if (!$user) {
            $this->error("User #{$userId} not found.");
            return 1;
        }

        $this->info("Generating plan for user #{$userId} ({$user->name})...");

        try {
            $engine = new WorkoutRecommendationEngine($user);
            $engine->generate();
            $this->info("Plan generated successfully.");
        } catch (\Throwable $e) {
            $this->error("Plan generation failed: " . $e->getMessage());
            \Log::error("GenerateUserPlan command failed for user #{$userId}: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
