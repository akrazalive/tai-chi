<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorDetail;
use App\Models\Category;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use App\Models\User;
use App\Models\VendorOpeningHour;
use App\Models\VendorDocument;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class VendorController extends Controller
{
    use \App\Traits\VendorAPIResponseTrait;
    use \App\Traits\VoucherAPIResponseTrait;
    /**
     * Get a list of vendors with filters and location-based search.
     */
    public function get_vendors(Request $request)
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
            'offer_type' => 'nullable|string',
            'limit' => 'nullable|integer|min:1',
            'page' => 'nullable|integer|min:1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $radius = $request->radius;
        $search = strtolower($request->search_text);

        // Base query - only active vendors
        $query = VendorDetail::where('vendor_details.status', 1);

        // Show vendor only if it has a voucher added
        $query->whereHas('vouchers', function ($q) {
            $q->whereNull('vouchers.deleted_at');
        });

        // 1. Search Logic (Vendor Name or Tags)
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw('LOWER(business_name)'), 'LIKE', "%{$search}%")
                  ->orWhereHas('tags', function ($t) use ($search) {
                      $t->where(DB::raw('LOWER(name)'), 'LIKE', "%{$search}%");
                  });
            });
        }

        // 2. Category Filter
        if ($request->category_ids) {
            $cat_ids = explode(',', $request->category_ids);
            $query->whereHas('categories', function ($q) use ($cat_ids) {
                $q->whereIn('categories.id', $cat_ids);
            });
        }

        // 3. Offer Type Filter
        if ($request->offer_type) {
            $query->whereHas('vouchers', function ($q) use ($request) {
                $q->active()->notExpired()->available()
                  ->where('offer_type', $request->offer_type);
            });
        }

        // 4. Distance Calculation, Filtering (Radius), and Sorting
        if ($latitude && $longitude) {
            // Join with a subquery to find the minimum distance to any branch for each vendor
            $distance_formula = "6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))";
            
            $subQuery = DB::table('vendor_branches')
                ->select('vendor_detail_id', DB::raw("MIN($distance_formula) AS min_distance"))
                ->setBindings([$latitude, $longitude, $latitude])
                ->groupBy('vendor_detail_id');

            if ($radius) {
                // Ensure main query filters by vendors that have branches within radius
                $query->whereHas('branches', function ($bq) use ($latitude, $longitude, $radius, $distance_formula) {
                    $bq->whereRaw("($distance_formula) <= ?", [$latitude, $longitude, $latitude, $radius]);
                });
            }

            $query->leftJoinSub($subQuery, 'distances', function ($join) {
                $join->on('vendor_details.id', '=', 'distances.vendor_detail_id');
            });

            // Sort by distance (nearest first)
            $query->orderByRaw('CASE WHEN distances.min_distance IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('distances.min_distance', 'asc');
        } else {
            // Default sort: latest vendors
            $query->orderBy('vendor_details.created_at', 'desc');
        }

        // 5. Paginate
        $limit = $request->limit ?? 10;
        $vendors_paginated = $query->with(['categories', 'branches', 'vouchers' => function($q) {
                $q->active()->notExpired()->available();
            }])
            ->select('vendor_details.*')
            ->paginate($limit);

        // 6. Map results to final structure
        $vendor_list = collect($vendors_paginated->items())->map(function ($vendor) use ($latitude, $longitude) {
            return $this->mapVendorResponse($vendor, $latitude, $longitude);
        });

        $status = "1";
        $message = "Vendors fetched successfully.";

        $o_data['vendors'] = convert_all_elements_to_string($vendor_list->toArray(), true);
        $o_data['pagination'] = [
            'total_items' => (string)$vendors_paginated->total(),
            'total_pages' => (string)$vendors_paginated->lastPage(),
            'current_page' => (string)$vendors_paginated->currentPage(),
            'limit' => (string)$vendors_paginated->perPage(),
        ];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }



    /**
     * Get details of a single vendor including offers, branches, and opening hours.
     */
    public function get_vendor_details(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'nullable',
            'vendor_id' => 'required|exists:vendor_details,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Authentication logic for favorites and membership check
        $user_id = processAccesToken($request->access_token);
        $user = null;
        if ($user_id > 0) {
            $user = \App\Models\User::find($user_id);
        }
        $user_plan_id = $user->membership_plan_id ?? null;

        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // Fetch Vendor with relations
        $vendor = VendorDetail::with([
            'user', 
            'categories.membershipPlans', 
            'openingHours', 
            'branches',
            'vouchers' => function ($q) use ($user_id) {
                $q->active()->notExpired()->available()
                  ->with(['branches', 'categories.membershipPlans', 'vendorDetail.user', 'favorites' => function($fq) use ($user_id) {
                      $fq->where('user_id', $user_id);
                  }]);
            }
        ])->find($request->vendor_id);

        if (!$vendor) {
            return response()->json(['status' => $status, 'message' => 'Vendor not found.', 'oData' => (object) $o_data], 200);
        }

        // 1. Basic Info
        $main_category = $vendor->categories->first();
        
        $vendor_info = [
            'id' => (string)$vendor->id,
            'business_name' => $vendor->business_name,
            'about' => $vendor->business_description,
            'logo_url' => $vendor->logo_url,
            'banner_url' => $vendor->banner_url,
            'pricing_service_catalogue_url' => $vendor->pricing_service_catalogue_url,
            'facebook_url' => $vendor->facebook_url ?? '',
            'instagram_url' => $vendor->instagram_url ?? '',
            'linkedin_url' => $vendor->linkedin_url ?? '',
            'category_name' => $main_category ? $main_category->title : '',
            'categories' => $vendor->categories->map(function ($cat) {
                return [
                    'id' => (string)$cat->id,
                    'title' => $cat->title,
                    'image_url' => $cat->image_url,
                    'icon_url' => $cat->icon_url
                ];
            }),
            'contact_info' => [
                'email' => $vendor->user->email ?? '',
                'phone' => ($vendor->user->dial_code ?? '') . ($vendor->user->phone ?? ''),
                'address' => $vendor->address ?? '',
                'website' => $vendor->website ?? '',
                'facebook_url' => $vendor->facebook_url ?? '',
                'instagram_url' => $vendor->instagram_url ?? '',
                'linkedin_url' => $vendor->linkedin_url ?? '',
            ]
        ];

        // 2. Opening Hours
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $formatted_hours = [];
        $opening_hours_map = $vendor->openingHours->keyBy('day');
        
        foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $index => $short_day) {
            $day_full = $days[$index];
            $hour = $opening_hours_map->get($short_day);
            
            if ($hour && !$hour->is_closed) {
                $formatted_hours[] = [
                    'day' => $day_full,
                    'status' => 'Open',
                    'time' => \Carbon\Carbon::parse($hour->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($hour->end_time)->format('H:i')
                ];
            } else {
                $formatted_hours[] = [
                    'day' => $day_full,
                    'status' => 'Closed',
                    'time' => 'Closed'
                ];
            }
        }
        $vendor_info['opening_hours'] = $formatted_hours;

        // 3. Branches & Google Maps Link
        $vendor_info['branches'] = $vendor->branches->map(function ($branch) use ($latitude, $longitude) {
            $dist = 0;
            if ($latitude && $longitude) {
                $dist = 6371 * acos(cos(deg2rad($latitude)) * cos(deg2rad($branch->latitude)) * cos(deg2rad($branch->longitude) - deg2rad($longitude)) + sin(deg2rad($latitude)) * sin(deg2rad($branch->latitude)));
            }
            return [
                'id' => (string)$branch->id,
                'name' => $branch->name,
                'address' => $branch->address,
                'latitude' => (string)$branch->latitude,
                'longitude' => (string)$branch->longitude,
                'distance_km' => number_format($dist, 2),
                'google_maps_url' => "https://www.google.com/maps/search/?api=1&query={$branch->latitude},{$branch->longitude}"
            ];
        });

        // 4. Offers Logic (Sort by distance if available, then expiry, limit 3)
        $total_available_offers = $vendor->vouchers->count();
        
        $all_vouchers = $vendor->vouchers->map(function ($voucher) use ($latitude, $longitude, $user_id, $user_plan_id) {
            return $this->mapVoucherResponse($voucher, $latitude, $longitude, $user_id, $user_plan_id);
        });

        // Sorting: Nearest first (if distance exists), then Expiring soon
        $sorted_offers = $all_vouchers->sortBy(function($offer) {
            return [
                $offer['distance_km'] ?? 999999, // Nearest first
                $offer['expiry_timestamp']      // Then expiring soon
            ];
        })->take(50)->values();

        $vendor_info['available_offers_count'] = (string)$all_vouchers->count();

        $o_data['vendor'] = convert_all_elements_to_string($vendor_info, true);
        $o_data['offers'] = convert_all_elements_to_string($sorted_offers->toArray(), true);

        $status = "1";
        $message = "Vendor details fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get complete vendor profile data for the logged-in vendor
     */
    public function get_vendor_profile(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Validate access token
        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = \App\Models\User::find($user_id);
        if (!$user) {
            $message = "User not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        if($user->role == 4){
            $vendor_user_id = $user->vendor_user_id;
        }else{
            $vendor_user_id = $user_id;
        }

        // Get vendor details
        $vendor = VendorDetail::with([
            'user',
            'businessType',
            'foodHygieneRating',
            'categories',
            'openingHours',
            'branches',
            'vendorDocuments',
            'country'
        ])->where('user_id', $vendor_user_id)->first();

        if (!$vendor) {
            $message = "Vendor profile not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Calculate Analytics
        $total_offers = Voucher::where('vendor_detail_id', $vendor->id)->count();

        if($user->role == 4){
            $redeemed_offers = VoucherRedemption::where(['vendor_user_id'=>$user->id])->count();
        }else{
            $redeemed_offers = VoucherRedemption::whereIn('voucher_id', function($query) use ($vendor_user_id) {
                $query->select('id')->from('vouchers')->where('user_id', $vendor_user_id);
            })->count();
        }

        // Build profile data
        $profile = [
            // Analytics
            'analytics' => [
                'total_offers' => (string) $total_offers,
                'redeemed_offers' => (string) $redeemed_offers,
            ],

            // User Information
            'user' => [
                'id' => (string) $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
                'dial_code' => $user->dial_code,
                'phone' => $user->phone,
                'user_image_url' => $user->user_image_url,
                'device_model' => $user->device_model,
                'location_name' => $user->location_name,
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
                'firebase_user_key' => $user->firebase_user_key,
                'role' => $user->role,
            ],

            // Business Information
            'business' => [
                'id' => (string) $vendor->id,
                'business_name' => $vendor->business_name,
                'business_description' => $vendor->business_description,
                'vat_number' => $vendor->vat_number,
                'contact_person_role' => $vendor->contact_person_role,
                'address' => $vendor->address,
                'website' => $vendor->website,
                'logo_url' => $vendor->logo_url,
                'banner_url' => $vendor->banner_url,
                'status' => (string) $vendor->status,
                'need_for_approval' => (string) $vendor->need_for_approval,
                
                // New Fields
                'country_id' => (string) $vendor->country_id,
                'country_name' => $vendor->country ? $vendor->country->name : '',
                'company_registration_number' => $vendor->company_registration_number,
                'tax_id' => $vendor->tax_id,
                'pricing_service_catalogue_url' => $vendor->pricing_service_catalogue_url,
                'certificate_of_incorporation_url' => $vendor->certificate_of_incorporation_url,
                'proof_of_business_address_url' => $vendor->proof_of_business_address_url,
                'government_photo_id_url' => $vendor->government_photo_id_url,
                'food_hygiene_certificate_url' => $vendor->food_hygiene_certificate_url,
                'public_liability_insurance_url' => $vendor->public_liability_insurance_url,
                'trade_license_url' => $vendor->trade_license_url,
                'halal_certification_url' => $vendor->halal_certification_url,
            ],

            // Business Type
            'business_type' => $vendor->businessType ? [
                'id' => (string) $vendor->businessType->id,
                'title' => $vendor->businessType->title,
            ] : null,

            // Food Hygiene Rating
            'food_hygiene_rating' => $vendor->foodHygieneRating ? [
                'id' => (string) $vendor->foodHygieneRating->id,
                'title' => $vendor->foodHygieneRating->title,
                'rating_value' => (string) $vendor->foodHygieneRating->rating_value,
                'description' => $vendor->foodHygieneRating->description,
            ] : null,

            // Categories
            'categories' => $vendor->categories->map(function ($cat) {
                return [
                    'id' => (string) $cat->id,
                    'title' => $cat->title,
                    'description' => $cat->description,
                    'image_url' => $cat->image_url,
                    'icon_url' => $cat->icon_url,
                ];
            }),

            // Opening Hours
            'opening_hours' => $vendor->openingHours->map(function ($hour) {
                return [
                    'day' => $hour->day,
                    'is_closed' => (string) $hour->is_closed,
                    'start_time' => $hour->start_time,
                    'end_time' => $hour->end_time,
                ];
            }),

            // Branches
            'branches' => $vendor->branches->map(function ($branch) {
                return [
                    'id' => (string) $branch->id,
                    'name' => $branch->name,
                    'address' => $branch->address,
                    'latitude' => (string) $branch->latitude,
                    'longitude' => (string) $branch->longitude,
                    'status' => (string) $branch->status,
                ];
            }),

            // Documents
            'documents' => $vendor->vendorDocuments->map(function ($doc) {
                return [
                    'id' => (string) $doc->id,
                    'title' => $doc->title,
                    'file_url' => $doc->file_url,
                ];
            }),
        ];

        $status = "1";
        $message = "Vendor profile fetched successfully.";
        $o_data['profile'] = convert_all_elements_to_string($profile, true);

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Update vendor profile data.
     */
    public function update_vendor_profile(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'contact_person_name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|min:6',
            'confirm_password' => 'nullable|string|same:password',
            'business_name' => 'required|string|max:255',
            'category_ids' => 'required|array',
            'business_description' => 'required|string',
            'business_type_id' => 'required|exists:business_types,id',
            'vat_number' => 'nullable|string|max:255',
            'website' => 'nullable|url',
            'address' => 'required|string',
            'contact_person_role' => 'required|string|max:255',
            'dial_code' => 'required|string',
            'phone_number' => 'required|string',
            'food_hygiene_rating_id' => 'required|exists:food_hygiene_ratings,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = $validator->errors()->first();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        $vendor = VendorDetail::where('user_id', $user_id)->first();

        if (!$user || !$vendor) {
            return response()->json(['status' => $status, 'message' => 'Vendor not found.', 'oData' => (object) $o_data], 200);
        }

        // Check unique username/email excluding current user
        $encEmail = EncryptionHelper::encrypt($request->email);
        $existingUser = User::where(function($q) use ($request, $encEmail) {
            $q->where('username', $request->username)
              ->orWhere('email', $encEmail);
        })->where('id', '!=', $user_id)->first();

        if ($existingUser) {
            if ($existingUser->username == $request->username) {
                $message = "The username has already been taken.";
                $errors['username'] = [$message];
            } else {
                $message = "The email has already been taken.";
                $errors['email'] = [$message];
            }
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        DB::beginTransaction();
        try {
            // Update User
            $user->name = $request->contact_person_name;
            $user->username = $request->username;
            $user->email = $encEmail;
            if ($request->password) {
                $user->password = Hash::make($request->password);
            }
            $user->dial_code = str_replace("+", "", $request->dial_code);
            $user->phone = EncryptionHelper::encrypt(ltrim($request->phone_number, "0"));
            $user->save();

            // Update Vendor Detail
            $vendor->business_name = $request->business_name;
            $vendor->business_description = $request->business_description;
            $vendor->business_type_id = $request->business_type_id;
            $vendor->vat_number = $request->vat_number;
            $vendor->contact_person_role = $request->contact_person_role;
            $vendor->address = $request->address;
            $vendor->website = $request->website;
            $vendor->food_hygiene_rating_id = $request->food_hygiene_rating_id;

            // Handle logo
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.vendor_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $vendor->logo = $file_name;
                $user->user_image = $file_name;
                $user->save();
            }

            // Handle banner
            if ($request->hasFile('banner')) {
                $file = $request->file('banner');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.vendor_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $vendor->banner = $file_name;
            }

            $vendor->save();

            // Sync categories
            $vendor->categories()->sync($request->category_ids);

            // Update opening hours (Delete and recreate)
            if ($request->has('opening_hours') && is_array($request->opening_hours)) {
                VendorOpeningHour::where('vendor_detail_id', $vendor->id)->delete();
                $dayMap = [
                    'monday' => 'Mon', 'tuesday' => 'Tue', 'wednesday' => 'Wed',
                    'thursday' => 'Thu', 'friday' => 'Fri', 'saturday' => 'Sat', 'sunday' => 'Sun',
                ];
                foreach ($request->opening_hours as $day => $hours) {
                    $dayName = $dayMap[strtolower($day)] ?? ucfirst(substr($day, 0, 3));
                    $isOpen = isset($hours['is_open']) && ($hours['is_open'] == '1' || $hours['is_open'] === 1);
                    if ($isOpen) {
                        $startTime = !empty($hours['start_time']) ? $hours['start_time'] : '09:00';
                        $endTime = !empty($hours['end_time']) ? $hours['end_time'] : '17:00';
                        VendorOpeningHour::create([
                            'vendor_detail_id' => $vendor->id,
                            'user_id' => $user->id,
                            'day' => $dayName,
                            'start_time' => $startTime,
                            'end_time' => $endTime,
                            'is_closed' => 0,
                        ]);
                    } else {
                        VendorOpeningHour::create([
                            'vendor_detail_id' => $vendor->id,
                            'user_id' => $user->id,
                            'day' => $dayName,
                            'start_time' => null,
                            'end_time' => null,
                            'is_closed' => 1,
                        ]);
                    }
                }
            }

            // Handle new documents
            if ($request->has('documents') && is_array($request->documents)) {
                foreach ($request->documents as $index => $doc) {
                    if (isset($doc['file']) && $request->hasFile("documents.{$index}.file")) {
                        $file = $request->file("documents.{$index}.file");
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.vendor_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                        VendorDocument::create([
                            'vendor_detail_id' => $vendor->id,
                            'title' => $doc['title'] ?? 'Document',
                            'file_path' => $file_name,
                        ]);
                    }
                }
            }

            DB::commit();
            $status = "1";
            $message = "Profile updated successfully.";
        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Error: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Delete a single vendor document.
     */
    public function delete_vendor_document(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'document_id' => 'required|exists:vendor_documents,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $vendor = VendorDetail::where('user_id', $user_id)->first();
        if (!$vendor) {
            return response()->json(['status' => $status, 'message' => 'Vendor not found.', 'oData' => (object) $o_data], 200);
        }

        $document = VendorDocument::where('id', $request->document_id)
            ->where('vendor_detail_id', $vendor->id)
            ->first();

        if (!$document) {
            $message = "Document not found or access denied.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data], 200);
        }

        $document->delete();

        $status = "1";
        $message = "Document deleted successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get all offers added by the logged-in vendor.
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
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = $validator->errors()->first();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Validate access token
        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $vendor = VendorDetail::where('user_id', $user_id)->first();
        if (!$vendor) {
            $message = "Vendor profile not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $limit = $request->limit ?? 10;
        $vouchers = Voucher::with(['categories'])
            ->where('vendor_detail_id', $vendor->id)
            ->orderBy('created_at', 'desc')
            ->paginate($limit);

        $offers_list = collect($vouchers->items())->map(function ($voucher) {
            // Format offer text based on type
            $offer_text = "";
            if ($voucher->offer_type == 'percentage') {
                $offer_text = round($voucher->discount_value) . "% OFF";
            } elseif ($voucher->offer_type == 'fixed') {
                $currency = config('global.default_currency_code', '£');
                $offer_text = $currency . $voucher->discount_value . " OFF";
            }

            return [
                'id' => (string) $voucher->id,
                'title' => $voucher->title,
                'category' => $voucher->categories->first()->title ?? 'General',
                'offer_text' => $offer_text,
                'image_url' => $voucher->image_url,
                'expiry_date' => $voucher->expiry_date ? $voucher->expiry_date->format('d M Y h:iA') : 'No Expiry',
                'is_expired' => (string) ($voucher->is_expired ? 1 : 0),
                'redeemed_count' => (string) $voucher->used_count,
                'total_count' => $voucher->total_count ? (string) $voucher->total_count : 'Unlimited',
                'status' => (string) $voucher->status,
            ];
        });

        $status = "1";
        $message = "Offers fetched successfully.";
        $o_data['offers'] = convert_all_elements_to_string($offers_list->toArray(), true);
        $o_data['pagination'] = [
            'total_items' => (string) $vouchers->total(),
            'total_pages' => (string) $vouchers->lastPage(),
            'current_page' => (string) $vouchers->currentPage(),
            'limit' => (string) $vouchers->perPage(),
        ];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }
}
