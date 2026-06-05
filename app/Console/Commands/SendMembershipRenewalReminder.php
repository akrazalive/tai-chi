<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;

class SendMembershipRenewalReminder extends Command
{
    protected $signature = 'app:send-membership-renewal-reminder';
    protected $description = 'Send reminder to users 48 hours before membership renewal';

    public function handle()
    {
        $start = Carbon::now()->addHours(48);
        $end = Carbon::now()->addHours(49);

        $users = User::whereBetween('membership_expiry_date', [$start, $end])->get();

        if ($users->isEmpty()) {
            $this->info("No users found for renewal reminder");
            return;
        }

        foreach ($users as $user) {

            if (empty($user->firebase_user_key) && empty($user->user_device_token)) {
                $this->warn("User {$user->id} has no notification channels");
                continue;
            }

            $notification_id = now()->timestamp . rand(1000,9999);

            $title = "Subscription Renewal Reminder";
            $description = "Your subscription plan will be expired in 48 hours, kindly renew it";
            $ntype = "subscription_renewal_reminder";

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
            if (!empty($user->user_device_token) && $user->send_renewal_reminder==1) {
                try {
                    $pushService = app(FirebasePushNotificationService::class);

                    $pushService->sendNotification(
                        $user->user_device_token,
                        [
                            "title" => $title,
                            "body" => $description
                        ],
                        [
                            "notificationType" => $ntype,
                            "user_id" => (string) $user->id
                        ]
                    );

                    $this->info("Push sent to user {$user->id}");

                } catch (\Exception $e) {
                    $this->error("Push failed for user {$user->id}: " . $e->getMessage());
                }
            }
        }

        $this->info("Membership renewal reminder cron completed");
    }
}