<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Workout;
use App\Models\Exercise;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class WorkoutController extends Controller
{
    public function index()
    {
        $page_heading = "Workouts";
        return view('admin.workouts.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Workout";
        $workout = null;
        
        $title = '';
        $title_fa = '';
        $subtitle = '';
        $subtitle_fa = '';
        $description = '';
        $description_fa = '';
        $difficulty_level = '';
        $duration_mins = '';
        $duration_seconds = '';
        $calories_burn_estimate = '';
        $thumbnail_image = '';
        $video_url = '';
        $is_premium = 0;
        $status = 1;
        $exercises = [];

        $grouped_exercises = [];

        if (!empty($id)) {
            $page_heading = "Edit Workout";
            $workout = Workout::with('exercises')->find($id);
            if ($workout) {
                $title = $workout->title;
                $title_fa = $workout->title_fa;
                $subtitle = $workout->subtitle;
                $subtitle_fa = $workout->subtitle_fa;
                $description = $workout->description;
                $description_fa = $workout->description_fa;
                $difficulty_level = $workout->difficulty_level;
                $duration_mins = $workout->duration_mins;
                $duration_seconds = $workout->duration_seconds;
                $calories_burn_estimate = $workout->calories_burn_estimate;
                $thumbnail_image = $workout->thumbnail_image;
                $video_url = $workout->video_url;
                $is_premium = $workout->is_premium;
                $status = $workout->status;
                $exercises = $workout->exercises;
                
                foreach ($exercises as $ex) {
                    $gName = $ex->group_name ?: 'Default Group';
                    if (!isset($grouped_exercises[$gName])) {
                        $grouped_exercises[$gName] = [];
                    }
                    $grouped_exercises[$gName][] = $ex;
                }
            }
        }

        return view('admin.workouts.form', compact('page_heading', 'id', 'title', 'title_fa', 'subtitle', 'subtitle_fa', 'description', 'description_fa', 'difficulty_level', 'duration_mins', 'duration_seconds', 'calories_burn_estimate', 'thumbnail_image', 'video_url', 'is_premium', 'status', 'exercises', 'grouped_exercises', 'workout'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'title'                  => 'required|string|max:255',
            'title_fa'               => 'nullable|string|max:255',
            'subtitle'               => 'nullable|string|max:255',
            'subtitle_fa'            => 'nullable|string|max:255',
            'description_fa'         => 'nullable|string',
            'difficulty_level'       => 'required|string|max:100',
            'duration_seconds'       => 'nullable|integer',
            'calories_burn_estimate' => 'nullable|integer',
            'thumbnail_image'        => 'nullable|image|max:2048',
            'video_url'              => 'nullable|mimes:mp4,mov,ogg,qt|max:20000',
            'status'                 => 'required|in:0,1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $workout = Workout::find($id);
            } else {
                $workout = new Workout();
            }

            $workout->title = $request->title;
            $workout->title_fa = $request->title_fa;
            $workout->subtitle = $request->subtitle;
            $workout->subtitle_fa = $request->subtitle_fa;
            $workout->description = $request->description;
            $workout->description_fa = $request->description_fa;
            $workout->difficulty_level = $request->difficulty_level;
            $workout->duration_mins = $request->duration_mins ?? 0;
            $workout->duration_seconds = $request->duration_seconds ?? 0;
            $workout->calories_burn_estimate = $request->calories_burn_estimate ?? 0;
            $workout->is_premium = $request->is_premium ?? 0;
            $workout->phase = $request->phase ?: null;
            $workout->intensity = $request->intensity ?: null;
            $workout->status = $request->status;

            if ($request->hasFile('thumbnail_image')) {
                $file = $request->file('thumbnail_image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.workout_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $workout->thumbnail_image = $file_name;
            }

            if ($request->hasFile('video_url')) {
                $file = $request->file('video_url');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.workout_video_upload_dir'), $file_name, config('global.upload_bucket'));
                $workout->video_url = $file_name;
            }

            $workout->save();

            // Sync tags & master data
            $workout->tags()->sync($request->input('tag_ids', []));
            $workout->main_goals()->sync($request->input('main_goal_ids', []));
            $workout->bothering_issues()->sync($request->input('bothering_issue_ids', []));
            $workout->special_occasions()->sync($request->input('special_occasion_ids', []));

            // Handle Exercises within Groups
            $existingExerciseIds = [];
            $sortOrder = 0;
            
            if ($request->has('groups') && is_array($request->groups)) {
                foreach ($request->groups as $groupIndex => $groupData) {
                    $groupName = $groupData['group_name'] ?? null;
                    
                    if (!empty($groupData['exercises']) && is_array($groupData['exercises'])) {
                        foreach ($groupData['exercises'] as $exIndex => $exerciseData) {
                            if (!empty($exerciseData['id'])) {
                                $exercise = Exercise::find($exerciseData['id']);
                                $existingExerciseIds[] = $exercise->id;
                            } else {
                                $exercise = new Exercise();
                                $exercise->workout_id = $workout->id;
                            }

                            $exercise->group_name    = $groupName;
                            $exercise->group_name_fa = $groupData['group_name_fa'] ?? null;
                            $exercise->title         = $exerciseData['title'] ?? 'Untitled Exercise';
                            $exercise->title_fa      = $exerciseData['title_fa'] ?? null;
                            $exercise->duration_seconds = $exerciseData['duration_seconds'] ?? 0;
                            $exercise->sort_order    = $sortOrder++;

                            // Filter out empty English instructions
                            $instructions = [];
                            if (!empty($exerciseData['instructions']) && is_array($exerciseData['instructions'])) {
                                foreach ($exerciseData['instructions'] as $inst) {
                                    if (!empty(trim($inst))) {
                                        $instructions[] = trim($inst);
                                    }
                                }
                            }
                            $exercise->instructions = $instructions;

                            // Filter out empty Persian instructions
                            $instructions_fa = [];
                            if (!empty($exerciseData['instructions_fa']) && is_array($exerciseData['instructions_fa'])) {
                                foreach ($exerciseData['instructions_fa'] as $inst) {
                                    if (!empty(trim($inst))) {
                                        $instructions_fa[] = trim($inst);
                                    }
                                }
                            }
                            $exercise->instructions_fa = $instructions_fa;

                            // Handle Exercise Video Upload
                            if ($request->hasFile("groups.{$groupIndex}.exercises.{$exIndex}.video")) {
                                $file = $request->file("groups.{$groupIndex}.exercises.{$exIndex}.video");
                                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                                $file->storeAs(config('global.exercise_video_upload_dir'), $file_name, config('global.upload_bucket'));
                                $exercise->video = $file_name;
                            }

                            $exercise->save();
                            if (empty($exerciseData['id'])) {
                                $existingExerciseIds[] = $exercise->id;
                            }
                        }
                    }
                }
            }

            // Delete removed exercises
            if (!empty($id)) {
                Exercise::where('workout_id', $workout->id)->whereNotIn('id', $existingExerciseIds)->delete();
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Workout saved successfully.', 'redirect' => route('admin.workouts.index')]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function get_list(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length");

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column'];
        $columnName = $columnName_arr[$columnIndex]['data'];
        $columnSortOrder = $order_arr[0]['dir'];
        $searchValue = $search_arr['value'];

        $totalRecords = Workout::count();
        $totalRecordswithFilter = Workout::where(function ($q) use ($searchValue) {
            $q->where('title', 'like', '%' . $searchValue . '%')
              ->orWhere('difficulty_level', 'like', '%' . $searchValue . '%');
        })->count();

        $records = Workout::orderBy($columnName, $columnSortOrder)
            ->where(function ($q) use ($searchValue) {
                $q->where('title', 'like', '%' . $searchValue . '%')
                  ->orWhere('difficulty_level', 'like', '%' . $searchValue . '%');
            })
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = array();
        foreach ($records as $index => $record) {
            $id = $record->id;
            
            $thumbnail = '';
            if ($record->thumbnail_image) {
                $imgUrl = $record->thumbnail_image_url;
                $thumbnail = "<img src='{$imgUrl}' height='50' style='border-radius:5px;'>";
            }

            $edit_url = route('admin.workouts.edit', $id);
            $action = '<a href="' . $edit_url . '" class="btn btn-sm btn-info text-white me-1" title="Edit"><i class="ri-pencil-line"></i></a> ';
            $action .= '<button class="btn btn-sm btn-danger delete-record" data-id="' . $id . '" title="Delete"><i class="ri-delete-bin-line"></i></button>';

            $data_arr[] = array(
                "DT_RowIndex" => $start + $index + 1,
                "id" => $id,
                "thumbnail_image" => $thumbnail,
                "title" => $record->title,
                "subtitle" => $record->subtitle ?? '-',
                "difficulty_level" => $record->difficulty_level,
                "duration" => $record->duration_seconds ? gmdate("H:i:s", $record->duration_seconds) : ($record->duration_mins . ' mins'),
                "status" => $record->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>',
                "action" => $action
            );
        }

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr
        );

        return response()->json($response);
    }

    public function destroy($id)
    {
        try {
            $workout = Workout::find($id);
            if ($workout) {
                $workout->exercises()->delete();
                $workout->delete();
                return response()->json(['status' => 'success', 'message' => 'Workout deleted successfully.']);
            }
            return response()->json(['status' => 'error', 'message' => 'Workout not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
