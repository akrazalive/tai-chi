<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PublicNotification;
use App\Models\User;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;

class SendPublicNotification extends Command
{
    protected $signature = 'app:send-public-notification {notification_id}';
    protected $description = 'Send public notification to selected users';

    protected $database;
    protected $notificationService;

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $notification_id = $this->argument('notification_id');
        $publicNotification = PublicNotification::find($notification_id);

        if (!$publicNotification) {
            $this->error("Public notification not found: $notification_id");
            return;
        }

        // Initialize Firebase services
        $firebaseService = app(FirebaseService::class);
        $this->database = $firebaseService->getDatabase();
        $this->notificationService = app(FirebasePushNotificationService::class);

        // Get users to notify
        $users = User::whereIn('id', $publicNotification->user_ids ?? [])
            ->where('status', 1)
            ->get();

        if ($users->isEmpty()) {
            $this->warn('No users found to send notification');
            return;
        }

        $notification_timestamp = time();
        $title = $publicNotification->title;
        $description = $publicNotification->description;
        $ntype = "public_notification";

        $tokens = [];
        $notification_data = [];

        foreach ($users as $user) {
            // Firebase Realtime Database notification
            if (!empty($user->firebase_user_key)) {
                $notification_data["Nottifications/{$user->firebase_user_key}/{$notification_timestamp}"] = [
                    "title" => $title,
                    "description" => $description,
                    "notificationType" => $ntype,
                    "createdAt" => gmdate("d-m-Y H:i:s", $notification_timestamp),
                    "url" => "",
                    "public_notification_id" => (string)$publicNotification->id,
                    "imageURL" => $publicNotification->image_url ?? '',
                    "read" => "0",
                    "seen" => "0",
                    "type"=>$publicNotification->type
                ];
            }

            // Collect device tokens for push notifications
            if (!empty($user->user_device_token) && $user->send_public_notifications==1) {
                $tokens[] = $user->user_device_token;
            }
        }

        // Send Firebase Realtime Database notifications
        if (!empty($notification_data)) {
            try {
                $this->database->getReference()->update($notification_data);
                $this->info('Firebase realtime notifications sent successfully to ' . count($notification_data) . ' users');
            } catch (\Exception $e) {
                $this->error('Firebase notification failed: ' . $e->getMessage());
            }
        }

        // Send push notifications
        if (!empty($tokens)) {
            try {
                $result = $this->notificationService->sendNotificationToTokens(
                    $tokens,
                    [
                        "title" => $title,
                        "body" => $description
                    ],
                    [
                        "type" => $ntype,
                        "notificationID" => (string)$notification_timestamp,
                        "public_notification_id" => (string)$publicNotification->id,
                        "imageURL" => $publicNotification->image_url ?? '',
                    ]
                );
                
                $this->info('Push notifications sent to ' . count($tokens) . ' devices');
                $this->info('Result: ' . json_encode($result));
            } catch (\Exception $e) {
                $this->error('Push notification failed: ' . $e->getMessage());
            }
        }

        $this->info('Public notification sent successfully!');
    }
}
