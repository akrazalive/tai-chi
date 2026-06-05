<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Category;
use App\Models\MembershipPlan;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VendorDetail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class HomeController extends Controller
{
    use \App\Traits\VoucherAPIResponseTrait;
    use \App\Traits\VendorAPIResponseTrait;

    /**
     * Get data for the mobile app home screen.
     */
    public function get_home_data(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $user_id = processAccesToken($request->access_token);
        $user = null;
        if ($user_id > 0) {
            $user = User::find($user_id);
        }
        $user_plan_id = $user->membership_plan_id ?? null;
        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // 1. Fetch Banners
        $banners = Banner::where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->with(['voucher', 'vendorDetail'])
            ->get();

        $banner_list = $banners->map(function ($banner) {
            $banner_data = [
                'id' => (string)$banner->id,
                'title' => $banner->title ?? '',
                'subtitle' => $banner->subtitle ?? '',
                'tagline' => $banner->tagline ?? '',
                'image_url' => $banner->image_url,
                'link_type' => $banner->link_type,
                'external_url' => $banner->external_url ?? '',
            ];

            // Voucher data (empty object if null)
            if ($banner->link_type == 'voucher' && $banner->voucher) {
                $banner_data['voucher'] = [
                    'id' => (string)$banner->voucher->id,
                    'title' => $banner->voucher->title,
                    'image_url' => $banner->voucher->image_url,
                    'offer_type' => $banner->voucher->offer_type,
                    'discount_value' => (string)$banner->voucher->discount_value,
                ];
            } else {
                $banner_data['voucher'] = (object)[];
            }

            // Vendor data (empty object if null)
            if ($banner->link_type == 'vendor' && $banner->vendorDetail) {
                $banner_data['vendor_detail'] = [
                    'id' => (string)$banner->vendorDetail->id,
                    'business_name' => $banner->vendorDetail->business_name,
                    'logo_url' => $banner->vendorDetail->logo_url,
                ];
            } else {
                $banner_data['vendor_detail'] = (object)[];
            }

            return $banner_data;
        });

        // 2. Fetch 6 Categories
        $categories = Category::where('status', 1)
    ->with(['membershipPlans'])
    ->get()
    ->map(function ($cat) use ($user_id, $user_plan_id) {

        $plans = $cat->membershipPlans;
        $plan_ids = $plans->pluck('id')->toArray();

        // 🔒 SAME LOCK LOGIC
        $is_locked = '0';

        if ($user_id <= 0) {
            $is_locked = '1';
        } elseif ($plans->count() > 0) {
            if (!$user_plan_id || !in_array($user_plan_id, $plan_ids)) {
                $is_locked = '1';
            }
        }

        // 🏷 Badge
        $badge = "";
        if ($plans->count() > 0) {
            $badge = $plans->sortBy('price')->first()->title;
        }

        return [
            'id' => (string)$cat->id,
            'title' => $cat->title,
            'image_url' => $cat->image_url,
            'icon_url' => $cat->icon_url,
            'badge' => $badge,
            'is_locked' => $is_locked
        ];
    });

        // 4. Fetch Plans if user doesn't have an active plan
        $plans_list = [];
        $has_active_plan = false;
        
        if ($user) {
            if ($user->membership_plan_id && $user->membership_expiry_date) {
                if (strtotime($user->membership_expiry_date) > time()) {
                    $has_active_plan = true;
                }
            }
        }

        if (!$has_active_plan) {
            $plans = MembershipPlan::where('status', 1)
                ->withCount('categories')
                ->orderBy('price', 'asc')
                ->get();
            
            foreach ($plans as $plan) {
                $plans_list[] = [
                    'id' => (string)$plan->id,
                    'title' => $plan->title,
                    'subtitle' => $plan->subtitle ?? '',
                    'price' => (string)$plan->price,
                    'no_of_days' => (string)$plan->no_of_days,
                    'icon_image_url' => $plan->icon_image_url,
                    'categories_count' => (string)$plan->categories_count,
                ];
            }
        }

        $o_data['banners'] = convert_all_elements_to_string($banner_list->toArray(), true);
        $o_data['categories'] = convert_all_elements_to_string($categories->toArray(), true);
        $o_data['plans'] = convert_all_elements_to_string($plans_list, true);
        $o_data['has_active_plan'] = $has_active_plan ? "1" : "0";

        $status = "1";
        $message = "Home data fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    public function get_home_sections(Request $request)
{
    $status = "0";
    $message = "";
    $o_data = [];
    $errors = [];

    $user_id = processAccesToken($request->access_token);
    $user = null;

    if ($user_id > 0) {
        $user = User::find($user_id);
    }

    $user_plan_id = $user->membership_plan_id ?? null;
    $latitude = $request->latitude;
    $longitude = $request->longitude;

    $limit = $request->limit ?? 10;

    // Optional radius (default 50km to avoid global mix)
    $radius = $request->radius ?? 50;

    $distance_formula = "6371 * acos(
        cos(radians(?)) * cos(radians(vendor_branches.latitude)) *
        cos(radians(vendor_branches.longitude) - radians(?)) +
        sin(radians(?)) * sin(radians(vendor_branches.latitude))
    )";

    $sections_paginated = \App\Models\HomeSection::where('status', 1)
        ->with(['vouchers' => function($q) use ($user_id, $latitude, $longitude, $radius, $distance_formula) {

            $q->active()
              ->notExpired()
              ->with([
                  'branches',
                  'categories.membershipPlans',
                  'vendorDetail.user',
                  'favorites' => function($fq) use ($user_id) {
                      $fq->where('user_id', $user_id);
                  }
              ]);

            // ✅ GEO LOGIC ONLY IF LAT/LONG EXISTS
            if ($latitude && $longitude) {

                $subQuery = DB::table('voucher_branches')
                    ->join('vendor_branches', 'voucher_branches.vendor_branch_id', '=', 'vendor_branches.id')
                    ->select('voucher_id', DB::raw("MIN($distance_formula) AS min_distance"))
                    ->whereRaw("($distance_formula) <= ?", [
                        $latitude,
                        $longitude,
                        $latitude,
                        $radius
                    ])
                    ->setBindings([$latitude, $longitude, $latitude], 'select')
                    ->groupBy('voucher_id');

                $q->leftJoinSub($subQuery, 'distances', function ($join) {
                    $join->on('vouchers.id', '=', 'distances.voucher_id');
                });

                // ✅ remove far-away vouchers completely
                $q->whereNotNull('distances.min_distance');

                // nearest first
                $q->orderBy('distances.min_distance', 'asc');
            }

            $q->select('vouchers.*');
        }])
        ->orderBy('sort_order', 'asc')
        ->paginate($limit);

    $sections_list = collect($sections_paginated->items())->map(function($section) use ($latitude, $longitude, $user_id, $user_plan_id) {

        $vouchers = $section->vouchers->map(function($v) use ($latitude, $longitude, $user_id, $user_plan_id) {
            return $this->mapVoucherResponse($v, $latitude, $longitude, $user_id, $user_plan_id);
        });

        return [
            'id' => (string)$section->id,
            'title' => $section->title,
            'type' => $section->type,
            'category_id' => $section->category_id,
            'icon_url' => $section->icon_url,
            'vouchers' => $vouchers
        ];
    });

    $status = "1";
    $message = "Home sections fetched successfully.";

    $o_data['sections'] = convert_all_elements_to_string($sections_list->toArray());
    $o_data['pagination'] = [
        'total_items' => (string)$sections_paginated->total(),
        'total_pages' => (string)$sections_paginated->lastPage(),
        'current_page' => (string)$sections_paginated->currentPage(),
        'limit' => (string)$sections_paginated->perPage(),
    ];

    return response()->json([
        'status' => $status,
        'message' => $message,
        'oData' => (object) $o_data,
        'errors' => (object) $errors
    ]);
}

/**
 * Global search for vendors (by tags/name) and offers (by title/description).
 */
public function global_search(Request $request)
{
    $status = "0";
    $message = "";
    $o_data = [];
    $errors = [];

    $rules = [
        'access_token' => 'nullable',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
        'search_text' => 'nullable',
        'limit' => 'nullable|integer|min:1',
    ];

    $validator = Validator::make($request->all(), $rules);
    if ($validator->fails()) {
        $errors = $validator->errors();
        $message = $validator->errors()->first();
        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
    }

    $user_id = processAccesToken($request->access_token);
    $user = null;
    if ($user_id > 0) {
        $user = User::find($user_id);
    }
    $user_plan_id = $user->membership_plan_id ?? null;

    $latitude = $request->latitude;
    $longitude = $request->longitude;
    $search = strtolower($request->search_text);
    $limit = $request->limit ?? 20;

    // 1. Search Vendors (ONLY by Tags as requested)
    $vendorsQuery = VendorDetail::where('status', 1)
        ->whereHas('tags', function($t) use ($search) {
            if($search){
                $t->where(DB::raw('LOWER(name)'), 'LIKE', "%{$search}%");
            }
        });

    $vendors = $vendorsQuery->with(['categories', 'branches', 'vouchers'])
        ->limit($limit)
        ->get();

    $vendor_list = $vendors->map(function($v) use ($latitude, $longitude) {
        return $this->mapVendorResponse($v, $latitude, $longitude);
    });

    // 2. Search Offers (Vouchers)
    // $vouchersQuery = Voucher::active()->notExpired()->available()
    //     ->where(function($q) use ($search) {
    //         $q->where(DB::raw('LOWER(title)'), 'LIKE', "%{$search}%")
    //           ->orWhere(DB::raw('LOWER(description)'), 'LIKE', "%{$search}%");
    //     });

    // $vouchers = $vouchersQuery->with(['branches', 'categories.membershipPlans', 'vendorDetail.user', 'favorites' => function ($q) use ($user_id) {
    //         $q->where('user_id', $user_id);
    //     }])
    //     ->limit($limit)
    //     ->get();

    // $offer_list = $vouchers->map(function($v) use ($latitude, $longitude, $user_id, $user_plan_id) {
    //     return $this->mapVoucherResponse($v, $latitude, $longitude, $user_id, $user_plan_id);
    // });

    $status = "1";
    $message = "Search results fetched successfully.";
    $o_data['vendors'] = convert_all_elements_to_string($vendor_list->toArray(), true);
    $o_data['offers'] = [];//convert_all_elements_to_string($offer_list->toArray(), true);

    return response()->json([
        'status' => $status,
        'message' => $message,
        'oData' => (object) $o_data,
        'errors' => (object) $errors
    ]);
}
}
