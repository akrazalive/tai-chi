<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SleepHour;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SleepHourController extends Controller
{
    public function index()
    {
        $page_heading = "Sleep Hours";
        return view('admin.sleep_hours.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Sleep Hour";
        $title = '';
        $title_fa = '';
        $sort_order = 0;
        $status = 1;
        $min_hours = '';
        $min_hours_fa = '';
        $max_hours = '';
        $max_hours_fa = '';

        if (!empty($id)) {
            $page_heading = "Edit Sleep Hour";
            $item = SleepHour::find($id);
            if ($item) {
                $title = $item->title;
                $title_fa = $item->title_fa;
                $sort_order = $item->sort_order;
                $status = $item->status;
                $min_hours = $item->min_hours;
                $min_hours_fa = $item->min_hours_fa;
                $max_hours = $item->max_hours;
                $max_hours_fa = $item->max_hours_fa;
            }
        }

        return view('admin.sleep_hours.form', compact('page_heading', 'id', 'title', 'title_fa', 'sort_order', 'status', 'min_hours', 'min_hours_fa', 'max_hours', 'max_hours_fa'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'title' => 'required|max:255',
            'title_fa' => 'nullable|string|max:255',
            'min_hours' => 'nullable|integer',
            'min_hours_fa' => 'nullable|string|max:50',
            'max_hours' => 'nullable|integer',
            'max_hours_fa' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:0,1',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $item = SleepHour::find($id);
                $item->updated_by = auth()->id();
            } else {
                $item = new SleepHour();
                $item->created_by = auth()->id();
            }

            $item->title = $request->title;
            $item->title_fa = $request->title_fa;
            $item->min_hours = $request->min_hours;
            $item->min_hours_fa = $request->min_hours_fa;
            $item->max_hours = $request->max_hours;
            $item->max_hours_fa = $request->max_hours_fa;
            $item->sort_order = $request->sort_order ?? 0;
            $item->status = $request->status;

            $item->save();
            DB::commit();

            $message = !empty($id) ? 'Sleep Hour updated successfully.' : 'Sleep Hour created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = SleepHour::query();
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
                $edit = "<li class='list-inline-item'><a href='" . route('admin.sleep_hours.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.sleep_hours.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['title_info', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $item = SleepHour::findOrFail($id);
            $item->delete();
            return response()->json(['status' => 'success', 'message' => 'Sleep Hour deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Sleep Hour not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
