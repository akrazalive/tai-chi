<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\VendorDetail;
use App\Models\Settings;

class SendVendorRegistrationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-vendor-registration-email {user_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send welcome email to vendor after registration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user_id = $this->argument('user_id');
        $user = User::with('vendorDetail')->find($user_id);

        if (!$user) {
            $this->error('User not found with ID: ' . $user_id);
            return 1;
        }

        if (!$user->vendorDetail) {
            $this->error('Vendor details not found for user ID: ' . $user_id);
            return 1;
        }

        if (empty($user->email)) {
            $this->warn('User does not have an email address');
            return 1;
        }

        $settings = Settings::first();
        $site_email = $settings->site_email ?? config('mail.from.address');

        // Email is already decrypted by User model accessor
        $vendorEmail = $user->email;

        // Prepare email data
        $emailData = [
            'vendor_name' => $user->name ?? 'Vendor',
            'business_name' => $user->vendorDetail->business_name ?? 'N/A',
            'email_id' => $vendorEmail,
            'support_email' => $site_email,
            'app_store_link' => $settings->app_store_link ?? '#',
            'play_store_link' => $settings->play_store_link ?? '#',
            'facebook_url' => $settings->facebook_link ?? '',
            'instagram_url' => $settings->instagram_link ?? '',
            'linkedin_url' => $settings->linkedin_link ?? '',
        ];

        // Render the email template
        $mailbody = view('emails.vendor_registration_welcome', $emailData)->render();
        $subject = "Welcome to Indulge Pass - Registration Pending Approval";

        // Send email using send_email helper
        try {
            $result = send_email($vendorEmail, $subject, $mailbody);

            if ($result) {
                $this->info('Email sent successfully to: ' . $vendorEmail);
                return 0;
            } else {
                $this->error('Failed to send email to: ' . $vendorEmail);
                return 1;
            }
        } catch (\Exception $e) {
            $this->error('Email sending failed: ' . $e->getMessage());
            return 1;
        }
    }
}
