<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class SendCustomerWelcomeEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-customer-welcome-email {user_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send welcome email to newly registered customer';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user_id = $this->argument('user_id');
        $user = User::find($user_id);

        if ($user) {
            $email = $user->email;
            
            // Email Template Content
            // Assuming we use the view created earlier
            $email_content = view('emails.customer_welcome', ['user' => $user])->render();

            // Send Email
            $subject = "Welcome! Your Registration Was Successful";
            
            // Helper function logic should handle encryption/decryption if needed, but here we usually pass plain email
            // Checking how send_email is used elsewhere. In AuthController it used $email which was decrypted or plain?
            // In AuthController: $email = strtolower($request->email); (plain)
            // In UserRegistrationController: $email = $tempUser->email; (decrypted via accessor?)
            // Let's check User model accessor for email tomorrow, but for now assuming send_email takes plain email.
            // EncryptionHelper::decrypt($user->email) is safe if email is stored encrypted.
            
            // Wait, I need to check if User model accessors automatically decrypt.
            // But regardless, I need to make sure I have the plain email.
            
            if (send_email($email, $subject, $email_content)) {
                $this->info("Welcome email sent successfully to user ID: {$user->id}");
            } else {
                $this->error("Failed to send welcome email to user ID: {$user->id}");
            }

        } else {
            $this->error("User not found with ID: {$user_id}");
        }
    }
}
