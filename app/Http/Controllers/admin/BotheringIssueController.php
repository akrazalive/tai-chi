<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BotheringIssue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BotheringIssueController extends Controller
{
    public function index()
    {
        $page_heading = "Bothering Issues";
        return view('admin.bothering_issues.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Bothering Issue";
        $title = '';
        $title_fa = '';
        $sort_order = 0;
        $status = 1;

        if (!empty($id)) {
            $page_heading = "Edit Bothering Issue";
            $issue = BotheringIssue::find($id);
            if ($issue) {
                $title = $issue->title;
                $title_fa = $issue->title_fa;
                $sort_order = $issue->sort_order;
                $status = $issue->status;
            }
        }

        return view('admin.bothering_issues.form', compact('page_heading', 'id', 'title', 'title_fa', 'sort_order', 'status'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = ['title' => 'required|max:255', 'title_fa' => 'nullable|string|max:255', 'sort_order' => 'required|integer', 'status' => 'required|in:0,1',];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $issue = BotheringIssue::find($id);
                $issue->updated_by = auth()->id();
            } else {
                $issue = new BotheringIssue();
                $issue->created_by = auth()->id();
            }

            $issue->title = $request->title;
            $issue->title_fa = $request->title_fa;
            $issue->sort_order = $request->sort_order;
            $issue->status = $request->status;

            $issue->save();
            DB::commit();

            $message = !empty($id) ? 'Bothering Issue updated successfully.' : 'Bothering Issue created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = BotheringIssue::query();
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
                $edit = "<li class='list-inline-item'><a href='" . route('admin.bothering_issues.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.bothering_issues.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['title_info', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $issue = BotheringIssue::findOrFail($id);
            $issue->delete();
            return response()->json(['status' => 'success', 'message' => 'Bothering Issue deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Bothering Issue not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
