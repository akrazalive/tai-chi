<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MembershipPlan;
use App\Models\User;
use Validator;

use App\Models\TempMembershipPurchase;
use App\Models\MembershipPurchase;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class MembershipController extends Controller
{
    public function get_plans(Request $request)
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

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            $message = 'Invalid access token';
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if (!$user) {
            $message = 'User not found';
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $current_plan_id = $user->membership_plan_id;
        
        $min_price = -1;
        if (!empty($current_plan_id) && !empty($user->membership_expiry_date) && $user->membership_expiry_date >= date('Y-m-d')) {
             $current_plan = MembershipPlan::find($current_plan_id);
             if ($current_plan) {
                 $min_price = $current_plan->price;
             }
        }

        $query = MembershipPlan::where('status', 1)->with('categories')->withCount('categories')->orderBy('price', 'asc');
        
        if ($min_price >= 0) {
            $query->where('price', '>=', $min_price);
        }
        
        $plans = $query->get();

        $plan_list = [];
        foreach ($plans as $plan) {
            $data = $plan->toArray();
            $data['is_current_plan'] = ($plan->id == $current_plan_id) ? "1" : "0";
            $plan_list[] = $data;
        }

        $status = "1";
        $message = "Membership plans fetched successfully.";
        $o_data['plans'] = convert_all_elements_to_string($plan_list, true);

        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors]);
    }

    public function membership_payment_init(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'membership_plan_id' => 'required',
            'access_token' => 'required'
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation failed.";
            $errors = $validator->errors()->all();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            $message = 'Invalid access token';
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $loged_user = User::find($user_id);
        $plan = MembershipPlan::find($request->membership_plan_id);

        if (empty($plan)) {
            $status = "0";
            $message = "Membership plan not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $amount = $plan->price;

        // Apply upgrade discount logic if user is upgrading to a higher plan
        if (!empty($loged_user->membership_plan_id) && !empty($loged_user->membership_expiry_date) && $loged_user->membership_expiry_date >= date('Y-m-d')) {
            $current_plan = MembershipPlan::find($loged_user->membership_plan_id);
            if ($current_plan && $plan->price > $current_plan->price) {
                $settings = \App\Models\Settings::first();
                if ($settings && !empty($settings->plan_upgrade_discount_percentage) && $settings->plan_upgrade_discount_percentage > 0) {
                    $discount_amount = ($amount * $settings->plan_upgrade_discount_percentage) / 100;
                    $amount = round(max(0, $amount - $discount_amount), 2);
                }
            }
        }

        $temp_purchase = new TempMembershipPurchase();
        $temp_purchase->membership_plan_id = $plan->id;
        $temp_purchase->price = $plan->price;
        $temp_purchase->total = $amount; // Payable amount after discount
        $temp_purchase->user_id = $user_id;
        $temp_purchase->company_id = $loged_user->company_id??0;
        $temp_purchase->created_by = $user_id;
        $temp_purchase->updated_by = $user_id;
        $temp_purchase->note = $request->note;
        $temp_purchase->status = 0;
        $temp_purchase->save();

        $payment_ref = '';
        if ($amount > 0) {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = PaymentIntent::create([
                'amount' => (int) ($amount * 100), // amount in cents
                'currency' => 'gbp',
                'metadata' => [
                    'temp_purchase_id' => $temp_purchase->id,
                    'user_id' => $user_id
                ]
            ]);
            $payment_ref = $paymentIntent->client_secret;
        }

        $o_data = [
            'payment_ref' => $payment_ref,
            'temp_purchase_id' => (string) $temp_purchase->id
        ];
        $status = "1";
        $message = "Payment initiated successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    public function complete_membership_payment(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $validator = Validator::make($request->all(), [
            'temp_purchase_id' => 'required',
            'access_token' => 'required',
            'payment_type' => 'required' // 1=Card, 4=Apple Pay, 5=GPay
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation failed.";
            $errors = $validator->errors()->all();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            $message = 'Invalid access token';
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $temp_purchase = TempMembershipPurchase::find($request->temp_purchase_id);
        if (empty($temp_purchase)) {
            $status = "0";
            $message = "Temporary purchase not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $purchase = new MembershipPurchase();
        $purchase->is_paid = $request->is_paid ?? 1;
        $purchase->purchase_code = config('global.booking_prefix') . time();
        $purchase->membership_plan_id = $temp_purchase->membership_plan_id;
        $purchase->price = $temp_purchase->price;
        $purchase->total = $temp_purchase->total;
        $purchase->user_id = $user_id;
        $purchase->company_id = $temp_purchase->company_id;
        $purchase->created_by = $user_id;
        $purchase->updated_by = $user_id;
        $purchase->note = $temp_purchase->note;
        $purchase->payment_type = $request->payment_type;
        $purchase->payment_response = $request->payment_response;
        $purchase->status = 1; // Completed
        $purchase->save();

        // Update user's membership plan
        $user = User::with('membershipPlan')->find($user_id);
        if ($user && $purchase->is_paid == 1) {
            $user->membership_plan_id = $purchase->membership_plan_id;
            
            // Calculate membership dates
            $plan = MembershipPlan::find($purchase->membership_plan_id);
            if ($plan) {
                // If user has an active, unexpired plan, keep old dates as requested
                if (!empty($user->membership_expiry_date) && $user->membership_expiry_date >= date('Y-m-d')) {
                    $user->membership_paid_amount = $purchase->total;
                } else {
                    $start_date = date('Y-m-d');
                    $expiry_date = date('Y-m-d', strtotime("+" . $plan->no_of_days . " days"));
                    
                    $user->membership_started_at = $start_date;
                    $user->membership_expiry_date = $expiry_date;
                    $user->membership_paid_amount = $purchase->total;
                }
            }
            
            $user->save();

            // Firebase sync
            exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
        }

        // Send notifications (placeholders for now, following the pattern)
        // exec("php " . base_path() . "/artisan app:send-membership-notification " . $purchase->id . " > /dev/null 2>&1 & ");

        $o_data = convert_all_elements_to_string($purchase->toArray(), true);
        $status = "1";
        $message = "Payment completed successfully.";
        
        $temp_purchase->delete();

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }
}
