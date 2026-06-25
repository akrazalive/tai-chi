<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CmsPage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CmsPageController extends Controller
{
    public function index()
    {
        $page_heading = "CMS Pages";
        return view('admin.cms_pages.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create CMS Page";
        $title = '';
        $title_fa = '';
        $slug = '';
        $description = '';
        $description_fa = '';
        $status = 1;

        if (!empty($id)) {
            $page_heading = "Edit CMS Page";
            $page = CmsPage::find($id);
            if ($page) {
                $title = $page->title;
                $title_fa = $page->title_fa;
                $slug = $page->slug;
                $description = $page->description;
                $description_fa = $page->description_fa;
                $status = $page->status;
            }
        }

        return view('admin.cms_pages.form', compact('page_heading', 'id', 'title', 'title_fa', 'slug', 'description', 'description_fa', 'status'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'title' => 'required|max:255',
            'title_fa' => 'nullable|string|max:255',
            'description' => 'required',
            'description_fa' => 'nullable|string',
            'status' => 'required|in:0,1',
        ];

        // Slug validation - unique except for current record
        if (!empty($id)) {
            $rules['slug'] = [
                'required',
                'max:255',
                Rule::unique('cms_pages')->ignore($id)->whereNull('deleted_at')
            ];
        } else {
            $rules['slug'] = [
                'nullable',
                'max:255',
                Rule::unique('cms_pages')->whereNull('deleted_at')
            ];
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $page = CmsPage::find($id);
            } else {
                $page = new CmsPage();
                $page->created_by = auth()->id();
            }

            $page->title = $request->title;
            $page->title_fa = $request->title_fa;
            $page->description = $request->description;
            $page->description_fa = $request->description_fa;
            $page->status = $request->status;

            // Handle slug - auto-generate if empty, otherwise use provided
            if ($request->filled('slug')) {
                $page->slug = Str::slug($request->slug);
            } elseif (empty($id)) {
                // Auto-generate on create if not provided
                $page->slug = CmsPage::generateUniqueSlug($request->title);
            }

            $page->save();
            DB::commit();

            $message = !empty($id) ? 'CMS Page updated successfully.' : 'CMS Page created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = CmsPage::query();
        $query->with('creator');

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('slug', 'LIKE', "%{$search}%");
            });
        }

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->addColumn('title_info', function ($row) {
                return '<div><strong>' . htmlspecialchars($row->title) . '</strong><br><small class="text-muted">' . htmlspecialchars($row->slug) . '</small></div>';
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
                $edit = "<li class='list-inline-item'><a href='" . route('admin.cms_pages.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.cms_pages.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}</ul>";
            })
            ->rawColumns(['title_info', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $page = CmsPage::findOrFail($id);
            $page->delete();
            return response()->json(['status' => 'success', 'message' => 'CMS Page deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'CMS Page not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
