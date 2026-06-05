<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Voucher;
use App\Models\User;
use App\Models\VoucherRedemption;
use App\Models\VoucherRedemptionCode;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class VoucherRedemptionController extends Controller
{
    /**
     * Generate an encrypted QR code string for voucher redemption.
     */
    public function generate_redemption_qr(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'voucher_id' => 'required|exists:vouchers,id',
            'amount' => 'nullable|numeric|min:0',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        $user = User::find($user_id);

        // 1. Check User Plan status
        if (!$user->membership_plan_id || ($user->membership_expiry_date && $user->membership_expiry_date < date('Y-m-d'))) {
            $message = "You need an active membership plan to redeem vouchers.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $voucher = Voucher::with('categories')->available($user_id)->find($request->voucher_id);
        
          // 2. Check Voucher Status
        if (!$voucher) {
            $message = "This voucher is currently unavailable or You have reached maximum limit.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }
        // 2. Check Voucher Status
        if ( !$voucher->status || $voucher->is_expired || !$voucher->is_available) {
            $message = "This voucher is currently unavailable or expired.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // 3. Check if User's Plan covers this voucher's categories
        $voucher_category_ids = $voucher->categories->pluck('id')->toArray();
        $user_plan_categories = $user->membershipPlan->categories->pluck('id')->toArray();
        
        $has_access = false;
        foreach ($voucher_category_ids as $cat_id) {
            if (in_array($cat_id, $user_plan_categories)) {
                $has_access = true;
                break;
            }
        }

        if (!$has_access) {
            $status = "3";
            $message = "Your current membership plan does not cover this voucher's category.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // 4. Generate Short Alphanumeric Code
        $ttl = 10; // 10 minutes
        $expires_at = Carbon::now()->addMinutes($ttl);
        $amount = $request->amount ?? 0;

        // Check if an unexpired, unused code already exists for this user and voucher
        $existingCode = VoucherRedemptionCode::where('voucher_id', $voucher->id)
            ->where('user_id', $user->id)
            ->where('is_used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if ($existingCode) {
            $qr_string = $existingCode->code;
            $order_number = $existingCode->order_number;
            $expiry_time = $existingCode->expires_at->timestamp;
            // Update bill amount if it changed
            $existingCode->update(['bill_amount' => $amount]);
        } else {
            // Generate unique code
            do {
                $qr_string = Str::upper(Str::random(8));
            } while (VoucherRedemptionCode::where('code', $qr_string)->exists());

            // Generate unique order number
            do {
                $order_number = '#IND-' . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
            } while (VoucherRedemptionCode::where('order_number', $order_number)->exists());

            VoucherRedemptionCode::create([
                'voucher_id' => $voucher->id,
                'user_id' => $user->id,
                'code' => $qr_string,
                'order_number' => $order_number,
                'bill_amount' => $amount,
                'expires_at' => $expires_at,
            ]);
            $expiry_time = $expires_at->timestamp;
        }

        $status = "1";
        $message = "Redemption code generated successfully.";
        $o_data['qr_string'] = $qr_string;
        $o_data['order_number'] = $order_number;
        $o_data['expiry_timestamp'] = (string)$expiry_time;

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Scan QR code or Order Number to get voucher details before redemption.
     */
    public function scan_voucher_code(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'qr_string' => 'required', // This can be the QR string or the readable order number
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $vendor_user_id = validateAccesToken($request->access_token);
        
        // Lookup Redemption Code by code OR order_number
        $redemptionCode = VoucherRedemptionCode::where('code', $request->qr_string)
            ->orWhere('order_number', $request->qr_string)
            ->first();

        if (!$redemptionCode) {
            $message = "The code you entered is invalid. Please check and try again.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        if ($redemptionCode->is_used) {
            $message = "QR code has already been redeemed.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        if ($redemptionCode->expires_at->isPast()) {
            $message = "This code has expired.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $voucher = Voucher::with('vendorDetail')->find($redemptionCode->voucher_id);
        $customer = User::find($redemptionCode->user_id);

        if (!$voucher || !$customer) {
            $message = "Voucher or Customer not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Restrict scanning to the voucher's vendor or their staff
        $auth_user = User::find($vendor_user_id);
        $scanning_vendor_id = ($auth_user->role == 4) ? $auth_user->vendor_user_id : $vendor_user_id;

        if ($voucher->user_id != $scanning_vendor_id) {
            $message = "This voucher does not belong to your business.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $status = "1";
        $message = "Code scanned successfully.";
        
        $o_data = [
            'order_number' => $redemptionCode->order_number ?? '',
            'qr_string' => $redemptionCode->code,
            'date_time' => $redemptionCode->created_at?$redemptionCode->created_at->toISOString():'',
            'bill_amount' => (string)$redemptionCode->bill_amount,
            'voucher_details' => [
                'id' => (string)$voucher->id,
                'title' => $voucher->title,
                'offer_type' => $voucher->offer_type,
                'discount_value' => (string)$voucher->discount_value,
                'image_url' => $voucher->image_url,
                'vendor_name' => $voucher->vendorDetail->business_name ?? '',
            ],
            'customer_details' => [
                'id' => (string)$customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'image_url' => $customer->user_image_url,
            ]
        ];

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => convert_all_elements_to_string($o_data, true),
            'errors' => (object) $errors
        ]);
    }

    /**
     * Process voucher redemption (Vendor Side).
     */
    public function redeem_voucher(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'qr_string' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $vendor_user_id = validateAccesToken($request->access_token);
        
        // Lookup Redemption Code by code OR order_number
        $redemptionCode = VoucherRedemptionCode::where('code', $request->qr_string)
            ->orWhere('order_number', $request->qr_string)
            ->first();

        if (!$redemptionCode) {
            $message = "The code you entered is invalid. Please check and try again.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        if ($redemptionCode->is_used) {
            $message = "QR code has already been redeemed.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        if ($redemptionCode->expires_at->isPast()) {
            $message = "This code has expired. Please ask the user to generate a new one.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $voucher_id = $redemptionCode->voucher_id;
        $customer_user_id = $redemptionCode->user_id;
        $bill_amount = $redemptionCode->bill_amount;
        $order_number = $redemptionCode->order_number;

        $voucher = Voucher::find($voucher_id);
        $customer = User::find($customer_user_id);

        if (!$voucher || !$customer) {
            $message = "Voucher or User not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // 2. Final validation of availability
        if (!$voucher->status || $voucher->is_expired || !$voucher->is_available) {
            $message = "This voucher is no longer valid or has reached its usage limit.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        DB::beginTransaction();
        try {
            // 3. Process Redemption
            $voucher->increment('used_count');

            // Calculate Saved Amount
            $amount_saved = 0;
            if ($voucher->offer_type == 'percentage') {
                $amount_saved = (float)$bill_amount * ((float)$voucher->discount_value / 100);
            } elseif ($voucher->offer_type == 'fixed') {
                $amount_saved = (float)$voucher->discount_value;
            } elseif (in_array($voucher->offer_type, ['buy_one_get_one', 'buy_two_get_one'])) {
                $amount_saved = (float)$voucher->per_piece_price;
            }

            // Cap the savings at the bill amount for percentage and fixed offers
            if (in_array($voucher->offer_type, ['percentage', 'fixed']) && $amount_saved > $bill_amount && $bill_amount > 0) {
                $amount_saved = $bill_amount;
            }

            $redemption = VoucherRedemption::create([
                'voucher_id' => $voucher_id,
                'user_id' => $customer_user_id,
                'vendor_user_id' => $vendor_user_id,
                'voucher_title' => $voucher->title,
                'offer_type' => $voucher->offer_type,
                'discount_value' => $voucher->discount_value,
                'per_piece_price' => $voucher->per_piece_price,
                'qr_code_string' => $redemptionCode->code,
                'order_number' => $order_number,
                'bill_amount' => $bill_amount,
                'amount_saved' => $amount_saved,
                'redeemed_at' => Carbon::now(),
            ]);

            // Mark code as used
            $redemptionCode->update(['is_used' => true]);

            DB::commit();

            // Send notification asynchronously
            exec("php " . base_path() . "/artisan app:send-voucher-redeem-notification " . $redemption->id . " > /dev/null 2>&1 & ");
            exec("php " . base_path() . "/artisan app:send-voucher-redeem-vendor-notification " . $redemption->id . " > /dev/null 2>&1 & ");
            exec("php " . base_path() . "/artisan app:send-voucher-redeem-email-to-user " . $redemption->id . " > /dev/null 2>&1 & ");

            $status = "1";
            $message = "Voucher redeemed successfully.";
            $o_data['voucher_title'] = $voucher->title;
            $o_data['customer_name'] = $customer->name;
            $o_data['amount_saved'] = (string)number_format($amount_saved, 2);

            return response()->json([
                'status' => $status,
                'message' => $message,
                'oData' => (object) $o_data,
                'errors' => (object) $errors
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Failed to process redemption: " . $e->getMessage();
            return response()->json(['status' => 'error', 'message' => $message], 500);
        }
    }
    /**
     * Get list of redeemed vouchers for the authenticated user.
     */
    public function get_redeemed_list(Request $request)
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

        $user_id = validateAccesToken($request->access_token);
        $user = User::find($user_id);

        if (!$user) {
            $message = "User not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $query = VoucherRedemption::with(['voucher.categories', 'vendorUser.vendorDetail'])
            ->where('user_id', $user_id)
            ->orderBy('redeemed_at', 'desc');

        // Get totals for analytics (as shown in image)
        $total_redemptions = $query->count();
        $total_savings = $query->sum('amount_saved');
        $currency = config('global.default_currency_code', '£');

        $redemptions = $query->paginate($request->limit ?? 10);

        $list = [];
        foreach ($redemptions as $redemption) {
            $voucher = $redemption->voucher;
            
            // Format Offer Text (e.g. 33% OFF, 2 for 1)
            $offer_text = "";
            if ($redemption->offer_type == 'percentage') {
                $offer_text = number_format($redemption->discount_value, 0) . "% OFF";
            } elseif ($redemption->offer_type == 'fixed') {
                $offer_text = $currency . number_format($redemption->discount_value, 2) . " OFF";
            } elseif ($redemption->offer_type == 'buy_one_get_one') {
                $offer_text = "1 for 1";
            } elseif ($redemption->offer_type == 'buy_two_get_one') {
                $offer_text = "2 for 1";
            }

            // Category display (pick first if exists)
            $category_name = "";
            if ($voucher && $voucher->categories->count() > 0) {
                $category_name = $voucher->categories->first()->title;
            }

            // Vendor & Branch display
            $vendor_name = $redemption->vendorUser->vendorDetail->business_name ?? $redemption->vendorUser->name ?? "Vendor";

            $list[] = [
                'id' => (string)$redemption->id,
                'voucher_id' => (string)$redemption->voucher_id,
                'voucher_title' => $redemption->voucher_title,
                'vendor_name' => $vendor_name,
                'vendor_user_name' => $redemption->vendorUser->name ?? "",
                'category_name' => $category_name,
                'offer_text' => $offer_text,
                'amount_saved_text' => $currency . " " . number_format($redemption->amount_saved, 2) . " saved",
                'amount_saved' => (string)$redemption->amount_saved,
                'redeemed_date' => $redemption->redeemed_at->format('d M Y'),
                'redemption_date_text' => "Completed " . $redemption->redeemed_at->format('d M Y'),
                'redemption_code' => "#" . $redemption->qr_code_string,
                'image_url' => $voucher ? $voucher->image_url : ""
            ];
        }

        $o_data['list'] = $list;
        $o_data['total_redemptions'] = (string)$total_redemptions;
        $o_data['total_savings'] = $currency . " " . number_format($total_savings, 2);
        $o_data['total_savings_value'] = (string)$total_savings;
        
        $o_data['pagination'] = [
            'total_items' => (string)$redemptions->total(),
            'total_pages' => (string)$redemptions->lastPage(),
            'current_page' => (string)$redemptions->currentPage(),
            'limit' => (string)$redemptions->perPage(),
        ];

        $status = "1";
        $message = "Redeemed list fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => convert_all_elements_to_string($o_data, true),
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get list of redeemed vouchers for the authenticated vendor.
     */
    public function get_vendor_redeemed_list(Request $request)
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

        // Query redemptions for vouchers owned by this vendor
        // If role is 4 (staff), use vendor_user_id (the parent vendor ID), otherwise use own ID.
        $owner_id = ($vendor->role == 4) ? $vendor->vendor_user_id : $vendor_user_id;

        $query = VoucherRedemption::with(['user', 'voucher.categories'])
            ->whereHas('voucher', function ($q) use ($owner_id) {
                $q->where('user_id', $owner_id);
            });
            
        if ($vendor->role == 4) {
             $query->where('vendor_user_id', $vendor_user_id);
        }

        $query->orderBy('redeemed_at', 'desc');

        // Analytics (as seen in design)
        $total_redeemed = $query->count();
        $total_active_offers = Voucher::active()->where('user_id', $owner_id)->count();

        $redemptions = $query->paginate($request->limit ?? 10);

        $list = collect($redemptions->items())->map(function ($r) {
            return [
                'id' => (string)$r->id,
                'order_number' => $r->order_number ?? '#' . $r->qr_code_string,
                'voucher_title' => $r->voucher_title,
                'customer_name' => $r->user->name ?? 'N/A',
                'customer_image' => $r->user->user_image_url ?? '',
                'redeemed_at' => $r->redeemed_at?$r->redeemed_at->toISOString():'',
                'amount_saved' => (string)$r->amount_saved,
                'bill_amount' => (string)$r->bill_amount,
            ];
        });

        $o_data['list'] = $list;
        if(empty($list)){
            $o_data['list'] = [];
        }
        $o_data['analytics'] = [
            'offers_redeemed' => (string)$total_redeemed,
            'total_offers' => (string)$total_active_offers,
        ];
        
        $o_data['pagination'] = [
            'total_items' => (string)$redemptions->total(),
            'total_pages' => (string)$redemptions->lastPage(),
            'current_page' => (string)$redemptions->currentPage(),
            'limit' => (string)$redemptions->perPage(),
        ];

        $status = "1";
        $message = "Vendor redeemed list fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => convert_all_elements_to_string($o_data),
            'errors' => (object) $errors
        ]);
    }

    /**
     * Get details of a specific redemption.
     */
   public function get_redemption_details(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'redemption_id' => 'required|exists:voucher_redemptions,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        
        $redemption = VoucherRedemption::with(['user', 'voucher.vendorDetail', 'vendorUser'])->find($request->redemption_id);

        // Security check: Check if the user is either the customer or the vendor/staff
        $is_customer = ($redemption->user_id == $user_id);
        $is_vendor_owner = ($redemption->voucher->user_id == $user_id);
        $is_vendor_staff = ($redemption->vendor_user_id == $user_id);

        // if (!$is_customer && !$is_vendor_owner && !$is_vendor_staff) {
        //     $message = "Unauthorized access to redemption details.";
        //     return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        // }

        $currency = config('global.default_currency_code', '£');

        $o_data = [
            'id' => (string)$redemption->id,
            'order_number' => $redemption->order_number ?? '#' . $redemption->qr_code_string,
            'qr_code_string' => $redemption->qr_code_string,
            'date_time' => $redemption->redeemed_at?$redemption->redeemed_at->toISOString():'',
            'bill_amount' => (string)$redemption->bill_amount,
            'amount_saved' => (string)$redemption->amount_saved,
            'amount_paid' => (string)($redemption->bill_amount - $redemption->amount_saved),
            'currency' => $currency,
            'voucher_details' => [
                'id' => (string)$redemption->voucher_id,
                'title' => $redemption->voucher_title,
                'offer_type' => $redemption->offer_type,
                'discount_value' => (string)$redemption->discount_value,
                'image_url' => $redemption->voucher->image_url ?? '',
                'vendor_name' => $redemption->voucher->vendorDetail->business_name ?? '',
            ],
            'customer_details' => [
                'id' => (string)$redemption->user_id,
                'name' => $redemption->user->name ?? 'N/A',
                'email' => $redemption->user->email ?? '',
                'image_url' => $redemption->user->user_image_url ?? '',
            ],
            'processed_by' => [
                'name' => $redemption->vendorUser->name ?? 'N/A',
            ]
        ];

        $status = "1";
        $message = "Redemption details fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => convert_all_elements_to_string($o_data, true),
            'errors' => (object) $errors
        ]);
    }
    
     public function get_redemption_details_new(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'redemption_id' => 'required|exists:voucher_redemptions,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        
        $redemption = VoucherRedemption::with(['user', 'voucher.vendorDetail','voucher.categories', 'vendorUser'])->where('voucher_id', $request->redemption_id)->first();

         if (!$redemption) {

        $voucher = Voucher::with(['vendorDetail', 'categories'])
            ->find($request->redemption_id);

        if (!$voucher) {
            return response()->json([
                'status' => $status,
                'message' => "Voucher not found.",
                'oData' => (object) [],
                'errors' => (object) []
            ], 200);
        }

        // fake redemption object (VERY IMPORTANT)
        $redemption = new VoucherRedemption();
        $redemption->id = 0;
        $redemption->voucher_id = $voucher->id;
        $redemption->voucher = $voucher;
        $redemption->user = null;
        $redemption->vendorUser = null;
        $redemption->qr_code_string = "";
        $redemption->order_number = null;
        $redemption->redeemed_at = null;
        $redemption->bill_amount = 0;
        $redemption->amount_saved = 0;
        $redemption->voucher_title=$redemption->voucher->title;
    }

$created_at=$redemption->voucher->created_at;
$redemption_with_date = VoucherRedemption::where('voucher_id', $request->redemption_id)
    ->select(
        DB::raw('DATE(created_at) as date'),
        DB::raw('COUNT(*) as total')
    )
    ->groupBy(DB::raw('DATE(created_at)'))
    ->orderBy('date', 'asc')
    ->get();

       
        // Security check: Check if the user is either the customer or the vendor/staff
        $is_customer = ($redemption->user_id == $user_id);
        $is_vendor_owner = ($redemption->voucher->user_id == $user_id);
        $is_vendor_staff = ($redemption->vendor_user_id == $user_id);

        // if (!$is_customer && !$is_vendor_owner && !$is_vendor_staff) {
        //     $message = "Unauthorized access to redemption details.";
        //     return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        // }

        $currency = config('global.default_currency_code', '£');
       // return $redemption->voucher->categories->first()->title;
       
        $offer_text = "";
            if ($redemption->voucher->offer_type == 'percentage') {
                $offer_text = number_format($redemption->voucher->discount_value, 0) . "% OFF";
            } elseif ($redemption->voucher->offer_type == 'fixed') {
                $offer_text = $currency . number_format($redemption->voucher->discount_value, 2) . " OFF";
            } elseif ($redemption->voucher->offer_type == 'buy_one_get_one') {
                $offer_text = "1 for 1";
            } elseif ($redemption->voucher->offer_type == 'buy_two_get_one') {
                $offer_text = "2 for 1";
            }
         //   return $redemption->voucher;
         
          $voucher = Voucher::with(['categories'])
            ->withCount('redemptions')->find($request->redemption_id);
         
           $total_count=$voucher->total_count;
            if($voucher->voucher_limit_type=='per_user'){
                 $total_count=$voucher->per_user_limit;
            }
        $o_data = [
            'id' => (string)$redemption->id,
            'order_number' => $redemption->order_number ?? '#' . $redemption->qr_code_string,
            'qr_code_string' => $redemption->qr_code_string,
            'date_time' => $redemption->redeemed_at?$redemption->redeemed_at->toISOString():'',
            'bill_amount' => (string)$redemption->bill_amount,
            'amount_saved' => (string)$redemption->amount_saved,
            'amount_paid' => (string)($redemption->bill_amount - $redemption->amount_saved),
            'currency' => $currency,
            
            'redemption_with_date' => $redemption_with_date->first()?$redemption_with_date:[],
            'voucher_details' => [
                'id' => (string)$redemption->voucher_id,
                'title' => $redemption->voucher_title,
                'created_at' => $redemption->voucher->created_at->format('d M Y h:i A'),
                'offer_type' => $redemption->offer_type,
                'discount_value' => (string)$redemption->discount_value,
                'image_url' => $redemption->voucher->image_url ?? '',
                'vendor_name' => $redemption->voucher->vendorDetail->business_name ?? '',
                'category_name' => $redemption->voucher->categories->first()->title ?? 'General',
                'offer_text'=>$offer_text,
                'redeemed_count' => (string)$voucher->redemptions_count,
                'voucher_limit_type' => $voucher->voucher_limit_type,
                'total_count' => $total_count ? (string)$total_count : 'Unlimited',
            ],
            'customer_details' => [
                'id' => (string)$redemption->user_id,
                'name' => $redemption->user->name ?? 'N/A',
                'email' => $redemption->user->email ?? '',
                'image_url' => $redemption->user->user_image_url ?? '',
            ],
            'processed_by' => [
                'name' => $redemption->vendorUser->name ?? 'N/A',
            ]
        ];

        $status = "1";
        $message = "Redemption details fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => convert_all_elements_to_string($o_data, true),
            'errors' => (object) $errors
        ]);
    }

    public function get_customer_redemption_details(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'redemption_id' => 'required|exists:voucher_redemptions,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        
        $redemption = VoucherRedemption::with(['user', 'voucher.vendorDetail', 'vendorUser'])->find($request->redemption_id);

        // Security check: Check if the user is either the customer or the vendor/staff
        $is_customer = ($redemption->user_id == $user_id);
        $is_vendor_owner = ($redemption->voucher->user_id == $user_id);
        $is_vendor_staff = ($redemption->vendor_user_id == $user_id);

        // if (!$is_customer && !$is_vendor_owner && !$is_vendor_staff) {
        //     $message = "Unauthorized access to redemption details.";
        //     return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        // }

        $currency = config('global.default_currency_code', '£');

        $o_data = [
            'id' => (string)$redemption->id,
            'order_number' => $redemption->order_number ?? '#' . $redemption->qr_code_string,
            'qr_code_string' => $redemption->qr_code_string,
            'date_time' => $redemption->redeemed_at?$redemption->redeemed_at->toISOString():'',
            'bill_amount' => (string)$redemption->bill_amount,
            'amount_saved' => (string)$redemption->amount_saved,
            'amount_paid' => (string)($redemption->bill_amount - $redemption->amount_saved),
            'currency' => $currency,
            'voucher_details' => [
                'id' => (string)$redemption->voucher_id,
                'title' => $redemption->voucher_title,
                'offer_type' => $redemption->offer_type,
                'discount_value' => (string)$redemption->discount_value,
                'image_url' => $redemption->voucher->image_url ?? '',
                'vendor_name' => $redemption->voucher->vendorDetail->business_name ?? '',
            ],
            'customer_details' => [
                'id' => (string)$redemption->user_id,
                'name' => $redemption->user->name ?? 'N/A',
                'email' => $redemption->user->email ?? '',
                'image_url' => $redemption->user->user_image_url ?? '',
            ],
            'processed_by' => [
                'name' => $redemption->vendorUser->name ?? 'N/A',
            ]
        ];

        $status = "1";
        $message = "Redemption details fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => convert_all_elements_to_string($o_data, true),
            'errors' => (object) $errors
        ]);
    }
}
