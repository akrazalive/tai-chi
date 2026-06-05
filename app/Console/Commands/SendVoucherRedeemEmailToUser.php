<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\VoucherRedemption;
use App\Models\Settings;
use App\Models\User;

class SendVoucherRedeemEmailToUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-voucher-redeem-email-to-user {redemption_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notification to user when their voucher is redeemed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $redemption_id = $this->argument('redemption_id');
        $redemption = VoucherRedemption::with(['user'])->find($redemption_id);

        if (!$redemption) {
            $this->error('Redemption not found with ID: ' . $redemption_id);
            return 1;
        }

        $user = $redemption->user;
        if (!$user) {
            $this->error('User not found for redemption ID: ' . $redemption_id);
            return 1;
        }

        if (empty($user->email)) {
            $this->warn('User does not have an email address');
            return 1;
        }

        $settings = Settings::first();
        $site_email = $settings->site_email ?? config('mail.from.address');
        $currency = config('global.default_currency_code', '£');

        // Format Discount Applied
        $discount_applied = '';
        if ($redemption->offer_type == 'percentage') {
            $discount_applied = number_format($redemption->discount_value, 0) . '% OFF';
        } elseif ($redemption->offer_type == 'fixed') {
            $discount_applied = $currency . ' ' . number_format($redemption->discount_value, 2) . ' OFF';
        } elseif ($redemption->offer_type == 'buy_one_get_one') {
            $discount_applied = 'Buy 1 Get 1 Free';
        } elseif ($redemption->offer_type == 'buy_two_get_one') {
            $discount_applied = 'Buy 2 Get 1 Free';
        }

        // Prepare email data
        // Prepare email data
        $emailData = [
            'user_name' => $user->name ?? 'Valued Customer',
            'coupon_code' => $redemption->qr_code_string ?? 'N/A',
            'discount_amount' => $discount_applied,
            'saved_amount' => '[ ' . $currency . ' ' . number_format($redemption->amount_saved, 2) . ' ]',
            'redemption_date' => \Carbon\Carbon::parse($redemption->created_at)->format('d M Y'),
        ];

        // Render the email template
        $mailbody = view('emails.voucher_redeemed', $emailData)->render();
        $subject = "Your Discount Coupon Has Been Redeemed Successfully";

        // Send email using send_email helper
        try {
            $result = send_email($user->email, $subject, $mailbody);

            if ($result) {
                $this->info('Email sent successfully to: ' . $user->email);
                return 0;
            } else {
                $this->error('Failed to send email to: ' . $user->email);
                return 1;
            }
        } catch (\Exception $e) {
            $this->error('Email sending failed: ' . $e->getMessage());
            return 1;
        }
    }
}
