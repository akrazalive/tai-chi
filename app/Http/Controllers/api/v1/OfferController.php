<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Voucher;
use App\Models\User;
use App\Models\Category;
use App\Models\VoucherFavorite;
use App\Models\VoucherRedemption;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class OfferController extends Controller
{
    use \App\Traits\VoucherAPIResponseTrait;

    /**
     * Get all offers with search and sorting by distance/expiry.
     */
    public function get_offers(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        // Validation rules
        $rules = [
            'access_token' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|numeric',
            'search_text' => 'nullable|string',
            'category_ids' => 'nullable|string',
            'vendor_user_id' => 'nullable|integer',
            'offer_type' => 'nullable|string',
            'is_trending' => 'nullable|integer|in:0,1',
            'is_featured' => 'nullable|integer|in:0,1',
            'limit' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Authentication logic
        $user_id = processAccesToken($request->access_token);
        $user = null;
        if ($user_id > 0) {
            $user = User::find($user_id);
        }
        $user_plan_id = $user->membership_plan_id ?? null;

        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $radius = $request->radius;
        $search = strtolower($request->search_text);

        // Base query for vouchers
        $query = Voucher::active()->notExpired()->available();

        // 1. Search Logic
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw('LOWER(vouchers.title)'), 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw('LOWER(vouchers.description)'), 'LIKE', "%{$search}%")
                    ->orWhereHas('branches', function ($bq) use ($search) {
                        $bq->where(DB::raw('LOWER(name)'), 'LIKE', "%{$search}%")
                            ->orWhere(DB::raw('LOWER(address)'), 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('categories', function ($cq) use ($search) {
                        $cq->where(DB::raw('LOWER(title)'), 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('vendorDetail', function ($vq) use ($search) {
                        $vq->where(DB::raw('LOWER(business_name)'), 'LIKE', "%{$search}%");
                    });
            });
        }

        // 2. Additional Filters (category_ids, vendor_user_id, offer_type)
        if ($request->category_ids) {
            $cat_ids = explode(',', $request->category_ids);
            $query->whereHas('categories', function ($q) use ($cat_ids) {
                $q->whereIn('categories.id', $cat_ids);
            });
        }

        if ($request->vendor_user_id) {
            $query->where('vouchers.user_id', $request->vendor_user_id);
        }

        if ($request->offer_type) {
            $query->where('vouchers.offer_type', $request->offer_type);
        }

        if ($request->has('is_trending') && $request->is_trending == 1) {
            $query->where('vouchers.is_trending', $request->is_trending);
        }

        if ($request->has('is_featured') && $request->is_featured == 1) {
            $query->where('vouchers.is_featured', $request->is_featured);
        }

        // 3. Distance Calculation, Filtering (Radius), and Sorting
        if ($latitude && $longitude) {
            // Join with a subquery to find the minimum distance to any branch for each voucher
            $distance_formula = "6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))";
            
            $subQuery = DB::table('voucher_branches')
                ->join('vendor_branches', 'voucher_branches.vendor_branch_id', '=', 'vendor_branches.id')
                ->select('voucher_id', DB::raw("MIN($distance_formula) AS min_distance"))
                ->setBindings([$latitude, $longitude, $latitude])
                ->groupBy('voucher_id');

            // If radius is passed, ensure the main query only includes vouchers that passed the radius check
            if ($radius) {
                $query->whereHas('branches', function ($bq) use ($latitude, $longitude, $radius, $distance_formula) {
                    $bq->whereRaw("($distance_formula) <= ?", [$latitude, $longitude, $latitude, $radius]);
                });
            }

            $query->leftJoinSub($subQuery, 'distances', function ($join) {
                $join->on('vouchers.id', '=', 'distances.voucher_id');
            });

            // Primary sort: Nearest distance (if branches exist)
            // Secondary sort: Earliest expiry (NULL expiry means unlimited, so show last)
            $query->orderByRaw('CASE WHEN distances.min_distance IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('distances.min_distance', 'asc')
                ->orderByRaw('CASE WHEN vouchers.expiry_date IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('vouchers.expiry_date', 'asc');
        } else {
            // Default sort: Earliest expiry (NULL expiry means unlimited, so show last)
            $query->orderByRaw('CASE WHEN vouchers.expiry_date IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('vouchers.expiry_date', 'asc');
        }

        // 3. Paginate
        $limit = $request->limit ?? 10;
        $vouchers_paginated = $query->with(['branches', 'categories.membershipPlans', 'vendorDetail.user', 'favorites' => function ($q) use ($user_id) {
            $q->where('user_id', $user_id);
        }])
            ->select('vouchers.*')
            ->paginate($limit);

        // 4. Map results to final structure
        $offer_list = collect($vouchers_paginated->items())->map(function ($voucher) use ($latitude, $longitude, $user_id, $user_plan_id) {
            return $this->mapVoucherResponse($voucher, $latitude, $longitude, $user_id, $user_plan_id);
        });

        $status = "1";
        $message = "Offers fetched successfully.";

        $o_data['offers'] = convert_all_elements_to_string($offer_list->toArray(), true);
        $o_data['pagination'] = [
            'total_items' => (string)$vouchers_paginated->total(),
            'total_pages' => (string)$vouchers_paginated->lastPage(),
            'current_page' => (string)$vouchers_paginated->currentPage(),
            'limit' => (string)$vouchers_paginated->perPage(),
        ];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get offers listing with search, filtering, and optional map category data.
     */
    public function get_offers_listing(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        // Validation rules
        $rules = [
            'access_token' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|numeric',
            'search_text' => 'nullable|string',
            'category_ids' => 'nullable|string',
            'vendor_user_id' => 'nullable|integer',
            'offer_type' => 'nullable|string',
            'is_trending' => 'nullable|integer|in:0,1',
            'is_featured' => 'nullable|integer|in:0,1',
            'is_map' => 'nullable|integer|in:0,1',
            'limit' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Authentication logic
        $user_id = processAccesToken($request->access_token);
        $user = null;
        if ($user_id > 0) {
            $user = User::find($user_id);
        }
        $user_plan_id = $user->membership_plan_id ?? null;

        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $radius = $request->radius;
        $search = strtolower($request->search_text);

        // Base query for vouchers
        $query = Voucher::active()->notExpired()->available();

        // 1. Search Logic
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw('LOWER(vouchers.title)'), 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw('LOWER(vouchers.description)'), 'LIKE', "%{$search}%")
                    ->orWhereHas('branches', function ($bq) use ($search) {
                        $bq->where(DB::raw('LOWER(name)'), 'LIKE', "%{$search}%")
                            ->orWhere(DB::raw('LOWER(address)'), 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('categories', function ($cq) use ($search) {
                        $cq->where(DB::raw('LOWER(title)'), 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('vendorDetail', function ($vq) use ($search) {
                        $vq->where(DB::raw('LOWER(business_name)'), 'LIKE', "%{$search}%");
                    });
            });
        }

        // 2. Additional Filters (category_ids, vendor_user_id, offer_type)
        if ($request->category_ids) {
            $cat_ids = explode(',', $request->category_ids);
            $query->whereHas('categories', function ($q) use ($cat_ids) {
                $q->whereIn('categories.id', $cat_ids);
            });
        }

        if ($request->vendor_user_id) {
            $query->where('vouchers.user_id', $request->vendor_user_id);
        }

        if ($request->offer_type) {
            $query->where('vouchers.offer_type', $request->offer_type);
        }

        if ($request->has('is_trending')) {
            $query->where('vouchers.is_trending', $request->is_trending);
        }

        if ($request->has('is_featured')) {
            $query->where('vouchers.is_featured', $request->is_featured);
        }

        // 3. Distance Calculation, Filtering (Radius)
        if ($latitude && $longitude) {
            $distance_formula = "6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))";
            
            if ($radius) {
                $query->whereHas('branches', function ($bq) use ($latitude, $longitude, $radius, $distance_formula) {
                    $bq->whereRaw("($distance_formula) <= ?", [$latitude, $longitude, $latitude, $radius]);
                });
            }

            $subQuery = DB::table('voucher_branches')
                ->join('vendor_branches', 'voucher_branches.vendor_branch_id', '=', 'vendor_branches.id')
                ->select('voucher_id', DB::raw("MIN($distance_formula) AS min_distance"))
                ->setBindings([$latitude, $longitude, $latitude])
                ->groupBy('voucher_id');

            $query->leftJoinSub($subQuery, 'distances', function ($join) {
                $join->on('vouchers.id', '=', 'distances.voucher_id');
            });
        }

        // Handle is_map Logic
        if ($request->is_map == 1) {
            $filtered_counts = DB::table('voucher_categories')
                ->joinSub($query->select('vouchers.id'), 'filtered_vouchers', function($join) {
                    $join->on('voucher_categories.voucher_id', '=', 'filtered_vouchers.id');
                })
                ->select('category_id', DB::raw('count(*) as count'))
                ->groupBy('category_id')
                ->pluck('count', 'category_id');

            // Get global counts (active/available)
            $global_counts = Category::whereHas('vouchers', function($q) {
                $q->active()->notExpired()->available();
            })
            ->withCount(['vouchers' => function($q) {
                $q->active()->notExpired()->available();
            }])
            ->get()
            ->pluck('vouchers_count', 'id');

            // Categories list with both counts
            $categories_data = Category::where('status', 1)->get()->map(function($cat) use ($filtered_counts, $global_counts) {
                return [
                    'id' => (string)$cat->id,
                    'title' => $cat->title,
                    'image_url' => $cat->image_url,
                    'icon_url' => $cat->icon_url,
                    'filtered_offers_count' => (string)($filtered_counts[$cat->id] ?? 0),
                    'global_offers_count' => (string)($global_counts[$cat->id] ?? 0),
                ];
            });

            $o_data['categories'] = $categories_data->toArray();
        }else{
            $o_data['categories'] = [];
        }

        // 3. Sorting and Pagination for listing
        if ($latitude && $longitude) {
            $query->orderByRaw('CASE WHEN distances.min_distance IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('distances.min_distance', 'asc')
                ->orderByRaw('CASE WHEN vouchers.expiry_date IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('vouchers.expiry_date', 'asc');
        } else {
            $query->orderByRaw('CASE WHEN vouchers.expiry_date IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('vouchers.expiry_date', 'asc');
        }

        $limit = $request->limit ?? 10;
        $vouchers_paginated = $query->with(['branches', 'categories.membershipPlans', 'vendorDetail.user', 'favorites' => function ($q) use ($user_id) {
            $q->where('user_id', $user_id);
        }])
            ->select('vouchers.*')
            ->paginate($limit);

        $offer_list = collect($vouchers_paginated->items())->map(function ($voucher) use ($latitude, $longitude, $user_id, $user_plan_id) {
            return $this->mapVoucherResponse($voucher, $latitude, $longitude, $user_id, $user_plan_id);
        });

        $status = "1";
        $message = "Offers fetched successfully.";

        $o_data['offers'] = convert_all_elements_to_string($offer_list->toArray(), true);
        $o_data['pagination'] = [
            'total_items' => (string)$vouchers_paginated->total(),
            'total_pages' => (string)$vouchers_paginated->lastPage(),
            'current_page' => (string)$vouchers_paginated->currentPage(),
            'limit' => (string)$vouchers_paginated->perPage(),
        ];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Toggle favorite/unfavorite for an offer.
     */
    public function toggle_favourite(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'voucher_id' => 'required|exists:vouchers,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);

        $favourite = VoucherFavorite::where('user_id', $user_id)
            ->where('voucher_id', $request->voucher_id)
            ->first();

        if ($favourite) {
            $favourite->delete();
            $message = "Offer removed from favourites.";
            $o_data['is_favourite'] = "0";
        } else {
            VoucherFavorite::create([
                'user_id' => $user_id,
                'voucher_id' => $request->voucher_id,
            ]);
            $message = "Offer added to favourites.";
            $o_data['is_favourite'] = "1";
        }

        $status = "1";
        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get user's favourite offers.
     */
    public function get_favourite_offers(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'limit' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        $user = User::find($user_id);
        $user_plan_id = $user->membership_plan_id ?? null;

        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // Base query for vouchers favorited by user
        $query = Voucher::active()
            ->whereHas('favorites', function ($q) use ($user_id) {
                $q->where('user_id', $user_id);
            });

        // Distance Calculation and Sorting
        if ($latitude && $longitude) {
            $distance_formula = "6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))";
            
            $subQuery = DB::table('voucher_branches')
                ->join('vendor_branches', 'voucher_branches.vendor_branch_id', '=', 'vendor_branches.id')
                ->select('voucher_id', DB::raw("MIN($distance_formula) AS min_distance"))
                ->setBindings([$latitude, $longitude, $latitude])
                ->groupBy('voucher_id');

            $query->leftJoinSub($subQuery, 'distances', function ($join) {
                $join->on('vouchers.id', '=', 'distances.voucher_id');
            });

            $query->orderByRaw('CASE WHEN distances.min_distance IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('distances.min_distance', 'asc')
                ->orderByRaw('CASE WHEN vouchers.expiry_date IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('vouchers.expiry_date', 'asc');
        } else {
            $query->orderByRaw('CASE WHEN vouchers.expiry_date IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('vouchers.expiry_date', 'asc');
        }

        $limit = $request->limit ?? 10;
        $vouchers_paginated = $query->with(['branches', 'categories.membershipPlans', 'vendorDetail.user', 'favorites' => function ($q) use ($user_id) {
            $q->where('user_id', $user_id);
        }])
            ->select('vouchers.*')
            ->paginate($limit);

        $offer_list = collect($vouchers_paginated->items())->map(function ($voucher) use ($latitude, $longitude, $user_id, $user_plan_id) {
            return $this->mapVoucherResponse($voucher, $latitude, $longitude, $user_id, $user_plan_id);
        });

        $status = "1";
        $message = "Favourite offers fetched successfully.";
        $o_data['offers'] = convert_all_elements_to_string($offer_list->toArray(), true);
        $o_data['pagination'] = [
            'total_items' => (string)$vouchers_paginated->total(),
            'total_pages' => (string)$vouchers_paginated->lastPage(),
            'current_page' => (string)$vouchers_paginated->currentPage(),
            'limit' => (string)$vouchers_paginated->perPage(),
        ];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get details of a single category.
     */
    public function get_category_details(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'nullable',
            'category_id' => 'required|exists:categories,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = processAccesToken($request->access_token);
        $user = null;
        if ($user_id > 0) {
            $user = User::find($user_id);
        }
        $user_plan_id = $user->membership_plan_id ?? null;

        $category_id = $request->category_id;
        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // 1. Get Category Info
        $category = Category::with('membershipPlans')->find($category_id);
        
        // Locking logic for the category itself (from CategoryController)
        $cat_plan_ids = $category->membershipPlans->pluck('id')->toArray();
        $is_locked = '0';
        if ($user_id <= 0) {
            $is_locked = '1';
        } elseif (count($cat_plan_ids) > 0) {
            if (!$user_plan_id || !in_array($user_plan_id, $cat_plan_ids)) {
                $is_locked = '1';
            }
        }

        $badge = "";
        if ($category->membershipPlans->count() > 0) {
            $badge = $category->membershipPlans->sortBy('price')->first()->title;
        }

        // 2. Get Vendors (Limit 5)
        $vendors = $category->vendors()
            ->with(['user'])
            ->where('vendor_details.status', 1)
            ->whereHas('vouchers', function ($q) {
                $q->whereNull('vouchers.deleted_at');
            })
            ->limit(5)
            ->get();

        // 3. Get Offers (Expiring soon, Limit 10)
        $offers_query = $category->vouchers()
            ->active()
            ->notExpired()
            ->available()
            ->with(['branches', 'categories.membershipPlans', 'vendorDetail.user', 'favorites' => function ($q) use ($user_id) {
                $q->where('user_id', $user_id);
            }])
            ->orderByRaw('CASE WHEN vouchers.expiry_date IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('vouchers.expiry_date', 'asc')
            ->limit(10);
            
        $vouchers = $offers_query->get();

        // Map results
        $vendor_list = $vendors->map(function ($vendor) {
            return [
                'id' => (string)$vendor->id,
                'business_name' => $vendor->business_name,
                'business_description' => $vendor->business_description,
                'address' => $vendor->address,
                'logo_url' => $vendor->logo_url,
                'user' => $vendor->user ? [
                    'id' => (string)$vendor->user->id,
                    'name' => $vendor->user->name,
                    'username' => $vendor->user->username,
                    'email' => $vendor->user->email,
                    'user_image_url' => $vendor->user->user_image_url,
                ] : null
            ];
        });

        $offer_list = $vouchers->map(function ($voucher) use ($latitude, $longitude, $user_id, $user_plan_id) {
            return $this->mapVoucherResponse($voucher, $latitude, $longitude, $user_id, $user_plan_id);
        });

        $o_data['category'] = [
            'id' => (string)$category->id,
            'title' => $category->title,
            'description' => $category->description,
            'image_url' => $category->image_url,
            'icon_url' => $category->icon_url,
            'badge' => $badge,
            'is_locked' => $is_locked,
            'vendors_count' => (string)$vendors->count(), // Note: this is count from current limited set, maybe user wants total count?
            'offers_count' => (string)$vouchers->count(),
        ];

        $o_data['vendors'] = convert_all_elements_to_string($vendor_list->toArray(), true);
        $o_data['offers'] = convert_all_elements_to_string($offer_list->toArray(), true);

        $status = "1";
        $message = "Category details fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get details of a single offer (voucher).
     */
    public function get_offer_details(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'nullable',
            'offer_id' => 'required|exists:vouchers,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Authentication logic
        $user_id = processAccesToken($request->access_token);
        $user = null;
        if ($user_id > 0) {
            $user = User::find($user_id);
        }
        $user_plan_id = $user->membership_plan_id ?? null;

        $offer_id = $request->offer_id;
        $latitude = $request->latitude;
        $longitude = $request->longitude;

        $voucher = Voucher::with(['branches', 'categories.membershipPlans', 'vendorDetail.user', 'favorites' => function ($q) use ($user_id) {
            $q->where('user_id', $user_id);
        }])->withCount('redemptions')->find($offer_id);

        if (!$voucher) {
            $message = "Offer not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

       
         
           $total_count=$voucher->total_count;
           $remaining_count = $total_count-$voucher->redemptions_count;
            if($voucher->voucher_limit_type=='per_user'){
                 $total_count=$voucher->per_user_limit;
                 $redemptions_count=VoucherRedemption::where('voucher_id', $voucher->id)->where('user_id', $user_id)->count();
                 $remaining_count = $total_count-$redemptions_count;
            }

        $offer_details = $this->mapVoucherResponse($voucher, $latitude, $longitude, $user_id, $user_plan_id);

        $status = "1";
        $message = "Offer details fetched successfully.";
        $o_data['offer'] = convert_all_elements_to_string($offer_details, true);
        $o_data['remaining_count'] = (string)$remaining_count;

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get all offers for the authenticated vendor with redemption stats.
     */
    public function get_vendor_offers(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'limit' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
            'status_filter' => 'nullable|in:active,expired,all',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $vendor_user_id = validateAccesToken($request->access_token);
        $vendor = User::find($vendor_user_id);

        if (!$vendor) {
            $message = "Vendor not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Query vouchers owned by this vendor
        // Query vouchers owned by this vendor
        // If role is 4 (staff), use vendor_user_id (the parent vendor ID), otherwise use own ID.
        $owner_id = ($vendor->role == 4) ? $vendor->vendor_user_id : $vendor_user_id;

        $query = Voucher::with(['categories'])
            ->where('user_id', $owner_id);
            
        if ($vendor->role == 4) {
             $query->withCount(['redemptions' => function($q) use ($vendor_user_id) {
                 $q->where('vendor_user_id', $vendor_user_id);
             }]);
        } else {
             $query->withCount('redemptions');
        }
            
        $query->orderBy('created_at', 'desc');

        // Apply status filter
        $status_filter = $request->status_filter ?? 'all';
        if ($status_filter === 'active') {
            $query->where('status', 1)
                ->where(function($q) {
                    $q->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>', now());
                });
        } elseif ($status_filter === 'expired') {
            $query->where(function($q) {
                $q->where('status', 0)
                  ->orWhere('expiry_date', '<=', now());
            });
        }

        $vouchers = $query->paginate($request->limit ?? 10);

        $list = collect($vouchers->items())->map(function ($voucher) {
            // Calculate offer text
            $currency = config('global.default_currency_code', '£');
            $offer_text = "";
            if ($voucher->offer_type == 'percentage') {
                $offer_text = number_format($voucher->discount_value, 0) . "% OFF";
            } elseif ($voucher->offer_type == 'fixed') {
                $offer_text = $currency . number_format($voucher->discount_value, 2) . " OFF";
            } elseif ($voucher->offer_type == 'buy_one_get_one') {
                $offer_text = "1 for 1";
            } elseif ($voucher->offer_type == 'buy_two_get_one') {
                $offer_text = "2 for 1";
            }

            // Get category name
            $category_name = "";
            if ($voucher->categories->count() > 0) {
                $category_name = $voucher->categories->first()->title;
            }

            // Determine status
            $is_expired = $voucher->expiry_date && $voucher->expiry_date->isPast();
            $voucher_status = $is_expired ? 'Expired' : ($voucher->status ? 'Active' : 'Inactive');
            
            // Format expiry date
            $expiry_text = "";
            if ($voucher->expiry_date) {
                if ($is_expired) {
                    $expiry_text = "Expired on: " . $voucher->expiry_date->format('d M Y h:i A');
                } else {
                    $expiry_text = $voucher->expiry_date->format('d M Y h:i A');
                }
            }
            
            $total_count=$voucher->total_count;
            if($voucher->voucher_limit_type=='per_user'){
                 $total_count=$voucher->per_user_limit;
            }

            return [
                'id' => (string)$voucher->id,
                'title' => $voucher->title,
                'category_name' => $category_name,
                'offer_text' => $offer_text,
                'image_url' => $voucher->image_url,
                'voucher_limit_type' => $voucher->voucher_limit_type,
                'redeemed_count' => (string)$voucher->redemptions_count,
                'total_count' => $total_count ? (string)$total_count : 'Unlimited',
                'status' => $voucher_status,
                'expiry_date' => $expiry_text,
                'created_at' => $voucher->created_at->format('d M Y h:i A'),
            ];
        });

        $o_data['list'] = $list;
        $o_data['pagination'] = [
            'total_items' => (string)$vouchers->total(),
            'total_pages' => (string)$vouchers->lastPage(),
            'current_page' => (string)$vouchers->currentPage(),
            'limit' => (string)$vouchers->perPage(),
        ];

        $status = "1";
        $message = "Vendor offers fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => convert_all_elements_to_string($o_data),
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get redeemed/expired offers for the authenticated vendor.
     */
    public function get_vendor_redeemed_offers(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'limit' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $vendor_user_id = validateAccesToken($request->access_token);
        $vendor = User::find($vendor_user_id);

        if (!$vendor) {
            $message = "Vendor not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }


        // Query expired vouchers owned by this vendor that have redemptions
        // If role is 4 (staff), use vendor_user_id (the parent vendor ID), otherwise use own ID.
        $owner_id = ($vendor->role == 4) ? $vendor->vendor_user_id : $vendor_user_id;

        $query = Voucher::with(['categories'])
            ->where('user_id', $owner_id)
            ->orderBy('expiry_date', 'desc');

        if ($vendor->role == 4) {
             $query->whereHas('redemptions', function($q) use ($vendor_user_id) {
                 $q->where('vendor_user_id', $vendor_user_id);
             });
             $query->withCount(['redemptions' => function($q) use ($vendor_user_id) {
                 $q->where('vendor_user_id', $vendor_user_id);
             }]);
        } else {
             $query->whereHas('redemptions');
             $query->withCount('redemptions');
        }

        $vouchers = $query->paginate($request->limit ?? 10);

        $list = collect($vouchers->items())->map(function ($voucher) {
            // Calculate offer text
            $currency = config('global.default_currency_code', '£');
            $offer_text = "";
            if ($voucher->offer_type == 'percentage') {
                $offer_text = number_format($voucher->discount_value, 0) . "% OFF";
            } elseif ($voucher->offer_type == 'fixed') {
                $offer_text = $currency . number_format($voucher->discount_value, 2) . " OFF";
            } elseif ($voucher->offer_type == 'buy_one_get_one') {
                $offer_text = "1 for 1";
            } elseif ($voucher->offer_type == 'buy_two_get_one') {
                $offer_text = "2 for 1";
            }

            // Get category name
            $category_name = "";
            if ($voucher->categories->count() > 0) {
                $category_name = $voucher->categories->first()->title;
            }

            // Format expiry date
            $expiry_text = "";
            if ($voucher->expiry_date) {
                $expiry_text = "Expired on: " . $voucher->expiry_date->format('d M Y h:i A');
            }
            
             $total_count=$voucher->total_count;
            if($voucher->voucher_limit_type=='per_user'){
                 $total_count=$voucher->per_user_limit;
            }

            return [
                'id' => (string)$voucher->id,
                'title' => $voucher->title,
                'category_name' => $category_name,
                'offer_text' => $offer_text,
                'image_url' => $voucher->image_url,
                'redeemed_count' => (string)$voucher->redemptions_count,
                'voucher_limit_type' => $voucher->voucher_limit_type,
                'total_count' => $total_count ? (string)$total_count : 'Unlimited',
                'expiry_date' => $expiry_text,
            ];
        });

        $o_data['list'] = $list;
        $o_data['pagination'] = [
            'total_items' => (string)$vouchers->total(),
            'total_pages' => (string)$vouchers->lastPage(),
            'current_page' => (string)$vouchers->currentPage(),
            'limit' => (string)$vouchers->perPage(),
        ];

        $status = "1";
        $message = "Vendor redeemed offers fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => convert_all_elements_to_string($o_data),
            'errors' => (object) $errors
        ]);
    }
}

