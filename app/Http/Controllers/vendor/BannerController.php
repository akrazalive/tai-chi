<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Voucher;
use App\Models\VendorDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class BannerController extends Controller
{
    public function index()
    {
        $page_heading = 'Banners';
        return view('vendor.banners.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = $id ? 'Edit Banner' : 'Create Banner';
        $banner = null;
        $vouchers = Voucher::where('status', 1)->orderBy('title')->get();
        $vendors = VendorDetail::orderBy('business_name')->get();

        if ($id) {
            $banner = Banner::find($id);
            if (!$banner) {
                return redirect()->route('vendor.banners')->with('error', 'Banner not found.');
            }
        }

        return view('vendor.banners.form', compact('page_heading', 'id', 'banner', 'vouchers', 'vendors'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $is_edit = !empty($id);

        $rules = [
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'image' => $is_edit ? 'nullable|image|max:2048' : 'required|image|max:2048',
            'link_type' => 'required|in:voucher,vendor,external',
            'voucher_id' => 'required_if:link_type,voucher|nullable|exists:vouchers,id',
            'vendor_detail_id' => 'required_if:link_type,vendor|nullable|exists:vendor_details,id',
            'external_url' => 'required_if:link_type,external|nullable|url',
            'status' => 'boolean',
            'sort_order' => 'nullable|integer',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if ($is_edit) {
                $banner = Banner::find($id);
            } else {
                $banner = new Banner();
            }

            $banner->title = $request->title;
            $banner->subtitle = $request->subtitle;
            $banner->tagline = $request->tagline;
            $banner->link_type = $request->link_type;
            $banner->status = $request->status ?? 1;
            $banner->sort_order = $request->sort_order ?? 0;

            if ($request->link_type == 'voucher') {
                $banner->voucher_id = $request->voucher_id;
                $banner->vendor_detail_id = null;
                $banner->external_url = null;
            } elseif ($request->link_type == 'vendor') {
                $banner->vendor_detail_id = $request->vendor_detail_id;
                $banner->voucher_id = null;
                $banner->external_url = null;
            } else {
                $banner->external_url = $request->external_url;
                $banner->voucher_id = null;
                $banner->vendor_detail_id = null;
            }

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.banner_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $banner->image = $file_name;
            }

            $banner->save();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Banner saved successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to save banner: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $banners = Banner::orderBy('sort_order', 'asc')->orderBy('id', 'desc');

        return DataTables::of($banners)
            ->addIndexColumn()
            ->addColumn('image', function ($banner) {
                return '<img src="' . $banner->image_url . '" width="100" class="img-thumbnail">';
            })
            ->addColumn('link', function ($banner) {
                if ($banner->link_type == 'voucher') {
                    return 'Voucher: ' . ($banner->voucher->title ?? 'N/A');
                } elseif ($banner->link_type == 'vendor') {
                    return 'Vendor: ' . ($banner->vendorDetail->business_name ?? 'N/A');
                }
                return 'External: ' . $banner->external_url;
            })
            ->addColumn('status', function ($banner) {
                return $banner->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('action', function ($banner) {
                return '
                    <a href="' . route('vendor.banners.edit', $banner->id) . '" class="btn btn-sm btn-primary">
                        <i class="ri-edit-line"></i>
                    </a>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="' . $banner->id . '">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                ';
            })
            ->rawColumns(['image', 'status', 'action'])
            ->make(true);
    }

    public function destroy($id)
    {
        try {
            $banner = Banner::find($id);
            if (!$banner) {
                return response()->json(['status' => 'error', 'message' => 'Banner not found.'], 404);
            }
            $banner->delete();
            return response()->json(['status' => 'success', 'message' => 'Banner deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to delete banner.'], 500);
        }
    }
}
