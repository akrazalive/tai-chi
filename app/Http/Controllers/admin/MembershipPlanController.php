<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MembershipPlan;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MembershipPlanController extends Controller
{
    public function index()
    {
        $page_heading = "Membership Plans";
        return view('admin.membership_plans.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Membership Plan";
        $plan = null;
        $title = '';
        $subtitle = '';
        $description = '';
        $price = '';
        $no_of_days = '';
        $trial_days = '';
        $icon_image_url = '';
        $status = 1;
        $selected_categories = [];

        if (!empty($id)) {
            $page_heading = "Edit Membership Plan";
            $plan = MembershipPlan::with('categories')->find($id);
            if ($plan) {
                $title = $plan->title;
                $subtitle = $plan->subtitle;
                $description = $plan->description;
                $price = $plan->price;
                $no_of_days = $plan->no_of_days;
                $trial_days = $plan->trial_days;
                $icon_image_url = $plan->icon_image_url;
                $status = $plan->status;
                $selected_categories = $plan->categories->pluck('id')->toArray();
            }
        }

        $categories = Category::where('status', 1)->get();

        return view('admin.membership_plans.form', compact('page_heading', 'id', 'title', 'subtitle', 'description', 'price', 'no_of_days', 'trial_days', 'icon_image_url', 'status', 'categories', 'selected_categories'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'title' => 'required|max:255',
            'price' => 'required|numeric',
            'no_of_days' => 'required|integer',
            'trial_days' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1',
            'categories' => 'nullable|array',
            'icon_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);
        
        $validator->after(function ($validator) use ($request, $id) {
            // Check title uniqueness
            $titleExists = MembershipPlan::where('title', $request->title);
            if (!empty($id)) {
                $titleExists->where('id', '!=', $id);
            }
            if ($titleExists->exists()) {
                $validator->errors()->add('title', 'This membership plan title already exists.');
            }
        });
        
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $plan = MembershipPlan::find($id);
                $plan->updated_by = auth()->id();
            } else {
                $plan = new MembershipPlan();
                $plan->created_by = auth()->id();
            }

            $plan->title = $request->title;
            $plan->subtitle = $request->subtitle;
            $plan->description = $request->description;
            $plan->price = $request->price;
            $plan->no_of_days = $request->no_of_days;
            $plan->trial_days = $request->trial_days;
            $plan->status = $request->status;

            if ($request->hasFile('icon_image')) {
                $file = $request->file('icon_image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.plan_icon_upload_dir'), $file_name, config('global.upload_bucket'));
                $plan->icon_image = $file_name;
            }

            $plan->save();

            if ($request->has('categories')) {
                $plan->categories()->sync($request->categories);
            } else {
                $plan->categories()->detach();
            }

            DB::commit();

            $message = !empty($id) ? 'Membership Plan updated successfully.' : 'Membership Plan created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = MembershipPlan::query();
        $query->with(['creator', 'editor', 'categories']);

        return datatables()
            ->of($query)
            ->filter(function ($instance) use ($request) {
                if ($request->has('search') && $request->search['value']) {
                    $search = $request->search['value'];
                    $instance->where(function ($w) use ($search) {
                         $w->where('title', 'ILIKE', "%{$search}%")
                           ->orWhere('subtitle', 'ILIKE', "%{$search}%");
                    });
                }
            })
            ->addIndexColumn()
            ->addColumn('title_info', function ($row) {
                $img = $row->icon_image_url ? '<img src="' . $row->icon_image_url . '" alt="" class="avatar-xs rounded-circle me-2">' : '';
                return '<div class="d-flex align-items-center">' . $img . '<div><strong>' . htmlspecialchars($row->title) . '</strong><br><small class="text-muted">' . htmlspecialchars($row->subtitle) . '</small></div></div>';
            })
            ->addColumn('price_info', function ($row) {
                $currency = config('global.default_currency_code');
                return '<div><strong>' . $currency . ' ' . $row->price . '</strong><br><small class="text-muted">' . $row->no_of_days . ' Days</small></div>';
            })
            ->addColumn('categories', function ($row) {
                return $row->categories->pluck('title')->implode(', ');
            })
            ->addColumn('trial_days', function ($row) {
                return $row->trial_days ? $row->trial_days . ' Days' : 'No Trial';
            })
            ->addColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator ? $row->creator->name : 'N/A';
            })
            ->addColumn('timestamps', function ($row) {
                $ca = web_date_in_timezone($row->created_at, 'd M Y');
                $ct = web_date_in_timezone($row->created_at, 'H:i');
                $ua = web_date_in_timezone($row->updated_at, 'd M Y');
                $ut = web_date_in_timezone($row->updated_at, 'H:i');
                return "<div class='d-flex flex-column gap-1'>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-add-circle-line text-success'></i>
                        <span class='text-muted' style='font-size: 11px;'>Created:</span>
                        <span class='fw-medium' style='font-size: 12px;'>{$ca}</span>
                        <span class='badge bg-success-subtle text-success' style='font-size: 10px;'>{$ct}</span>
                    </div>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-refresh-line text-info'></i>
                        <span class='text-muted' style='font-size: 11px;'>Updated:</span>
                        <span class='fw-medium' style='font-size: 12px;'>{$ua}</span>
                        <span class='badge bg-info-subtle text-info' style='font-size: 10px;'>{$ut}</span>
                    </div>
                </div>";
            })
            ->addColumn('action', function ($row) {
                $edit = "<li class='list-inline-item'><a href='" . route('admin.membership_plans.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.membership_plans.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['title_info', 'price_info', 'categories', 'trial_days', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $plan = MembershipPlan::findOrFail($id);
            $plan->delete();
            return response()->json(['status' => 'success', 'message' => 'Membership Plan deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Membership Plan not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
