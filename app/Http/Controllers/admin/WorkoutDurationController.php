<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorkoutDuration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WorkoutDurationController extends Controller
{
    public function index()
    {
        $page_heading = "Workout Durations";
        return view('admin.workout_durations.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Workout Duration";
        $title = '';
        $title_fa = '';
        $duration_mins = 0;
        $duration_mins_fa = '';
        $sort_order = 0;
        $status = 1;

        if (!empty($id)) {
            $page_heading = "Edit Workout Duration";
            $item = WorkoutDuration::find($id);
            if ($item) {
                $title = $item->title;
                $title_fa = $item->title_fa;
                $duration_mins = $item->duration_mins;
                $duration_mins_fa = $item->duration_mins_fa;
                $sort_order = $item->sort_order;
                $status = $item->status;
            }
        }

        return view('admin.workout_durations.form', compact('page_heading', 'id', 'title', 'title_fa', 'duration_mins', 'duration_mins_fa', 'sort_order', 'status'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'title' => 'required|max:255',
            'title_fa' => 'nullable|string|max:255',
            'duration_mins' => 'required|integer|min:0',
            'duration_mins_fa' => 'nullable|string|max:50',
            'sort_order' => 'required|integer',
            'status' => 'required|in:0,1',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $item = WorkoutDuration::find($id);
                $item->updated_by = auth()->id();
            } else {
                $item = new WorkoutDuration();
                $item->created_by = auth()->id();
            }

            $item->title = $request->title;
            $item->title_fa = $request->title_fa;
            $item->duration_mins = $request->duration_mins;
            $item->duration_mins_fa = $request->duration_mins_fa;
            $item->sort_order = $request->sort_order;
            $item->status = $request->status;

            $item->save();
            DB::commit();

            $message = !empty($id) ? 'Workout Duration updated successfully.' : 'Workout Duration created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = WorkoutDuration::query();
        $query->with(['creator', 'editor']);

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ILIKE', "%{$search}%");
            });
        }

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->addColumn('title_info', function ($row) {
                return '<div><strong>' . htmlspecialchars($row->title) . '</strong></div>';
            })
            ->addColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('sort_order', function ($row) {
                return $row->sort_order;
            })
            ->addColumn('timestamps', function ($row) {
                $ca = web_date_in_timezone($row->created_at, 'd M Y');
                $ct = web_date_in_timezone($row->created_at, 'H:i');
                return "<div class='d-flex flex-column gap-1'>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-add-circle-line text-success'></i>
                        <span class='text-muted' style='font-size: 11px;'>Created:</span>
                        <span class='fw-medium' style='font-size: 12px;'>{$ca}</span>
                        <span class='badge bg-success-subtle text-success' style='font-size: 10px;'>{$ct}</span>
                    </div>
                </div>";
            })
            ->addColumn('action', function ($row) {
                $edit = "<li class='list-inline-item'><a href='" . route('admin.workout_durations.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.workout_durations.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['title_info', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $item = WorkoutDuration::findOrFail($id);
            $item->delete();
            return response()->json(['status' => 'success', 'message' => 'Workout Duration deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Workout Duration not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
