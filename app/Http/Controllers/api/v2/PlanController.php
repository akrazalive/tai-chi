<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserDailyPlan;
use App\Services\WorkoutRecommendationEngine;
use Illuminate\Support\Facades\Validator;

class PlanController extends Controller
{
    /**
     * Returns the 30-day plan grid overview.
     * No locking — all days are accessible.
     */
    public function overview(Request $request)
    {
        $status = "0"; $message = ""; $o_data = []; $errors = [];

        try {
            $validator = Validator::make($request->all(), ['access_token' => 'required']);
            if ($validator->fails()) {
                $message = "Please fix the form errors.";
                $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                if (!$user_id) return $this->unauthorizedResponse();

                // Gating: user must have active plan or trial
                if (!$this->hasActivePlanOrTrial($user_id)) {
                    $message = "Please subscribe to a plan to access your 30-day program.";
                } else {
                    $plans = UserDailyPlan::where('user_id', $user_id)
                        ->orderBy('day_number')
                        ->with('workout:id,title,thumbnail_image,duration_seconds,difficulty_level,phase,intensity')
                        ->get();

                    if ($plans->isEmpty()) {
                        $message = "Your plan is being generated. Please check back shortly.";
                        $status = "2"; // special status for "not ready yet"
                    } else {
                        $days = $plans->map(function ($plan) {
                            $isRestDay = is_null($plan->workout_id);
                            $workout = $plan->workout;
                            $thumbUrl = $workout && $workout->thumbnail_image
                                ? get_uploaded_image_url($workout->thumbnail_image, 'workout_image_upload_dir')
                                : null;

                            $durationSecs = $workout->duration_seconds ?? 0;
                            $durationDisplay = $durationSecs > 0 ? floor($durationSecs / 60) . ' Mins' : '';

                            return [
                                'day_number'       => $plan->day_number,
                                'status'           => $plan->status,
                                'is_rest_day'      => $isRestDay ? '1' : '0',
                                'scheduled_date'   => $plan->scheduled_date?->format('Y-m-d'),
                                'completed_at'     => $plan->completed_at?->format('Y-m-d H:i:s'),
                                'workout_id'       => (string)($plan->workout_id ?? ''),
                                'workout_title'    => $isRestDay ? 'Rest Day' : ($workout->title ?? ''),
                                'thumbnail_url'    => $thumbUrl,
                                'duration_display' => $durationDisplay,
                                'calories_burn_estimate' => $workout->calories_burn_estimate ?? 0,
                                'difficulty_level' => $workout->difficulty_level ?? '',
                                'phase'            => $workout->phase ?? '',
                                'daily_note'       => $plan->daily_note ?? '',
                            ];
                        });

                        // Group into 3 stages (Days 1-10, 11-20, 21-30)
                        $stages = [
                            [
                                'stage_title' => 'Stage 1: Start Easily',
                                'days' => $days->whereBetween('day_number', [1, 10])->values()
                            ],
                            [
                                'stage_title' => 'Stage 2: Improve Balance',
                                'days' => $days->whereBetween('day_number', [11, 20])->values()
                            ],
                            [
                                'stage_title' => 'Stage 3: Build Strength',
                                'days' => $days->whereBetween('day_number', [21, 30])->values()
                            ]
                        ];

                        $completed = $plans->where('status', 'completed')->count();

                        $o_data['stages'] = $stages;
                        $o_data['summary'] = [
                            'total_days'      => 30,
                            'completed_days'  => $completed,
                            'completion_pct'  => (string) round(($completed / 30) * 100, 1),
                            'current_streak'  => (string) $this->calculateStreak($plans),
                        ];
                        $status = "1";
                        $message = "Plan overview fetched successfully.";
                    }
                }
            }
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors]);
    }

    /**
     * Returns full workout details for a specific day.
     */
    public function day(Request $request)
    {
        $status = "0"; $message = ""; $o_data = []; $errors = [];

        try {
            $validator = Validator::make($request->all(), [
                'access_token' => 'required',
                'day_number'   => 'required|integer|min:1|max:30',
            ]);
            if ($validator->fails()) {
                $message = "Please fix the form errors."; $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                if (!$user_id) return $this->unauthorizedResponse();

                if (!$this->hasActivePlanOrTrial($user_id)) {
                    $message = "Please subscribe to a plan to access your 30-day program.";
                } else {
                    $plan = UserDailyPlan::where('user_id', $user_id)
                        ->where('day_number', $request->day_number)
                        ->with(['workout.exercises'])
                        ->first();

                    if (!$plan) {
                        $message = "Day not found. Your plan may still be generating.";
                    } elseif ($plan->isRestDay()) {
                        $o_data['is_rest_day'] = '1';
                        $o_data['day_number']  = $plan->day_number;
                        $o_data['daily_note']  = $plan->daily_note ?? 'Take a break today. Light stretching or walking is fine.';
                        $o_data['status']      = $plan->status;
                        $status = "1"; $message = "Rest day details fetched.";
                    } else {
                        $workout = $plan->workout;
                        $durationSecs = $workout->duration_seconds ?? 0;

                        // Group exercises
                        $groupedExercises = [];
                        foreach ($workout->exercises as $ex) {
                            $gName = $ex->group_name ?: 'Default';
                            if (!isset($groupedExercises[$gName])) {
                                $groupedExercises[$gName] = ['group_name' => $gName, 'exercises' => []];
                            }
                            $groupedExercises[$gName]['exercises'][] = [
                                'id'               => $ex->id,
                                'title'            => $ex->title,
                                'duration_seconds' => $ex->duration_seconds,
                                'duration_display' => $ex->duration_seconds . ' Seconds',
                                'video_url'        => $ex->video_url_full,
                                'instructions'     => $ex->instructions ?: [],
                            ];
                        }

                        $o_data['is_rest_day']  = '0';
                        $o_data['day_number']   = $plan->day_number;
                        $o_data['status']       = $plan->status;
                        $o_data['daily_note']   = $plan->daily_note ?? '';
                        $o_data['scheduled_date'] = $plan->scheduled_date?->format('Y-m-d');
                        $o_data['completed_at'] = $plan->completed_at?->format('Y-m-d H:i:s');
                        $o_data['workout'] = [
                            'id'                     => $workout->id,
                            'title'                  => $workout->title,
                            'subtitle'               => $workout->subtitle,
                            'description'            => $workout->description,
                            'difficulty_level'       => $workout->difficulty_level,
                            'phase'                  => $workout->phase,
                            'intensity'              => $workout->intensity,
                            'duration_display'       => $durationSecs > 0 ? floor($durationSecs / 60) . ' Mins' : '',
                            'duration_seconds'       => $durationSecs,
                            'calories_burn_estimate' => $workout->calories_burn_estimate,
                            'thumbnail_image_url'    => $workout->thumbnail_image_url,
                            'video_url'              => $workout->video_url_full,
                            'exercise_groups'        => array_values($groupedExercises),
                        ];
                        $status = "1"; $message = "Day details fetched successfully.";
                    }
                }
            }
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors]);
    }

    /**
     * Mark a day as completed.
     */
    public function complete(Request $request)
    {
        $status = "0"; $message = ""; $o_data = []; $errors = [];

        try {
            $validator = Validator::make($request->all(), [
                'access_token' => 'required',
                'day_number'   => 'required|integer|min:1|max:30',
            ]);
            if ($validator->fails()) {
                $message = "Please fix the form errors."; $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                if (!$user_id) return $this->unauthorizedResponse();

                $plan = UserDailyPlan::where('user_id', $user_id)
                    ->where('day_number', $request->day_number)
                    ->first();

                if (!$plan) {
                    $message = "Day not found.";
                } elseif ($plan->status === 'completed') {
                    $message = "This day is already marked as completed.";
                    $status = "1"; // Not an error
                } else {
                    $plan->status = 'completed';
                    $plan->completed_at = now();
                    $plan->save();

                    $o_data['day_number'] = $plan->day_number;
                    $o_data['status']     = 'completed';
                    $status = "1"; $message = "Day {$plan->day_number} marked as completed. Great job!";
                }
            }
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors]);
    }

    /**
     * Progress summary: streak, completion %, calories burned.
     */
    public function progress(Request $request)
    {
        $status = "0"; $message = ""; $o_data = []; $errors = [];

        try {
            $validator = Validator::make($request->all(), ['access_token' => 'required']);
            if ($validator->fails()) {
                $message = "Please fix the form errors."; $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                if (!$user_id) return $this->unauthorizedResponse();

                $plans = UserDailyPlan::where('user_id', $user_id)
                    ->orderBy('day_number')
                    ->with('workout:id,calories_burn_estimate')
                    ->get();

                if ($plans->isEmpty()) {
                    $message = "No plan found for this user.";
                } else {
                    $completed = $plans->where('status', 'completed');
                    $totalCalories = $completed->sum(fn($p) => $p->workout->calories_burn_estimate ?? 0);

                    $o_data['total_days']      = '30';
                    $o_data['completed_days']  = (string) $completed->count();
                    $o_data['remaining_days']  = (string) (30 - $completed->count());
                    $o_data['completion_pct']  = (string) round(($completed->count() / 30) * 100, 1);
                    $o_data['total_calories']  = (string) $totalCalories;
                    $o_data['current_streak']  = (string) $this->calculateStreak($plans);
                    $status = "1"; $message = "Progress fetched successfully.";
                }
            }
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors]);
    }

    /**
     * Regenerate user's 30-day plan from Day 1.
     */
    public function regenerate(Request $request)
    {
        $status = "0"; $message = ""; $o_data = []; $errors = [];

        try {
            $validator = Validator::make($request->all(), ['access_token' => 'required']);
            if ($validator->fails()) {
                $message = "Please fix the form errors."; $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                if (!$user_id) return $this->unauthorizedResponse();

                if (!$this->hasActivePlanOrTrial($user_id)) {
                    $message = "Please subscribe to a plan to regenerate your program.";
                } else {
                    $user = \App\Models\User::find($user_id);
                    $engine = new WorkoutRecommendationEngine($user);
                    $engine->generate();

                    $status = "1"; $message = "Your 30-day plan has been regenerated from Day 1.";
                }
            }
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors]);
    }

    // -------------------------------------------------------------------------
    // Private Helpers
    // -------------------------------------------------------------------------

    private function hasActivePlanOrTrial(int $user_id): bool
    {
        return \App\Models\UserSubscription::where('user_id', $user_id)
            ->whereIn('status', ['active', 'trialing'])
            ->exists();
    }

    private function calculateStreak($plans): int
    {
        $streak = 0;
        // Walk backwards from the most recent completed day
        foreach ($plans->sortByDesc('day_number') as $plan) {
            if ($plan->isRestDay()) continue; // rest days don't break streak
            if ($plan->status === 'completed') {
                $streak++;
            } else {
                break;
            }
        }
        return $streak;
    }

    private function unauthorizedResponse()
    {
        return response()->json([
            'status'  => '0',
            'message' => 'Unauthorized.',
            'oData'   => (object)[],
            'errors'  => (object)[],
        ]);
    }
}
