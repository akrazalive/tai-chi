<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Login with Email and Password
     */
    public function login(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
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

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $errors = $validator->errors();
                $message = "Please fix the form errors.";
            } else {
                $email = $request->email;
                $password = $request->password;
                
                // Email is stored encrypted in the database
                $encryptedEmail = EncryptionHelper::encrypt($email);

                // Find user by encrypted email
                // Note: Only checking roles that are allowed (usually app users are role 3)
                $user = User::where('email', $encryptedEmail)->whereIn('role', [3])->first();

                if ($user) {
                    if ($user->status == 1) {
                        if (in_array($user->role, config('global.app_allowed_roles'))) {
                            
                            if (Hash::check($password, $user->password)) {
                                
                                // Revoke previous tokens
                                $user->tokens()->delete();

                                // Update device info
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
                                $message = "Logged in successfully";
                                $o_data['user'] = User::get_user_profile_data($user->id);

                            } else {
                                $message = "Invalid password.";
                            }
                        } else {
                            $message = "You do not have permission to access this application.";
                        }
                    } else {
                        $message = "Your account is inactive. Please contact administrator.";
                    }
                } else {
                    $message = "Account not found with this email.";
                }
            }

        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
}
