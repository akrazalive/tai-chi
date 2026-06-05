<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator, DB;
use Hash;
use App\Helpers\EncryptionHelper;
use App\Models\User;
use App\Models\MemberActivityLog;
use Carbon\Carbon;

class AuthController extends Controller
{
    //
    public function biometric_login(Request $request)
    {

        $rules = [
            'biometric_token' => 'required',
            'device_model' => 'nullable|string',
            'location_name' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $message = 'Validation errors';
            $errors = $validator->messages();
            return response()->json([
                'status' => "0",
                'message' => $message,
                'error' => (object) $errors,
                'oData' => (object) [],
            ], 200);
        }
        $user = User::where('biometric_token', $request->biometric_token)->first();
        if(!$user){
         return response()->json([
                'status' => "0",
                'message' => 'No user found',
                'error' => (object) [],
                'oData' => (object) [],
            ], 200);
        }

        $user->tokens()->delete();
        $msg='Login Successfull';

        $user->device_type = $request->device_type;
        $user->device_model = $request->device_model;
        $user->timezone = $request->timezone;
        $user->location_name = $request->location_name;
        $user->latitude = $request->latitude;
        $user->longitude = $request->longitude;
        $user->user_device_token = $request->fcm_token ?? '';
        // Create personal access token with Sanctum and store the plain text token
        $tokenResult = $user->createToken('Personal Access Token');
        $user->access_token = $tokenResult->plainTextToken;
        $user->updated_at = gmdate('Y-m-d H:i:s');
        $user->last_login_at = gmdate('Y-m-d H:i:s');
        $user->save();
        exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
        $status = "1";
        $message = "Loged in successfully";
        $o_data['user'] = User::get_user_profile_data($user->id);
        $o_data['need_two_factor_authentication'] = "0";
        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) []]);


    }

    public function login_with_username(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $need_auth = "0";

        $rules = [
            'username' => 'required',
            'password' => 'required',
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
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
        } else {
            $type = $request->type;
            $username = $request->username;
            $password = $request->password;
            if($type == 'vendor'){
                $roles = [2,4];
            }else{
                $roles = [3];
            }
            $user = User::where('username', $username)->whereIn('role', $roles)->first();

            if ($user) {
                if ($user->status == 1) {
                    if (in_array($user->role, config('global.app_allowed_roles'))) {
                        

                        if (Hash::check($password, $user->password)) {
                            $user->device_type = $request->device_type;
                            $user->device_model = $request->device_model;
                            $user->timezone = $request->timezone;
                            $user->location_name = $request->location_name;
                            $user->latitude = $request->latitude;
                            $user->longitude = $request->longitude;
                            $user->user_device_token = $request->fcm_token ?? '';
                            
                            // Create personal access token with Sanctum
                            $tokenResult = $user->createToken('Personal Access Token');
                            $user->access_token = $tokenResult->plainTextToken;
                            $user->updated_at = gmdate('Y-m-d H:i:s');
                            $user->last_login_at = gmdate('Y-m-d H:i:s');
                            $user->save();

                            // Firebase sync
                            exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                            

                            $status = "1";
                            $o_data['user'] = User::get_user_profile_data($user->id);

                        } else {
                            $message = "Invalid credentials.";
                        }
                    } else {
                        $message = "You do not have permission to access this application.";
                    }
                } else {
                    $message = "Your account is inactive. Please contact administrator.";
                }
            } else {
                $message = "Invalid credentials.";
            }
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function login(REQUEST $reqest)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $need_auth = "0";
        $rules = [
            'email' => 'required|email',
            'password' => 'required',
            'device_type' => 'required',
            'fcm_token' => 'required',
            'timezone' => 'required',
            'device_model' => 'nullable|string',
            'location_name' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];
        $validator = Validator::make($reqest->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
        } else {
            $type = $reqest->type;
            $email = $reqest->email;
            $email = strtolower($email);
            $email = EncryptionHelper::encrypt($email);
            $password = $reqest->password;
            if($type == 'vendor'){
                $roles = [2,4];
            }else{
                $roles = [3];
            }
            $user = User::where('email', $email)->whereIn('role', $roles)->first();
            if ($user) {
                if ($user->status == 1) {
                    if (in_array($user->role, config('global.app_allowed_roles'))) {
                        // Check company subscription for managers and employees
                        if (in_array($user->role, [2, 3])) {
                            $company = User::with('activeSubscription')->find($user->company_id);
                            $activeSub = $company ? $company->activeSubscription : null;
                            
                            $isValid = true;
                            if (!$activeSub || $activeSub->status != 1) {
                                $isValid = false;
                            } elseif ($activeSub->end_date && \Carbon\Carbon::parse($activeSub->end_date)->isPast()) {
                                $isValid = false;
                            }
                            
                            if (!$isValid) {
                                return response()->json([
                                    'status' => "0",
                                    'message' => "Your company does not have an active subscription. Please contact administrator.",
                                    'oData' => (object) $o_data,
                                    'errors' => (object) $errors,
                                ]);
                            }
                        }

                        if (Hash::check($password, $user->password)) {
                            $user->device_type = $reqest->device_type;
                            $user->device_model = $reqest->device_model;
                            $user->timezone = $reqest->timezone;
                            $user->location_name = $reqest->location_name;
                            $user->latitude = $reqest->latitude;
                            $user->longitude = $reqest->longitude;
                            $user->user_device_token = $reqest->fcm_token ?? '';
                            // Create personal access token with Sanctum and store the plain text token
                            $tokenResult = $user->createToken('Personal Access Token');
                            $user->access_token = $tokenResult->plainTextToken;
                            $user->updated_at = gmdate('Y-m-d H:i:s');
                            $user->last_login_at = gmdate('Y-m-d H:i:s');
                            $user->save();
                            exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");
                            if ($user->two_factor_enabled == 1) {
                                //send otp
                                $need_auth = "1";
                                $otp_code = generate_otp(6);
                                $user->otp_code = $otp_code;
                                $user->save();
                            } else {
                                //login success
                                $status = "1";
                                $message = "Login successful.";

                                // Log activity
                                MemberActivityLog::create([
                                    'user_id' => $user->id,
                                    'action' => 'login',
                                    'ip_address' => $reqest->ip(),
                                    'user_agent' => $reqest->userAgent(),
                                    'created_at' => gmdate('Y-m-d H:i:s'),
                                    'updated_at' => gmdate('Y-m-d H:i:s'),
                                ]);
                            }
                            $status = "1";
                            $o_data['user'] = User::get_user_profile_data($user->id);
                            $o_data['need_two_factor_authentication'] = $need_auth;
                        } else {
                            $message = "Invalid credentials.";
                        }
                    } else {
                        $message = "You do not have permission to access this application.";
                    }
                } else {
                    $message = "Your account is inactive. Please contact administrator.";
                }
            } else {
                $message = "Invalid credentials.";
            }
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function verify_otp(REQUEST $reqest)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'otp_code' => 'required',
            'device_type' => 'required',
            'fcm_token' => 'required',
            'timezone' => 'required',
            'device_model' => 'nullable|string',
            'location_name' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];
        $validator = Validator::make($reqest->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
        } else {
            $user_id = validateAccesToken($reqest->access_token);
            $otp_code = $reqest->otp_code;
            $user = User::where(['id' => $user_id])->first();
            if ($user) {
                if ($user->otp_code == $otp_code) {
                    $status = "1";
                    $message = "OTP verified successfully.";
                    $user->otp_code = null;
                    $user->device_type = $reqest->device_type;
                    $user->device_model = $reqest->device_model;
                    $user->timezone = $reqest->timezone;
                    $user->location_name = $reqest->location_name;
                    $user->latitude = $reqest->latitude;
                    $user->longitude = $reqest->longitude;
                    $user->user_device_token = $reqest->fcm_token ?? '';
                    $tokenResult = $user->createToken('Personal Access Token');
                    $user->access_token = $tokenResult->plainTextToken;
                    $user->updated_at = gmdate('Y-m-d H:i:s');
                    $user->save();
                    exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                    // Log activity after OTP verification
                    MemberActivityLog::create([
                        'user_id' => $user->id,
                        'action' => 'login',
                        'ip_address' => $reqest->ip(),
                        'user_agent' => $reqest->userAgent(),
                        'created_at' => gmdate('Y-m-d H:i:s'),
                        'updated_at' => gmdate('Y-m-d H:i:s'),
                    ]);

                    $o_data['user'] = User::get_user_profile_data($user->id);
                    $o_data['need_two_factor_authentication'] = "0";
                    $status = "1";
                } else {
                    $message = "Invalid OTP code.";
                }
            }
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function update_device_token(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];
        $rules = [
            'access_token' => 'required',
            'device_type' => 'required',
            'fcm_token' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
        } else {
            $user_id = validateAccesToken($request->access_token);
            $user = User::where(['id' => $user_id])->first();
            if ($user) {
                $user->user_device_token = $request->fcm_token;
                $user->device_type = $request->device_type;
                $user->updated_at = gmdate('Y-m-d H:i:s');
                $user->save();

                $status = "1";
                $message = "updated successfully";
            }
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
    public function logout(Request $request)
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
        } else {
            $user_id = validateAccesToken($request->access_token);
            $user = User::where(['id' => $user_id])->first();
            if ($user) {
                $user->access_token = '';
                $user->user_device_token = '';
                $user->updated_at = gmdate('Y-m-d H:i:s');
                $user->save();

                $status = "1";
                $message = "Logout successful.";
            }
        }
        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
    public function recover_username(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'email' => 'required|email|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation failed";
            $errors = $validator->errors();
        } else {
            $type = $request->type;
            $email = strtolower($request->email);
            $encEmail = EncryptionHelper::encrypt($email);
            if($type == 'vendor'){
                $roles = [2,4];
            }else{
                $roles = [3];
            }
            $user = User::where('email', $encEmail)->whereIn('role', $roles)->first();

            if ($user) {
                // Email Template Data
                $data = [
                    'name' => $user->name,
                    'username' => $user->username
                ];
                $email_content = view('emails.recover_username', $data)->render();

                // Send Email
                $subject = "Recover your Indulge Pass Username";
                send_email($email, $subject, $email_content);

                $status = "1";
                $message = "Username recovery email sent successfully.";
            } else {
                $status = "0";
                $message = "Email not found.";
            }
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function forgot_password(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'email' => 'required|email|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation failed";
            $errors = $validator->errors();
        } else {
            $type = $request->type;
            $email = strtolower($request->email);
            $encEmail = EncryptionHelper::encrypt($email);
            if($type == 'vendor'){
                $roles = [2,4];
            }else{
                $roles = [3];
            }
            $user = User::where('email', $encEmail)->whereIn('role', $roles)->first();

            if ($user) {
                // Generate Token
                $token = \Illuminate\Support\Str::random(60);

                // Delete existing tokens
                \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $email)->delete();

                // Insert new token
                \Illuminate\Support\Facades\DB::table('password_reset_tokens')->insert([
                    'email' => $email, 
                    'token' => $token,
                    'created_at' => \Carbon\Carbon::now()
                ]);

                // Create Reset URL
                $reset_url = route('password.reset', ['token' => $token, 'email' => $email]);

                // Email Template Data
                $data = [
                    'user' => $user,
                    'reset_url' => $reset_url
                ];
                $email_content = view('emails.forgot_password', $data)->render();

                // Send Email
                $subject = "Reset Your Indulge Pass Password";
                send_email($email, $subject, $email_content);

                $status = "1";
                $message = "Password reset link sent to your email.";
            } else {
                $status = "0";
                $message = "Email not found.";
            }
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
}
