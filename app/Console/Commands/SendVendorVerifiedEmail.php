<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\VendorDetail;

class SendVendorVerifiedEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-vendor-verified-email ({vendor_id})';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send verification email to vendor when their registration is verified';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $vendor_id = $this->argument('vendor_id');
        $vendor = VendorDetail::with('user')->find($vendor_id);

        if ($vendor && $vendor->user) {
            $email = $vendor->user->email;
            if (strpos($email, '@') === false) {
                 $email = \App\Helpers\EncryptionHelper::decrypt($email);
            }

            $email_content = view('emails.vendor_verified', ['vendor' => $vendor])->render();
            $subject = "Your Indulge Pass Vendor Registration is Verified!";

            if (send_email($email, $subject, $email_content)) {
                $this->info("Verification email sent successfully to vendor ID: {$vendor->id}");
            } else {
                $this->error("Failed to send verification email to vendor ID: {$vendor->id}");
            }

        } else {
            $this->error("Vendor not found with ID: {$vendor_id}");
        }
    }
}
