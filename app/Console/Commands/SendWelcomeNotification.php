<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;
use App\Models\User;

class SendWelcomeNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-welcome-notification {user_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send welcome notification to newly registered user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user_id = $this->argument('user_id');
        $user = User::find($user_id);

        if ($user) {
            sleep(5);
            $notification_id = time();
            $ntype = "welcome";
            $title = "Welcome to Indulge Pass! 🎉";
            $description = "Your registration is successful—enjoy exclusive offers and redeem coupons.";
            $admin_description = "New user \"{$user->name}\" ({$user->username}) has registered successfully.";

            // Firebase Realtime Notification
            $firebaseService = app(FirebaseService::class);
            $database = $firebaseService->getDatabase();

            if (!empty($user->firebase_user_key)) {
                $notification_data = [];
                $notification_data["Nottifications/" . $user->firebase_user_key . "/" . $notification_id] = [
                    "title" => $title,
                    "description" => $description,
                    "notificationType" => $ntype,
                    "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                    "user_id" => (string) $user->id,
                    "read" => "0",
                    "seen" => "0",
                ];
                $notification_data["AdminNotifications/" . $notification_id] = [
                    "title" => "New User Registration",
                    "description" => $admin_description,
                    "notificationType" => $ntype,
                    "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                    "user_id" => (string) $user->id,
                    "read" => "0",
                    "seen" => "0",
                ];

                try {
                    $database->getReference()->update($notification_data);
                    $this->info('Firebase notification sent successfully to user: ' . $user->username);
                } catch (\Exception $e) {
                    $this->error('Firebase notification failed: ' . $e->getMessage());
                }
            } else {
                $this->warn('User does not have firebase_user_key');
            }

            // Push Notification
            if (!empty($user->user_device_token)) {
                $notificationService = app(FirebasePushNotificationService::class);

                try {
                    $notificationService->sendNotification(
                        $user->user_device_token,
                        [
                            "title" => $title,
                            "body" => $description
                        ],
                        [
                            "title" => $title,
                            "description" => $description,
                            "notificationType" => $ntype,
                            "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                            "user_id" => (string) $user->id,
                        ]
                    );
                    $this->info('Push notification sent successfully to user: ' . $user->username);
                } catch (\Exception $e) {
                    $this->error('Push notification failed: ' . $e->getMessage());
                }
            } else {
                $this->warn('User does not have device token');
            }
        } else {
            $this->error("User not found: $user_id");
        }
    }
}
