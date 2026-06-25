<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BodyType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BodyTypeController extends Controller
{
    public function index()
    {
        $page_heading = "Body Types";
        return view('admin.body_types.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Body Type";
        $title = '';
        $title_fa = '';
        $image_url = '';
        $sort_order = 0;
        $status = 1;
        $gender = 3;

        if (!empty($id)) {
            $page_heading = "Edit Body Type";
            $body_type = BodyType::find($id);
            if ($body_type) {
                $title = $body_type->title;
                $title_fa = $body_type->title_fa;
                $sort_order = $body_type->sort_order;
                $status = $body_type->status;
                $gender = $body_type->gender;
                $image_url = $body_type->image_url;
            }
        }

        return view('admin.body_types.form', compact('page_heading', 'id', 'title', 'title_fa', 'sort_order', 'status', 'gender', 'image_url'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'title' => 'required|max:255',
            'title_fa' => 'nullable|string|max:255',
            'sort_order' => 'required|integer',
            'status' => 'required|in:0,1',
            'gender' => 'required|in:1,2,3',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $body_type = BodyType::find($id);
                $body_type->updated_by = auth()->id();
            } else {
                $body_type = new BodyType();
                $body_type->created_by = auth()->id();
            }

            $body_type->title = $request->title;
            $body_type->title_fa = $request->title_fa;
            $body_type->sort_order = $request->sort_order;
            $body_type->status = $request->status;
            $body_type->gender = $request->gender;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.body_type_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $body_type->image = $file_name;
            }

            $body_type->save();
            DB::commit();

            $message = !empty($id) ? 'Body Type updated successfully.' : 'Body Type created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = BodyType::query();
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
                $img = $row->image_url ? '<img src="' . $row->image_url . '" alt="" class="avatar-xs rounded-circle me-2">' : '';
                return '<div class="d-flex align-items-center">' . $img . '<div><strong>' . htmlspecialchars($row->title) . '</strong></div></div>';
            })
            ->addColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('sort_order', function ($row) {
                return $row->sort_order;
            })
            ->addColumn('gender', function ($row) {
                if ($row->gender == 1) return 'Male';
                if ($row->gender == 2) return 'Female';
                return 'Others';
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
                $edit = "<li class='list-inline-item'><a href='" . route('admin.body_types.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.body_types.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['title_info', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $body_type = BodyType::findOrFail($id);
            $body_type->delete();
            return response()->json(['status' => 'success', 'message' => 'Body Type deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Body Type not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
