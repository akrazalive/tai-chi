<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Workout;
use App\Models\User;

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
            $user_id = null;
            if ($request->has('access_token') && !empty($request->access_token)) {
                $user_id = validateAccesToken($request->access_token);
            }

            $query = Workout::where('status', 1);

            if ($user_id) {
                $query->withExists(['usersWhoFavorited as is_favorite' => function($q) use ($user_id) {
                    $q->where('user_id', $user_id);
                }]);
            }

            // Optional search by difficulty or title
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('difficulty_level', 'like', "%{$search}%");
                });
            }

            // Sorting logic
            $sort = $request->input('sort', 'newest'); // default to newest
            if ($sort === 'oldest') {
                $query->orderBy('id', 'asc');
            } else {
                $query->orderBy('id', 'desc');
            }

            $workouts = $query->paginate($limit, ['*'], 'page', $page);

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
                    'is_favorite' => $user_id ? ($workout->is_favorite ? 1 : 0) : 0,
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
                $user_id = null;
                if ($request->has('access_token') && !empty($request->access_token)) {
                    $user_id = validateAccesToken($request->access_token);
                }

                $query = Workout::with('exercises')->where('status', 1);

                if ($user_id) {
                    $query->withExists(['usersWhoFavorited as is_favorite' => function($q) use ($user_id) {
                        $q->where('user_id', $user_id);
                    }]);
                }

                $workout = $query->find($request->workout_id);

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
                        'is_favorite' => $user_id ? ($workout->is_favorite ? 1 : 0) : 0,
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

    public function toggleFavorite(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $rules = [
                'access_token' => 'required',
                'workout_id' => 'required|exists:workouts,id',
            ];

            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $message = "Please fix the form errors.";
                $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                if (!$user_id) {
                    return response()->json(['status' => '0', 'message' => 'Unauthorized.', 'oData' => (object) [], 'errors' => (object) []], 200);
                }

                $user = User::find($user_id);
                $toggled = $user->favorite_workouts()->toggle($request->workout_id);

                $status = '1';
                if (count($toggled['attached']) > 0) {
                    $message = 'Workout added to favorites successfully.';
                    $o_data['is_favorite'] = 1;
                } else {
                    $message = 'Workout removed from favorites successfully.';
                    $o_data['is_favorite'] = 0;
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

    public function favoriteList(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $rules = [
                'access_token' => 'required',
            ];

            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $message = "Please fix the form errors.";
                $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                if (!$user_id) {
                    return response()->json(['status' => '0', 'message' => 'Unauthorized.', 'oData' => (object) [], 'errors' => (object) []], 200);
                }

                $limit = $request->input('limit', 10);
                $page = $request->input('page', 1);
                
                $query = Workout::where('status', 1)->whereHas('usersWhoFavorited', function($q) use ($user_id) {
                    $q->where('user_id', $user_id);
                });

                if ($request->has('search') && !empty($request->search)) {
                    $search = $request->search;
                    $query->where(function($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                          ->orWhere('difficulty_level', 'like', "%{$search}%");
                    });
                }

                $sort = $request->input('sort', 'newest');
                if ($sort === 'oldest') {
                    $query->orderBy('id', 'asc');
                } else {
                    $query->orderBy('id', 'desc');
                }

                $workouts = $query->paginate($limit, ['*'], 'page', $page);

                $data = [];
                foreach ($workouts as $workout) {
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
                        'calories_burn_estimate' => $workout->calories_burn_estimate,
                        'thumbnail_image_url' => $workout->thumbnail_image_url,
                        'video_url' => $workout->video_url_full,
                        'is_premium' => $workout->is_premium,
                        'is_favorite' => 1 // Obviously 1 since this is the favorite list
                    ];
                }

                $o_data['list'] = $data;
                $o_data['total'] = $workouts->total();
                $o_data['current_page'] = $workouts->currentPage();
                $o_data['last_page'] = $workouts->lastPage();
                
                $status = '1';
                $message = 'Favorite workouts fetched successfully';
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
