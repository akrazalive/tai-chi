<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;
use App\Models\VoucherRedemption;
use App\Models\User;

class SendVoucherRedeemVendorNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-voucher-redeem-vendor-notification {redemption_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications to vendor when they redeem a voucher';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $redemption_id = $this->argument('redemption_id');
        $redemption = VoucherRedemption::with(['user', 'vendorUser'])->find($redemption_id);

        if ($redemption) {
            $vendorUser = $redemption->vendorUser;
            $customer = $redemption->user;
            $voucher_title = $redemption->voucher_title;

            if ($vendorUser) {
                $notification_id = time();
                $ntype = "voucher_redeemed_vendor";
                $title = "Redemption Successful";
                $description = "You have successfully redeemed \"{$voucher_title}\" for customer \"{$customer->name}\".";

                // Firebase Realtime Notification
                $firebaseService = app(FirebaseService::class);
                $database = $firebaseService->getDatabase();

                if (!empty($vendorUser->firebase_user_key)) {
                    $notification_data = [];
                    $notification_data["Nottifications/" . $vendorUser->firebase_user_key . "/" . $notification_id] = [
                        "title" => $title,
                        "description" => $description,
                        "notificationType" => $ntype,
                        "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                        "redemption_id" => (string) $redemption->id,
                        "customer_name" => $customer->name,
                        "read" => "0",
                        "seen" => "0",
                    ];

                    try {
                        $database->getReference()->update($notification_data);
                        $this->info('Firebase notification sent successfully to vendor');
                    } catch (\Exception $e) {
                        $this->error('Firebase notification failed: ' . $e->getMessage());
                    }
                } else {
                    $this->warn('Vendor user does not have firebase_user_key');
                }

                // Push Notification
                if (!empty($vendorUser->user_device_token)) {
                    $notificationService = app(FirebasePushNotificationService::class);

                    try {
                        $notificationService->sendNotification(
                            $vendorUser->user_device_token,
                            [
                                "title" => $title,
                                "body" => $description
                            ],
                            [
                                "title" => $title,
                                "description" => $description,
                                "notificationType" => $ntype,
                                "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                                "redemption_id" => (string) $redemption->id,
                                "customer_name" => $customer->name,
                            ]
                        );
                        $this->info('Push notification sent successfully to vendor');
                    } catch (\Exception $e) {
                        $this->error('Push notification failed: ' . $e->getMessage());
                    }
                } else {
                    $this->warn('Vendor user does not have device token');
                }
            }
        } else {
            $this->error("Voucher redemption not found: $redemption_id");
        }
    }
}
