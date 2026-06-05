<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TempUser;
use App\Models\UserNotificationPreference;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserRegistrationController extends Controller
{
    public function check_social_login(Request $request){
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'device_type' => 'required',
            'fcm_token' => 'required',
            'timezone' => 'required',
            'device_model' => 'nullable|string',
            'location_name' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'email'=>'required|email'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Please fix the form errors.";
            $errors = $validator->errors();
        } else {
            $email = strtolower($request->email);
            $encEmail = EncryptionHelper::encrypt($email);
            $user = User::where('email', $encEmail)->first();
            if($user){
                if($user->is_social == 1){
                    $status = "1";
                    $message = "User found.";
                     $tokenResult = $user->createToken('Personal Access Token');
                    $user->access_token = $tokenResult->plainTextToken;
                    $user->last_login_at = gmdate('Y-m-d H:i:s');
                    $user->save();
                    // Firebase sync
                    exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                    $o_data['user'] = User::get_user_profile_data($user->id);
                }else{
                    $status = "0";
                    $message = "You are not registred as social login please login with username and password";
                }
            }else{
                $status = "2";
                $message = "User not found.";
            }
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
    public function SocialRegister(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'device_type' => 'required',
            'fcm_token' => 'required',
            'timezone' => 'required',
            'device_model' => 'nullable|string',
            'location_name' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'email'=>'required|email',
            'name'=>'required|string'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Please fix the form errors.";
            $errors = $validator->errors();
        } else {
                // Get the encrypted email for uniqueness check and storage
                $encEmail = strtolower($request->email); 
                $encEmail = EncryptionHelper::encrypt($encEmail);
                
                
                    DB::beginTransaction();
                    try {
                        if (User::where('email', $encEmail)->exists()) {
                            throw new \Exception("Email already taken.");
                        }
                        if (User::where('username', $request->username)->exists()) {
                            throw new \Exception("Username already taken.");
                        }

                        $user = new User();
                        //cut beferoe @ from email and stoer as username
                        $user->username = $request->username;//explode("@", $request->email)[0].rand(1,99999);
                        $user->name = $request->name;
                        $user->email = $encEmail;
                        $user->password = Hash::make($user->username); // Already hashed in temp_users
                        $user->role = 3; // Role 3 as requested
                        $user->status = 1; // Active
                        $user->device_type = $request->device_type;
                        $user->device_model = $request->device_model;
                        $user->user_device_token = $request->fcm_token;
                        $user->timezone = $request->timezone;
                        $user->location_name = $request->location_name;
                        $user->latitude = $request->latitude;
                        $user->longitude = $request->longitude;
                        $user->is_social = 1;
                        $user->save();

                        // Create personal access token with Sanctum
                        $tokenResult = $user->createToken('Personal Access Token');
                        $user->access_token = $tokenResult->plainTextToken;
                        $user->last_login_at = gmdate('Y-m-d H:i:s');
                        $user->save();

                        // Firebase sync
                        exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                        // Send welcome notification asynchronously
                        exec("php " . base_path() . "/artisan app:send-welcome-notification " . $user->id . " > /dev/null 2>&1 & ");
                        
                        // Send welcome email asynchronously
                        exec("php " . base_path() . "/artisan app:send-customer-welcome-email " . $user->id . " > /dev/null 2>&1 & ");


                        DB::commit();

                        $status = "1";
                        $message = "Your account has been created.";
                        $o_data['user'] = User::get_user_profile_data($user->id);

                    } catch (\Exception $e) {
                        DB::rollBack();
                        $message = $e->getMessage();
                    }
                
           
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
    public function register(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6',
            'name' => 'nullable|string|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);

       if ($validator->fails()) {
                
                $status = "0";
                $errors = $validator->errors()->toArray();

                // ✅ Always pick FIRST validation error (flattened)
                $message = collect($errors)->flatten()->first() ?? "Validation failed.";
                
                return response()->json([
                    'status' => $status,
                    'message' => $message,
                    'oData' => (object) $o_data,
                    'errors' => (object) $errors,
                ], 200);
            } else {
            $email = strtolower($request->email);
            $encEmail = EncryptionHelper::encrypt($email);

            // Check if email already exists in users table
            $userExists = User::where('email', $encEmail)->exists();

            if ($userExists) {
                $status = "0";
                $message = "The email has already been taken.";
                $errors = ['email' => ['The email has already been taken.']];
            } else {
                $otp = generate_otp();
                $otp_expires_at = Carbon::now()->addMinutes(10);

                // Check if temp user already exists, update or create
                $tempUser = TempUser::updateOrCreate(
                    ['email' => $encEmail],
                    [
                        'username' => $request->username,
                        'name' => $request->name,
                        'password' => $request->password,
                        'otp_code' => $otp,
                        'otp_expires_at' => $otp_expires_at,
                    ]
                );

                // Send OTP Email
                $subject = "Your One-Time Password (OTP)";
                $mailbody = view('emails.user_registration_otp', ['otp' => $otp, 'username' => $request->username])->render();
                
                send_email($email, $subject, $mailbody);

                $status = "1";
                $message = "Registration successful. Please check your email for the OTP code.";
                $o_data = ['id' => (string)$tempUser->id, 'email' => $email];
            }
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'id' => 'required|exists:temp_users,id',
            'otp_code' => 'required',
            'device_type' => 'required',
            'fcm_token' => 'required',
            'timezone' => 'required',
            'device_model' => 'nullable|string',
            'location_name' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Please fix the form errors.";
            $errors = $validator->errors();
        } else {
            $tempUser = TempUser::where('id', $request->id)
                ->where('otp_code', $request->otp_code)
                ->first();

            if ($tempUser) {
                // Get the encrypted email for uniqueness check and storage
                $encEmail = $tempUser->getAttributes()['email']; 
                
                if (Carbon::now()->isAfter($tempUser->otp_expires_at)) {
                    $message = "OTP has expired. Please request a new one.";
                } else {
                    DB::beginTransaction();
                    try {
                        // Check again if user exists (edge case)
                        if (User::where('username', $tempUser->username)->exists()) {
                            throw new \Exception("Username already taken.");
                        }
                        if (User::where('email', $encEmail)->exists()) {
                            throw new \Exception("Email already taken.");
                        }

                        $user = new User();
                        $user->username = $tempUser->username;
                        $user->name = $tempUser->name ?? $tempUser->username;
                        $user->email = $encEmail;
                        $user->password = $tempUser->password; // Already hashed in temp_users
                        $user->role = 3; // Role 3 as requested
                        $user->status = 1; // Active
                        $user->device_type = $request->device_type;
                        $user->device_model = $request->device_model;
                        $user->user_device_token = $request->fcm_token;
                        $user->timezone = $request->timezone;
                        $user->location_name = $request->location_name;
                        $user->latitude = $request->latitude;
                        $user->longitude = $request->longitude;
                        $user->save();

                        // Create personal access token with Sanctum
                        $tokenResult = $user->createToken('Personal Access Token');
                        $user->access_token = $tokenResult->plainTextToken;
                        $user->last_login_at = gmdate('Y-m-d H:i:s');
                        $user->save();

                        // Firebase sync
                        exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                        // Send welcome notification asynchronously
                        exec("php " . base_path() . "/artisan app:send-welcome-notification " . $user->id . " > /dev/null 2>&1 & ");
                        
                        // Send welcome email asynchronously
                        exec("php " . base_path() . "/artisan app:send-customer-welcome-email " . $user->id . " > /dev/null 2>&1 & ");

                        // Delete temp user
                        $tempUser->delete();

                        DB::commit();

                        $status = "1";
                        $message = "OTP verified successfully. Your account has been created.";
                        $o_data['user'] = User::get_user_profile_data($user->id);

                    } catch (\Exception $e) {
                        DB::rollBack();
                        $message = "Something went wrong: " . $e->getMessage();
                    }
                }
            } else {
                $message = "Invalid OTP code.";
            }
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function resendOtp(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'id' => 'required|exists:temp_users,id',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Please fix the form errors.";
            $errors = $validator->errors();
        } else {
            $tempUser = TempUser::where('id', $request->id)->first();

            if ($tempUser) {
                $email = $tempUser->email; // Accessor decrypts this
                
                $otp = generate_otp(6);
                $otp_expires_at = Carbon::now()->addMinutes(10);

                $tempUser->update([
                    'otp_code' => $otp,
                    'otp_expires_at' => $otp_expires_at,
                ]);

                // Send OTP Email
                $subject = "Your One-Time Password (OTP)";
                $mailbody = view('emails.user_registration_otp', ['otp' => $otp, 'username' => $tempUser->username])->render();
                
                send_email($email, $subject, $mailbody);

                $status = "1";
                $message = "OTP has been resent to your email.";
            } else {
                $message = "No registration found for this ID.";
            }
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
    public function get_user_profile(Request $request){
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Please fix the form errors.";
            $errors = $validator->errors();
        } else {
            $user_id = validateAccesToken($request->access_token);
            $user = User::get_user_profile_data($user_id);

            if ($user) {
                $status = "1";
                $message = "User profile fetched successfully.";
                $o_data['user'] = $user;
            } else {
                $message = "User not found.";
            }
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function get_notification_preferences(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $preferences = UserNotificationPreference::firstOrCreate(
            ['user_id' => $user_id],
            [
                'new_offers' => 1,
                'expiring_offers' => 1,
                'membership_reminders' => 1,
                'marketing_communications' => 0
            ]
        );

        $status = "1";
        $message = "Notification preferences fetched successfully.";
        $o_data['preferences'] = convert_all_elements_to_string($preferences->toArray(), true);

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    public function update_notification_preferences(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'new_offers' => 'required|in:0,1',
            'expiring_offers' => 'required|in:0,1',
            'membership_reminders' => 'required|in:0,1',
            'marketing_communications' => 'required|in:0,1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $preferences = UserNotificationPreference::updateOrCreate(
            ['user_id' => $user_id],
            [
                'new_offers' => $request->new_offers,
                'expiring_offers' => $request->expiring_offers,
                'membership_reminders' => $request->membership_reminders,
                'marketing_communications' => $request->marketing_communications,
            ]
        );

        $status = "1";
        $message = "Notification preferences updated successfully.";
        $o_data['preferences'] = convert_all_elements_to_string($preferences->toArray(), true);

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    public function update_profile(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if (!$user) {
            return response()->json(['status' => $status, 'message' => 'User not found.', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $rules = [
            'access_token' => 'required',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255',
            'name' => 'required|string|max:255',
            'password' => 'nullable',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $email = strtolower($request->email);
        $encEmail = EncryptionHelper::encrypt($email);
        
        $emailChanged = false;
        if ($email !== $user->email) {
            // Check if encrypted email already exists for another user
            $emailExists = User::where('email', $encEmail)->where('id', '!=', $user->id)->exists();
            if ($emailExists) {
                $status = "0";
                $message = "The email has already been taken.";
                $errors = ['email' => ['The email has already been taken.']];
                return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
            }
            
            // Email is valid and unique, but needs verification
            $otp = generate_otp();
            $user->pending_email = $encEmail;
            $user->otp_code = $otp;
            $user->otp_expires_at = Carbon::now()->addMinutes(10);
            $emailChanged = true;

            // Send OTP Email to the NEW email
            $subject = "Verify Your New Email Address - " . config('app.name');
            $mailbody = view('emails.user_registration_otp', ['otp' => $otp, 'username' => $user->username])->render();
            send_email($email, $subject, $mailbody);
        } else {
            // Email hasn't changed, clear any pending email updates
            $user->pending_email = null;
            $user->otp_code = null;
            $user->otp_expires_at = null;
        }

        $user->username = $request->username;
        $user->name = $request->name;
        
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Firebase sync
        exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

        $status = "1";
        $message = $emailChanged 
            ? "Profile updated. Please verify the OTP sent to your new email address to complete the email change." 
            : "Profile updated successfully.";
            
        $o_data['user'] = User::get_user_profile_data($user->id);
        $o_data['email_update_pending'] = $emailChanged ? "1" : "0";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    public function verify_email_update(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'otp_code' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if (!$user || empty($user->pending_email)) {
            return response()->json(['status' => $status, 'message' => 'No pending email update found.', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        if ($user->otp_code !== $request->otp_code) {
            return response()->json(['status' => $status, 'message' => 'Invalid OTP code.', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        if (Carbon::now()->isAfter($user->otp_expires_at)) {
            return response()->json(['status' => $status, 'message' => 'OTP has expired. Please update your profile again to request a new one.', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Finalize email update
        $user->email = $user->pending_email;
        $user->pending_email = null;
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        // Firebase sync
        exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

        $status = "1";
        $message = "Email address updated successfully.";
        $o_data['user'] = User::get_user_profile_data($user->id);

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    public function resend_email_update_otp(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if (!$user) {
            $message = "User not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Check if there's a pending email update
        if (empty($user->pending_email)) {
            $message = "No pending email update found. Please update your email first.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Generate new OTP
        $otp = generate_otp();
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        // Decrypt pending email to send OTP
        $pendingEmail = EncryptionHelper::decrypt($user->pending_email);

        // Send OTP Email to the pending email
        $subject = "Verify Your New Email Address - " . config('app.name');
        $mailbody = view('emails.user_registration_otp', ['otp' => $otp, 'username' => $user->username])->render();
        send_email($pendingEmail, $subject, $mailbody);

        $status = "1";
        $message = "OTP has been resent to your new email address.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    public function delete_account(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'reason' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if ($user) {
            // Save reason to the user record before soft deleting
            $user->delete_reason = $request->reason;
            $user->save();
            
            $user->delete();

            // Firebase sync (remove node)
            //exec("php " . base_path() . "/artisan update:firebase_node " . $user_id . " > /dev/null 2>&1 & ");

            $status = "1";
            $message = "Account deleted successfully.";
        } else {
            $message = "User not found.";
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }
    public function update_profile_image(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if (!$user) {
            return response()->json(['status' => $status, 'message' => 'User not found.', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        try {
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $user->user_image = $file_name;
                $user->save();

                // Firebase sync
                exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                $status = "1";
                $message = "Profile image updated successfully.";
                $o_data['user'] = User::get_user_profile_data($user->id);
                $o_data['image_url'] = $user->user_image_url;
            } else {
                $message = "No image file provided.";
            }
        } catch (\Exception $e) {
            $message = "Failed to update profile image: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }
    
    public function update_cover_image(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if (!$user) {
            return response()->json(['status' => $status, 'message' => 'User not found.', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        try {
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $user->user_cover_image = $file_name;
                $user->save();

                // Firebase sync
                exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                $status = "1";
                $message = "Profile image updated successfully.";
                $o_data['user'] = User::get_user_profile_data($user->id);
                $o_data['image_url'] = $user->user_image_url;
            } else {
                $message = "No image file provided.";
            }
        } catch (\Exception $e) {
            $message = "Failed to update profile image: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }
    
    public function update_notification_settings(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'notification_type' => 'required',
            'notification_value' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if (!$user) {
            return response()->json(['status' => $status, 'message' => 'User not found.', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        try {
                $type=$request->notification_type;
                $user->$type = $request->notification_value;
                $user->save();

                // Firebase sync
                exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                $status = "1";
                $message = "Profile image updated successfully.";
                $o_data['user'] = User::get_user_profile_data($user->id);
                $o_data['image_url'] = $user->user_image_url;
            
        } catch (\Exception $e) {
            $message = "Failed to update profile image: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    public function change_password(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6',
            'confirm_password' => 'required|string|same:new_password',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = $validator->errors()->first();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user = User::find($user_id);
        if (!$user) {
            $message = "User not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Verify old password
        if (!Hash::check($request->old_password, $user->password)) {
            $message = "Old password is incorrect.";
            $errors['old_password'] = ["Old password is incorrect."];
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        $status = "1";
        $message = "Password changed successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }
}
