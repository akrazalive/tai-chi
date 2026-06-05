<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Voucher;
use App\Models\User;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;

class SendNewVoucherNotification extends Command
{
    protected $signature = 'app:send-new-voucher-notification {voucher_id}';
    protected $description = 'Send notification to users for whom the voucher is unlocked';

    public function handle()
    {
        $voucher_id = $this->argument('voucher_id');

        $voucher = Voucher::with(['categories.membershipPlans'])
            ->where('status', 1)
            ->find($voucher_id);

        if (!$voucher) {
            $this->error("Voucher not found: {$voucher_id}");
            return;
        }

        // 🚨 Load only users with plans (guests handled separately if needed)
        $users = User::whereNotNull('membership_plan_id')->get();

        if ($users->isEmpty()) {
            $this->info("No users found");
            return;
        }

        foreach ($users as $user) {

            if (!$this->isVoucherUnlockedForUser($voucher, $user)) {
                continue;
            }

            $this->sendNotification($user, $voucher);
        }

        $this->info("New voucher notifications completed");
    }

    private function isVoucherUnlockedForUser($voucher, $user)
    {
        foreach ($voucher->categories as $category) {

            $plans = $category->membershipPlans;

            // ✅ No plan restriction → unlocked
            if ($plans->count() == 0) {
                return true;
            }

            // ✅ User plan matches
            if (in_array($user->membership_plan_id, $plans->pluck('id')->toArray())) {
                return true;
            }
        }

        return false;
    }

    private function sendNotification($user, $voucher)
    {
        $notification_id = time();

        $title = "New Voucher Available!";
        $description = "A new voucher \"{$voucher->title}\" is now available for you. Check it out!";
        $ntype = "new_voucher";

        // 🔥 Firebase DB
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

                $this->info("Firebase sent to user {$user->id}");

            } catch (\Exception $e) {
                $this->error("Firebase failed for user {$user->id}: " . $e->getMessage());
            }
        }

        // 🚀 Push Notification
        if (!empty($user->user_device_token) && $user->send_new_voucher==1) {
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

                $this->info("Push sent to user {$user->id}");

            } catch (\Exception $e) {
                $this->error("Push failed for user {$user->id}: " . $e->getMessage());
            }
        }
    }
}