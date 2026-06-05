<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\VendorDetail;

class SendVendorActivatedEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-vendor-activated-email ({vendor_id})';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send activation email to vendor when their account is activated';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $vendor_id = $this->argument('vendor_id');
        $vendor = VendorDetail::with('user')->find($vendor_id);

        if ($vendor && $vendor->user) {
            // Need to verify if email is stored plain or encrypted.
            // Based on previous contexts, email seems to be encrypted in User model but sometimes accessed plain.
            // However, VendorController sends plain emails in verification flows usually.
            // Let's assume we need to handle potential encryption or use what's available.
            // In App\Helpers\EncryptionHelper context, emails are encrypted.
            // But if we use mailer, we need plain email.
            // For now, I will try to use the email from user model. If it looks encrypted (no @), I might need to decrypt.
            // But let's stick to standard flow. The SendCustomerWelcomeEmail used plain $user->email.
            
            $email = $vendor->user->email;
            
            // Basic check if email is likely encrypted (no '@')
            if (strpos($email, '@') === false) {
                 $email = \App\Helpers\EncryptionHelper::decrypt($email);
            }

            $email_content = view('emails.vendor_activated', ['vendor' => $vendor])->render();
            $subject = "Your Indulge Pass Vendor Account is Active!";

            if (send_email($email, $subject, $email_content)) {
                $this->info("Activation email sent successfully to vendor ID: {$vendor->id}");
            } else {
                $this->error("Failed to send activation email to vendor ID: {$vendor->id}");
            }

        } else {
            $this->error("Vendor not found with ID: {$vendor_id}");
        }
    }
}
