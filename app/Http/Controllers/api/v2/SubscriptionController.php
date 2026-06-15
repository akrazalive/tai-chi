<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MembershipPlan;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Validator;
use Stripe\Stripe;

class SubscriptionController extends Controller
{
    /**
     * Get Membership Plans formatted for UI
     */
    public function getPlans(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $message = $validator->errors()->first();
            $errors = $validator->errors();
            return response()->json([
                'status' => $status,
                'message' => $message,
                'oData' => (object) $o_data,
                'errors' => (object) $errors,
            ]);
        }

        try {
            $plans = MembershipPlan::where('status', 1)->get();
            
            // Check if user is new based on access_token
            $isNewUser = true;
            $user_id = processAccesToken($request->access_token);
            $user = null;
            if ($user_id > 0) {
                $user = \App\Models\User::find($user_id);
            }
            
            if ($user) {
                $hasSubscription = \App\Models\UserSubscription::where('user_id', $user->id)->exists();
                if ($hasSubscription) {
                    $isNewUser = false;
                }
            }
            
            $standard_plans = [];
            $newcomer_gift = null;

            foreach ($plans as $plan) {
                $formatted = [
                    'id' => $plan->id,
                    'title' => $plan->title,
                    'subtitle' => $plan->subtitle,
                    'price' => $plan->price,
                    'monthly_price' => $plan->monthly_price,
                    'discount_badge_text' => $plan->discount_badge_text,
                    'trial_days' => $plan->trial_days,
                    'offer_end_date' => $plan->offer_end_date,
                    'gift_banner_text' => $plan->gift_banner_text,
                    'is_newcomer_gift' => $plan->is_newcomer_gift,
                    'duration_days' => $plan->no_of_days,
                ];

                if ($plan->is_newcomer_gift == 1) {
                    if ($isNewUser) {
                        $newcomer_gift = $formatted;
                    }
                } else {
                    $standard_plans[] = $formatted;
                }
            }

            $status = "1";
            $message = "Plans fetched successfully.";
            $o_data = [
                'newcomer_gift' => $newcomer_gift,
                'standard_plans' => $standard_plans,
                'is_new_user' => $isNewUser ? 1 : 0,
            ];
        } catch (\Exception $e) {
            $message = "Something went wrong. Please try again.";
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    /**
     * Start Trial with Stripe Payment Method
     */
    public function startTrial(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required|string',
            'plan_id' => 'required|exists:membership_plans,id',
            'payment_method_id' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $message = $validator->errors()->first();
            $errors = $validator->errors();
            return response()->json([
                'status' => $status,
                'message' => $message,
                'oData' => (object) $o_data,
                'errors' => (object) $errors,
            ]);
        }

        $user_id = processAccesToken($request->access_token);
        $user = null;
        if ($user_id > 0) {
            $user = \App\Models\User::find($user_id);
        }
        
        if (!$user) {
            $message = "Unauthorized";
            return response()->json([
                'status' => $status,
                'message' => $message,
                'oData' => (object) $o_data,
                'errors' => (object) $errors,
            ], 401);
        }

        $plan = MembershipPlan::find($request->plan_id);
        
        if (!$plan->stripe_price_id) {
            $message = "This plan is not yet configured with Stripe.";
            return response()->json([
                'status' => $status,
                'message' => $message,
                'oData' => (object) $o_data,
                'errors' => (object) $errors,
            ]);
        }

        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            // 1. Manage Customer
            $customerId = $user->stripe_customer_id;
            if (!$customerId) {
                $customer = \Stripe\Customer::create([
                    'email' => $user->email ?? 'user_'.$user->id.'@taichi.com',
                    'name' => $user->name,
                ]);
                $customerId = $customer->id;
                $user->stripe_customer_id = $customerId;
                $user->save();
            }

            // 2. Attach Payment Method
            $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method_id);
            $paymentMethod->attach(['customer' => $customerId]);

            // Set as default for invoices
            \Stripe\Customer::update($customerId, [
                'invoice_settings' => [
                    'default_payment_method' => $request->payment_method_id,
                ],
            ]);

            // 3. Create Subscription
            $subParams = [
                'customer' => $customerId,
                'items' => [
                    ['price' => $plan->stripe_price_id],
                ],
                'default_payment_method' => $request->payment_method_id,
                'expand' => ['latest_invoice.payment_intent'],
            ];

            // Add trial if applicable
            if ($plan->trial_days > 0) {
                $subParams['trial_period_days'] = $plan->trial_days;
            }

            $subscription = \Stripe\Subscription::create($subParams);

