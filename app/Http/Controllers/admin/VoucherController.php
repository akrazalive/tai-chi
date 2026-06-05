<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Voucher;
use App\Models\VendorDetail;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\VouchersExport;
use Maatwebsite\Excel\Facades\Excel;
class VoucherController extends Controller
{
    public function index()
    {
        $page_heading = 'Vouchers';
        $categories = Category::where('status', 1)->get();
        $vendors = VendorDetail::with('user')->where('status', 1)->get();
        return view('admin.vouchers.list', compact('page_heading','categories','vendors'));
    }
    public function vouchers_report()
    {
        $page_heading = 'Vouchers';
        $categories = Category::where('status', 1)->get();
        $vendors = VendorDetail::with('user')->where('status', 1)->get();
        return view('admin.vouchers.vouchers_report', compact('page_heading','categories','vendors'));
    }

    public function create($id = null)
    {
        $page_heading = $id ? 'Edit Voucher' : 'Create Voucher';
        $voucher = null;
        $selected_categories = [];
        $selected_branches = [];
        $categories = [];
        $branches = [];

        if ($id) {
            $voucher = Voucher::with(['categories', 'branches', 'vendorDetail.user', 'vendorDetail.categories', 'vendorDetail.branches'])->find($id);
            if (!$voucher) {
                return redirect()->route('admin.vouchers')->with('error', 'Voucher not found.');
            }
            $selected_categories = $voucher->categories->pluck('id')->toArray();
            $selected_branches = $voucher->branches->pluck('id')->toArray();
            // Load only the vendor's categories & branches for editing
            $categories = $voucher->vendorDetail->categories->sortBy('title');
            $branches = $voucher->vendorDetail->branches->sortBy('name');
        }

        return view('admin.vouchers.form', compact('page_heading', 'id', 'voucher', 'categories', 'branches', 'selected_categories', 'selected_branches'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $is_edit = !empty($id);

        $rules = [
            'vendor_detail_id' => 'required|exists:vendor_details,id',
            'title' => 'required|string|max:255',
            'description' => 'required',
            'terms_and_conditions' => 'required',
            'offer_type' => 'required|in:percentage,fixed,buy_one_get_one,buy_two_get_one',
            'discount_value' => 'nullable|numeric|min:0',
            'per_piece_price' => 'nullable|numeric|min:0',

            'branch_ids' => 'nullable|array',
            'branch_ids.*' => 'exists:vendor_branches,id',
            'total_count' => 'nullable|integer|min:1',
            'status' => 'boolean',
            'is_trending' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'voucher_limit_type' => 'required|in:total,per_user',
            'per_user_limit' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date|after:start_date',
        ];

        // Conditional validation
        $validator = Validator::make($request->all(), $rules);
        
        $validator->after(function ($validator) use ($request, $is_edit, $id) {
            // Check title uniqueness
            $titleExists = Voucher::where('title', $request->title);
            if ($is_edit) {
                $titleExists->where('id', '!=', $id);
            }
            if ($titleExists->exists()) {
                $validator->errors()->add('title', 'This voucher title already exists.');
            }

            // Validate discount value for percentage and fixed offer types
            if (in_array($request->offer_type, ['percentage', 'fixed'])) {
                if (empty($request->discount_value)) {
                    $validator->errors()->add('discount_value', 'Discount value is required for this offer type.');
                }
                if ($request->offer_type == 'percentage' && $request->discount_value > 100) {
                    $validator->errors()->add('discount_value', 'Percentage cannot exceed 100.');
                }
            }

            // Validate per_piece_price for BOGO and BTGO
            if (in_array($request->offer_type, ['buy_one_get_one', 'buy_two_get_one'])) {
                if (empty($request->per_piece_price)) {
                    $validator->errors()->add('per_piece_price', 'Per piece price is required for this offer type.');
                }
            }

            if ($request->start_date && $request->expiry_date) {
                $start = \Carbon\Carbon::parse($request->start_date);
                $end = \Carbon\Carbon::parse($request->expiry_date);

                if ($start->diffInMonths($end) < 3) {
                    $validator->errors()->add('expiry_date', 'Voucher must have minimum 3 months validity.');
                }
            }
        });

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if ($is_edit) {
                $voucher = Voucher::find($id);
                $voucher->updated_by = auth()->id();
            } else {
                $voucher = new Voucher();
                $voucher->created_by = auth()->id();
            }

            // Get user_id from vendor_detail
            $vendorDetail = VendorDetail::find($request->vendor_detail_id);
            $voucher->user_id = $vendorDetail->user_id;
            $voucher->vendor_detail_id = $request->vendor_detail_id;
            $voucher->title = $request->title;
            $voucher->description = $request->description;
            $voucher->terms_and_conditions = $request->terms_and_conditions;
            $voucher->offer_type = $request->offer_type;
            $voucher->discount_value = $request->discount_value;
            $voucher->per_piece_price = $request->per_piece_price;
            $voucher->total_count = $request->total_count;
            $voucher->average_saving_amount = $request->average_saving_amount;
            $voucher->expiry_date = $request->expiry_date;
            $voucher->status = $request->has('status') ? 1 : 0;
            $voucher->is_trending = $request->has('is_trending') ? 1 : 0;
            $voucher->is_featured = $request->has('is_featured') ? 1 : 0;
            $voucher->voucher_limit_type = $request->voucher_limit_type;
            $voucher->per_user_limit = $request->per_user_limit;
            $voucher->start_date = $request->start_date;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.voucher_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $voucher->image = $file_name;
            }

            $voucher->save();

            // Sync categories (auto-assign from vendor)
            // Fetch fresh vendor detail to get current categories
            $vendorDetail = VendorDetail::with('categories')->find($voucher->vendor_detail_id);
            $categoryIds = $vendorDetail->categories->pluck('id')->toArray();
            $voucher->categories()->sync($categoryIds);
            
            if ($request->has('branch_ids')) {
                $voucher->branches()->sync($request->branch_ids);
            } else {
                $voucher->branches()->detach();
            }

             if (!$is_edit){
                 exec("php " . base_path() . "/artisan app:send-new-voucher-notification " . $voucher->id . " > /dev/null 2>&1 & ");
             }

           

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Voucher saved successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to save voucher: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $vouchers = Voucher::with(['vendorDetail.user', 'categories'])
            ->select('vouchers.*')
            ->orderBy('vouchers.id', 'desc');

        return DataTables::of($vouchers)
            ->addIndexColumn()
            ->filter(function ($instance) use ($request) {
                
               if ($request->filled('category_id') && !empty($request->category_id)) {
    $instance->whereHas('categories', function ($q) use ($request) {
        $q->where('categories.id', $request->category_id);
    });
}
 if ($request->has('date_from') && !empty($request->date_from)) {
                    $instance->whereDate('start_date', '>=', $request->date_from);
                }
                if ($request->has('date_to') && !empty($request->date_to)) {
                    $instance->whereDate('expiry_date', '<=', $request->date_to);
                }
                if ($request->has('vendor_detail_id') && !empty($request->vendor_detail_id)) {
                    $instance->where('vendor_detail_id', $request->vendor_detail_id);
                } 
                if ($request->has('offer_type') && !empty($request->offer_type)) {
                    $instance->where('offer_type', $request->offer_type);
                }
                
                if ($request->filled('user_status')) {
    $instance->where($request->user_status, 1);
}
            })
            ->addColumn('vendor', function ($voucher) {
                return $voucher->vendorDetail->business_name ?? 'N/A';
            })
            ->addColumn('categories', function ($voucher) {
                return $voucher->categories->pluck('title')->implode(', ');
            })
            ->addColumn('offer_type', function ($voucher) {
                $badges = [
                    'percentage' => 'bg-success',
                    'fixed' => 'bg-primary',
                    'buy_one_get_one' => 'bg-warning',
                    'buy_two_get_one' => 'bg-info',
                ];
                $badge = $badges[$voucher->offer_type] ?? 'bg-secondary';
                $label = ucwords(str_replace('_', ' ', $voucher->offer_type));
                return '<span class="badge ' . $badge . '">' . $label . '</span>';
            })
            ->addColumn('discount', function ($voucher) {
                if (in_array($voucher->offer_type, ['percentage', 'fixed'])) {
                    return $voucher->offer_type == 'percentage' 
                        ? $voucher->discount_value . '%' 
                        : config('global.default_currency_code') . ' ' . $voucher->discount_value;
                }
                if (in_array($voucher->offer_type, ['buy_one_get_one', 'buy_two_get_one'])) {
                    return config('global.default_currency_code') . ' ' . ($voucher->per_piece_price ?? '0.00') . ' (Per Piece)';
                }
                return '-';
            })
            ->addColumn('usage', function ($voucher) {
                if ($voucher->total_count) {
                    return $voucher->used_count . ' / ' . $voucher->total_count;
                }
                return 'Unlimited';
            })
            ->addColumn('expiry', function ($voucher) {
                if ($voucher->expiry_date) {
                    $expired = $voucher->is_expired;
                    $badge = $expired ? '<span class="badge bg-danger ms-1">Expired</span>' : '';
                    return $voucher->expiry_date->format('d M Y') . $badge;
                }
                return 'No Expiry';
            })
            ->addColumn('status', function ($voucher) {
                $status = $voucher->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                $trending = $voucher->is_trending ? ' <span class="badge bg-warning text-dark">Trending</span>' : '';
                $featured = $voucher->is_featured ? ' <span class="badge bg-info text-white">Featured</span>' : '';
                return $status . $trending . $featured;
            })
            ->addColumn('action', function ($voucher) {
                return '
                    <a href="' . route('admin.vouchers.edit', $voucher->id) . '" class="btn btn-sm btn-primary">
                        <i class="ri-edit-line"></i>
                    </a>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="' . $voucher->id . '">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                ';
            })
            ->rawColumns(['offer_type', 'expiry', 'status', 'action'])
            ->make(true);
    }

    public function destroy($id)
    {
        try {
            $voucher = Voucher::find($id);
            if (!$voucher) {
                return response()->json(['status' => 'error', 'message' => 'Voucher not found.'], 404);
            }
            $voucher->delete();
            return response()->json(['status' => 'success', 'message' => 'Voucher deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to delete voucher.'], 500);
        }
    }

    public function searchVendors(Request $request)
    {
        $search = $request->get('q', '');
        
        $query = VendorDetail::with('user');
        
        if (!empty($search)) {
            $query->where('business_name', 'LIKE', "%{$search}%")
                ->orWhereHas('user', function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });
        }
        
        $vendors = $query->orderBy('business_name', 'asc')
            ->limit(20)
            ->get();

        $results = $vendors->map(function($vendor) {
            return [
                'id' => $vendor->id,
                'text' => $vendor->business_name . ' (' . ($vendor->user->name ?? 'N/A') . ')'
            ];
        });

        return response()->json(['results' => $results]);
    }

