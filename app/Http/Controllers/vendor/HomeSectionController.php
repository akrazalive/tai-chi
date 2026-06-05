<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeSection;
use App\Models\Voucher;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class HomeSectionController extends Controller
{
    public function index()
    {
        $page_heading = 'Home Management';
        return view('vendor.home_sections.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = $id ? 'Edit Home Section' : 'Create Home Section';
        $section = null;
        $selected_vouchers = [];
        $categories = Category::where('status', 1)->orderBy('title')->get();

        if ($id) {
            $section = HomeSection::with('vouchers')->find($id);
            if (!$section) {
                return redirect()->route('vendor.home_sections')->with('error', 'Section not found.');
            }
            $selected_vouchers = $section->vouchers->pluck('id')->toArray();
        }

        return view('vendor.home_sections.form', compact('page_heading', 'id', 'section', 'categories', 'selected_vouchers'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $is_edit = !empty($id);

        $rules = [
            'title' => 'required|string|max:255',
            'type' => 'required|in:trending,featured,category',
            'category_id' => 'required_if:type,category|nullable|exists:categories,id',
            'voucher_ids' => 'required|array|min:1',
            'voucher_ids.*' => 'exists:vouchers,id',
            'sort_order' => 'nullable|integer',
            'status' => 'boolean',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if ($is_edit) {
                $section = HomeSection::find($id);
                $section->updated_by = auth()->id();
            } else {
                $section = new HomeSection();
                $section->created_by = auth()->id();
            }

            $section->title = $request->title;
            $section->type = $request->type;
            $section->category_id = ($request->type == 'category') ? $request->category_id : null;
            $section->sort_order = $request->sort_order ?? 0;
            $section->status = $request->status ?? 1;

            if ($request->hasFile('icon')) {
                $file = $request->file('icon');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.home_section_icon_upload_dir'), $file_name, config('global.upload_bucket'));
                $section->icon = $file_name;
            }

            $section->save();

            // Sync vouchers with pivot sort order
            $syncData = [];
            foreach ($request->voucher_ids as $index => $voucherId) {
                $syncData[$voucherId] = ['sort_order' => $index + 1];
            }
            $section->vouchers()->sync($syncData);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Home section saved successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to save section: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $sections = HomeSection::query();

        return DataTables::of($sections)
            ->addIndexColumn()
            ->addColumn('type', function ($section) {
                $badges = [
                    'trending' => 'bg-warning-subtle text-warning',
                    'featured' => 'bg-info-subtle text-info',
                    'category' => 'bg-primary-subtle text-primary',
                ];
                $badge = $badges[$section->type] ?? 'bg-secondary-subtle text-secondary';
                $label = ucfirst($section->type);
                return '<span class="badge ' . $badge . '">' . $label . '</span>';
            })
            ->addColumn('vouchers_count', function ($section) {
                return '<span class="fw-medium">' . $section->vouchers()->count() . ' Voucher(s)</span>';
            })
            ->addColumn('status', function ($section) {
                return $section->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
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
            ->addColumn('action', function ($section) {
                $edit = "<li class='list-inline-item'><a href='" . route('vendor.home_sections.edit', $section->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-id='" . $section->id . "' href='javascript:void(0);'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['type', 'status', 'timestamps', 'action','vouchers_count'])
            ->make(true);
    }

    public function destroy($id)
    {
        try {
            $section = HomeSection::find($id);
            if ($section) {
                $section->delete();
                return response()->json(['status' => 'success', 'message' => 'Section deleted successfully.']);
            }
            return response()->json(['status' => 'error', 'message' => 'Section not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to delete section.'], 500);
        }
    }

    public function getVouchersByType(Request $request)
    {
        $type = $request->type;
        $categoryId = $request->category_id;
        $search = $request->get('q', '');

        $query = Voucher::active()->notExpired();

        if ($type == 'trending') {
            $query->where('is_trending', 1);
        } elseif ($type == 'featured') {
            $query->where('is_featured', 1);
        } elseif ($type == 'category' && !empty($categoryId)) {
            $query->whereHas('categories', function($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        if (!empty($search)) {
            $query->where('title', 'LIKE', "%{$search}%");
        }

        $vouchers = $query->limit(50)->get();

        $results = $vouchers->map(function($v) {
            return [
                'id' => $v->id,
                'text' => $v->title . ' (' . ($v->vendorDetail->business_name ?? 'N/A') . ')'
            ];
        });

        return response()->json(['results' => $results]);
    }
}