            // 4. Save local record
            $userSub = UserSubscription::create([
                'user_id' => $user->id,
                'membership_plan_id' => $plan->id,
                'stripe_subscription_id' => $subscription->id,
                'status' => $subscription->status,
                'trial_ends_at' => $subscription->trial_end ? date('Y-m-d H:i:s', $subscription->trial_end) : null,
                'current_period_end' => date('Y-m-d H:i:s', $subscription->current_period_end),
            ]);

            $status = "1";
            $message = "Subscription started successfully.";
            $o_data = [
                'subscription_id' => $userSub->id,
                'status' => $userSub->status,
                'trial_ends_at' => $userSub->trial_ends_at,
            ];

        } catch (\Stripe\Exception\CardException $e) {
            $message = 'Card Error: ' . $e->getError()->message;
        } catch (\Exception $e) {
            \Log::error("Start Trial Error: " . $e->getMessage());
            $message = 'Payment processing failed. Please try again.';
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    /**
     * Init Instant Payment
     */
    public function initPayment(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required|string',
            'plan_id' => 'required|exists:membership_plans,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => $status,
                'message' => $validator->errors()->first(),
                'oData' => (object) $o_data,
                'errors' => (object) $validator->errors(),
            ]);
        }

        $user_id = processAccesToken($request->access_token);
        if ($user_id <= 0) {
            return response()->json([
                'status' => $status,
                'message' => 'Unauthorized',
                'oData' => (object) $o_data,
                'errors' => (object) $errors,
            ], 401);
        }

        $plan = MembershipPlan::find($request->plan_id);

        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            // Create temp purchase record
            $temp = \App\Models\PlanPurchaseTemp::create([
                'user_id' => $user_id,
                'membership_plan_id' => $plan->id,
                'amount' => $plan->price,
                'status' => 0,
            ]);

            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => (int)($plan->price * 100),
                'currency' => strtolower(config('global.default_currency_code', 'AED')),
                'metadata' => [
                    'temp_purchase_id' => $temp->id,
                    'user_id' => $user_id,
                    'plan_id' => $plan->id,
                ],
            ]);

            $temp->payment_intent_id = $paymentIntent->id;
            $temp->client_secret = $paymentIntent->client_secret;
            $temp->save();

            $status = "1";
            $message = "Payment initiated successfully.";
            $o_data = [
                'payment_ref' => (string)$paymentIntent->client_secret,
                'temp_purchase_id' => (string)$temp->id,
            ];

        } catch (\Exception $e) {
            \Log::error("Init Payment Error: " . $e->getMessage());
            $message = 'Failed to initialize payment. Please try again.';
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    /**
     * Complete Instant Payment
     */
    public function completePayment(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required|string',
            'temp_purchase_id' => 'required|exists:plan_purchase_temps,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => $status,
                'message' => $validator->errors()->first(),
                'oData' => (object) $o_data,
                'errors' => (object) $validator->errors(),
            ]);
        }

        $user_id = processAccesToken($request->access_token);
        if ($user_id <= 0) {
            return response()->json([
                'status' => $status,
                'message' => 'Unauthorized',
                'oData' => (object) $o_data,
                'errors' => (object) $errors,
            ], 401);
        }

        $temp = \App\Models\PlanPurchaseTemp::find($request->temp_purchase_id);
        
        if ($temp->user_id != $user_id) {
            return response()->json([
                'status' => "0",
                'message' => 'Invalid request.',
                'oData' => (object) $o_data,
                'errors' => (object) $errors,
            ]);
        }

        if ($temp->status == 1) {
            return response()->json([
                'status' => "1",
                'message' => 'Payment already completed.',
                'oData' => (object) $o_data,
                'errors' => (object) $errors,
            ]);
        }

        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = \Stripe\PaymentIntent::retrieve($temp->payment_intent_id);

            if ($paymentIntent->status === 'succeeded') {
                $temp->status = 1;
                $temp->save();

                $plan = MembershipPlan::find($temp->membership_plan_id);
                $user = \App\Models\User::find($user_id);

                // Activate Plan for User
                $user->membership_plan_id = $plan->id;
                $user->membership_started_at = date('Y-m-d H:i:s');
                $user->membership_paid_amount = $plan->price;
                
                // Calculate expiry
                $expiry = date('Y-m-d H:i:s', strtotime("+" . $plan->no_of_days . " days"));
                $user->membership_expiry_date = $expiry;
                $user->save();

                $status = "1";
                $message = "Payment completed and plan activated successfully.";
            } else {
                $message = "Payment not successful. Current status: " . $paymentIntent->status;
            }

        } catch (\Exception $e) {
            \Log::error("Complete Payment Error: " . $e->getMessage());
            $message = 'Failed to verify payment. Please try again.';
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
}
