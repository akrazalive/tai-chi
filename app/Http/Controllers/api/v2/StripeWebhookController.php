<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\UserSubscription;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = env('STRIPE_WEBHOOK_SECRET');

        $event = null;

        try {
            $event = Webhook::constructEvent(
                $payload, $sigHeader, $endpointSecret
            );
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (SignatureVerificationException $e) {
            // Invalid signature
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Handle the event
        switch ($event->type) {
            case 'customer.subscription.created':
            case 'customer.subscription.updated':
                $this->handleSubscriptionUpdated($event->data->object);
                break;
            case 'customer.subscription.deleted':
                $this->handleSubscriptionDeleted($event->data->object);
                break;
            case 'invoice.payment_succeeded':
                // Subscriptions automatically update their status, so this can be used for logging or custom actions.
                break;
            case 'invoice.payment_failed':
                // Handled implicitly by subscription.updated moving to past_due, but can log here.
                break;
            default:
                // Log unhandled events for debugging
                Log::info('Received unhandled Stripe event: ' . $event->type);
        }

        return response()->json(['status' => 'success'], 200);
    }

    private function handleSubscriptionUpdated($subscription)
    {
        $userSub = UserSubscription::where('stripe_subscription_id', $subscription->id)->first();
        if ($userSub) {
            $userSub->status = $subscription->status;
            $userSub->current_period_end = date('Y-m-d H:i:s', $subscription->current_period_end);
            
            if (isset($subscription->trial_end)) {
                $userSub->trial_ends_at = date('Y-m-d H:i:s', $subscription->trial_end);
            }
            
            $userSub->save();
        }
    }

    private function handleSubscriptionDeleted($subscription)
    {
        $userSub = UserSubscription::where('stripe_subscription_id', $subscription->id)->first();
        if ($userSub) {
            $userSub->status = 'canceled';
            $userSub->save();
            $userSub->delete(); // Soft delete if necessary
        }
    }
}
