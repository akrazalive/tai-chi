<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Workout;

class WorkoutController extends Controller
{
    /**
     * Get list of workouts
     */
    public function list(Request $request)
    {
        $status = '0';
        $message = '';
        $o_data = [];
        $errors = [];

        try {
            $limit = $request->input('limit', 10);
            $page = $request->input('page', 1);
            $query = Workout::where('status', 1);

            // Optional search by difficulty or title
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('difficulty_level', 'like', "%{$search}%");
                });
            }

            // You can add more filters if needed (e.g. difficulty_level)

            $workouts = $query->orderBy('id', 'desc')->paginate($limit, ['*'], 'page', $page);

            $data = [];
            foreach ($workouts as $workout) {
                // Calculate display duration
                $durationStr = '';
                if ($workout->duration_seconds > 0) {
                    $mins = floor($workout->duration_seconds / 60);
                    $durationStr = $mins . ' Mins';
                } elseif ($workout->duration_mins > 0) {
                    $durationStr = $workout->duration_mins . ' Mins';
                }

                $data[] = [
                    'id' => $workout->id,
                    'title' => $workout->title,
                    'subtitle' => $workout->subtitle,
                    'difficulty_level' => $workout->difficulty_level,
                    'duration_display' => $durationStr,
                    'duration_seconds' => $workout->duration_seconds,
                    'calories_burn_estimate' => $workout->calories_burn_estimate,
                    'thumbnail_image_url' => $workout->thumbnail_image_url,
                    'is_premium' => $workout->is_premium,
                ];
            }

            $o_data['list'] = $data;
            $o_data['pagination'] = [
                'total' => $workouts->total(),
                'per_page' => $workouts->perPage(),
                'current_page' => $workouts->currentPage(),
                'last_page' => $workouts->lastPage(),
            ];

            $status = '1';
            $message = 'Workouts fetched successfully';

        } catch (\Exception $e) {
            $message = 'Something went wrong: ' . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    /**
     * Get workout details
     */
    public function details(Request $request)
    {
        $status = '0';
        $message = '';
        $o_data = [];
        $errors = [];

        try {
            $validator = \Validator::make($request->all(), [
                'workout_id' => 'required|integer|exists:workouts,id'
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors();
                $message = 'Validation errors';
            } else {
                $workout = Workout::with('exercises')->where('status', 1)->find($request->workout_id);

                if (!$workout) {
                    $message = 'Workout not found or inactive.';
                } else {
                    // Calculate display duration
                    $durationStr = '';
                    if ($workout->duration_seconds > 0) {
                        $mins = floor($workout->duration_seconds / 60);
                        $durationStr = $mins . ' Mins';
                    } elseif ($workout->duration_mins > 0) {
                        $durationStr = $workout->duration_mins . ' Mins';
                    }

                    $groupedExercises = [];
                    foreach ($workout->exercises as $ex) {
                        $gName = $ex->group_name ?: 'Default';
                        if (!isset($groupedExercises[$gName])) {
                            $groupedExercises[$gName] = [
                                'group_name' => $gName,
                                'exercises' => []
                            ];
                        }
                        
                        $groupedExercises[$gName]['exercises'][] = [
                            'id' => $ex->id,
                            'title' => $ex->title,
                            'duration_seconds' => $ex->duration_seconds,
                            'duration_display' => $ex->duration_seconds . ' Seconds',
                            'video_url' => $ex->video_url_full,
                            'instructions' => $ex->instructions ?: [],
                        ];
                    }

                    $o_data = [
                        'id' => $workout->id,
                        'title' => $workout->title,
                        'subtitle' => $workout->subtitle,
                        'description' => $workout->description,
                        'difficulty_level' => $workout->difficulty_level,
                        'duration_display' => $durationStr,
                        'duration_seconds' => $workout->duration_seconds,
                        'calories_burn_estimate' => $workout->calories_burn_estimate,
                        'thumbnail_image_url' => $workout->thumbnail_image_url,
                        'video_url' => $workout->video_url_full,
                        'is_premium' => $workout->is_premium,
                        'exercise_groups' => array_values($groupedExercises) // Reset keys
                    ];

                    $status = '1';
                    $message = 'Workout details fetched successfully';
                }
            }
        } catch (\Exception $e) {
            $message = 'Something went wrong: ' . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
}
