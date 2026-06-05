<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Voucher;
use App\Models\User;
use Carbon\Carbon;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;

class SendVoucherExpiryReminder extends Command
{
    protected $signature = 'app:send-voucher-expiry-reminder';
    protected $description = 'Notify users before voucher expiry (20 hours prior)';

    public function handle()
    {
        $start = Carbon::now()->addHours(20);
        $end   = Carbon::now()->addHours(24);

        $vouchers = Voucher::with(['categories.membershipPlans'])
            ->whereBetween('expiry_date', [$start, $end])
            ->where('status', 1)
            ->get();

        if ($vouchers->isEmpty()) {
            $this->info("No vouchers expiring soon");
            return;
        }

        $users = User::whereNotNull('membership_plan_id')->get();

        foreach ($vouchers as $voucher) {

            foreach ($users as $user) {

                $isUnlocked = false;

                foreach ($voucher->categories as $category) {

                    $plans = $category->membershipPlans;

                    // ✅ same logic as your API
                    if ($plans->count() == 0) {
                        $isUnlocked = true;
                        break;
                    }

                    if (in_array($user->membership_plan_id, $plans->pluck('id')->toArray())) {
                        $isUnlocked = true;
                        break;
                    }
                }

                if (!$isUnlocked) {
                    continue;
                }

                // 🚀 Send Notification
                $this->sendNotification($user, $voucher);
            }
        }

        $this->info("Voucher expiry reminders completed");
    }

    private function sendNotification($user, $voucher)
    {
        $notification_id = now()->timestamp . rand(1000,9999);

        $title = "Voucher Expiring Soon!";
        $description = "Your voucher \"{$voucher->title}\" will expire in 24 hours. Don't miss out!";
        $ntype = "voucher_expiry_reminder";

        // Firebase DB
        if (!empty($user->firebase_user_key)) {
            try {
                $firebaseService = app(FirebaseService::class);
                $database = $firebaseService->getDatabase();

                $database->getReference()->update([
                    "Nottifications/{$user->firebase_user_key}/{$notification_id}" => [
                        "title" => $title,
                        "description" => $description,
                        "notificationType" => $ntype,
                        "createdAt" => now()->format("d-m-Y H:i:s"),
                        "voucher_id" => (string) $voucher->id,
                        "read" => "0",
                        "seen" => "0",
                    ]
                ]);

            } catch (\Exception $e) {
                $this->error("Firebase failed: " . $e->getMessage());
            }
        }

        // Push
        if (!empty($user->user_device_token) && $user->voucher_expiry_reminder==1)  {
            try {
                $pushService = app(FirebasePushNotificationService::class);

                $pushService->sendNotification(
                    $user->user_device_token,
                    [
                        "title" => $title,
                        "body" => $description
                    ],
                    [
                        "voucher_id" => (string) $voucher->id,
                        "notificationType" => $ntype
                    ]
                );

            } catch (\Exception $e) {
                $this->error("Push failed: " . $e->getMessage());
            }
        }
    }
}