    public function getVendorCategories(Request $request)
    {
        $vendorId = $request->get('vendor_id');
        
        if (empty($vendorId)) {
            return response()->json(['categories' => []]);
        }

        $vendor = VendorDetail::with('categories')->find($vendorId);
        
        if (!$vendor) {
            return response()->json(['categories' => []]);
        }

        $categories = $vendor->categories->map(function($category) {
            return [
                'id' => $category->id,
                'title' => $category->title
            ];
        })->sortBy('title')->values();

        return response()->json(['categories' => $categories]);
    }

    public function getVendorBranches(Request $request)
    {
        $vendorId = $request->get('vendor_id');
        
        if (empty($vendorId)) {
            return response()->json(['branches' => []]);
        }

        $vendor = VendorDetail::with('branches')->find($vendorId);
        
        if (!$vendor) {
            return response()->json(['branches' => []]);
        }

        $branches = $vendor->branches->map(function($branch) {
            return [
                'id' => $branch->id,
                'name' => $branch->name
            ];
        })->sortBy('name')->values();

        return response()->json(['branches' => $branches]);
    }

    

public function export(Request $request)
{
    $query = \App\Models\Voucher::with(['vendorDetail', 'categories']);
    // 🔍 Search
    if (!empty($request->search)) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'ILIKE', "%{$search}%")
              ->orWhereHas('vendorDetail', function ($vq) use ($search) {
                  $vq->where('business_name', 'ILIKE', "%{$search}%");
              });
        });
    }

    // 📅 Date filters
    if ($request->date_from) {
        $query->whereDate('start_date', '>=', $request->date_from);
    }

    if ($request->date_to) {
        $query->whereDate('expiry_date', '<=', $request->date_to);
    }

    // 📂 Category filter
    if (!empty($request->category_id)) {
        $query->whereHas('categories', function ($q) use ($request) {
            $q->where('categories.id', $request->category_id);
        });
    }

    // 🏪 Vendor filter
    if (!empty($request->vendor_detail_id)) {
        $query->where('vendor_detail_id', $request->vendor_detail_id);
    }

    // 🎯 Offer type
    if (!empty($request->offer_type)) {
        $query->where('offer_type', $request->offer_type);
    }

    // 🔥 Status / trending / featured
    if ($request->filled('user_status')) {
        $query->where($request->user_status, 1);
    }

    $vouchers = $query->orderBy('id', 'desc')->get();
    

    return Excel::download(new VouchersExport($vouchers), 'vouchers.xlsx');
}
}
