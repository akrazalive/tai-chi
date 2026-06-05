<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseService;
use App\Services\FirebasePushNotificationService;
use App\Models\VoucherRedemption;
use App\Models\User;

class SendVoucherRedeemNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-voucher-redeem-notification {redemption_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications to user when their voucher is redeemed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $redemption_id = $this->argument('redemption_id');
        $redemption = VoucherRedemption::with(['user', 'vendorUser.vendorDetail'])->find($redemption_id);

        if ($redemption) {
            $user = $redemption->user;
            $voucher_title = $redemption->voucher_title;
            // Vendor name can come from the vendorUser's vendorDetail or name
            $vendor_name = $redemption->vendorUser->vendorDetail->business_name ?? $redemption->vendorUser->name ?? "Vendor";

            if ($user) {
                $notification_id = time();
                $ntype = "voucher_redeemed";
                $title = "Coupon Redeemed Successfully!";
                $currency_code = config('global.default_currency_code');
                //$description = "Your voucher \"{$voucher_title}\" has been successfully redeemed at \"{$vendor_name}\".";
                $description = "Coupon \"{$voucher_title}\" scanned successfully. You saved \"{$currency_code}{$redemption->amount_saved}\".";
                $admin_description = "User \"{$user->name}\" redeemed voucher \"{$voucher_title}\" at \"{$vendor_name}\".";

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
                        "redemption_id" => (string) $redemption->id,
                        "voucher_id" => (string) $redemption->voucher_id,
                        "read" => "0",
                        "seen" => "0",
                    ];
                    $notification_data["AdminNotifications/" . $notification_id] = [
                        "title" => $title,
                        "description" => $admin_description,
                        "notificationType" => $ntype,
                        "createdAt" => gmdate("d-m-Y H:i:s", $notification_id),
                        "redemption_id" => (string) $redemption->id,
                        "voucher_id" => (string) $redemption->voucher_id,
                        "read" => "0",
                        "seen" => "0",
                    ];

                    try {
                        $database->getReference()->update($notification_data);
                        $this->info('Firebase notification sent successfully');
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
                                "redemption_id" => (string) $redemption->id,
                                "voucher_id" => (string) $redemption->voucher_id,
                            ]
                        );
                        $this->info('Push notification sent successfully');
                    } catch (\Exception $e) {
                        $this->error('Push notification failed: ' . $e->getMessage());
                    }
                } else {
                    $this->warn('User does not have device token');
                }
            }
        } else {
            $this->error("Voucher redemption not found: $redemption_id");
        }
    }
}
