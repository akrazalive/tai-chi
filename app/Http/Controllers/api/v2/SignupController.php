<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TempUser;
use App\Models\UserOnboarding;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SignupController extends Controller
{
    /**
     * Step 1: Initialize signup with Email and Password
     */
    public function initSignup(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:6',
            ]);

            $email = $request->email;
            $encryptedEmail = EncryptionHelper::encrypt($email);

            // Check if user already exists
            $userExists = User::where('email', $encryptedEmail)->exists();
            if ($userExists) {
                return response()->json([
                    'status' => '0',
                    'message' => 'Email already exists. Please log in.',
                    'oData' => (object) [],
                    'errors' => (object) [],
                ]);
            }

            // Create or update TempUser
            $tempToken = (string) Str::uuid();
            $usernamePrefix = explode('@', $email)[0];
            $tempUser = TempUser::create([
                'username' => $usernamePrefix,
                'name' => $usernamePrefix,
                'email' => $encryptedEmail, 
                'password' => Hash::make($request->password),
                'temp_token' => $tempToken,
                'current_step' => 1,
                'onboarding_data' => []
            ]);

            $status = "1";
            $message = "Signup initiated successfully.";
            $o_data['temp_token'] = $tempToken;
            $o_data['current_step'] = $tempUser->current_step;

        } catch (\Illuminate\Validation\ValidationException $e) {
            $message = "Validation Error";
            $errors = $e->errors();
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

    /**
     * Steps 2-N: Save onboarding intermediate data
     */
    public function saveOnboardingStep(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $request->validate([
                'temp_token' => 'required|string',
                'step_number' => 'required|integer',
                'step_data' => 'required|array',
            ]);

            $tempUser = TempUser::where('temp_token', $request->temp_token)->first();

            if (!$tempUser) {
                throw new \Exception("Invalid or expired session.");
            }

            $currentData = $tempUser->onboarding_data ?? [];
            $newData = array_merge($currentData, $request->step_data);

            $tempUser->onboarding_data = $newData;
            $tempUser->current_step = $request->step_number;
            $tempUser->save();

            $status = "1";
            $message = "Step data saved successfully.";
            $o_data['current_step'] = $tempUser->current_step;

        } catch (\Illuminate\Validation\ValidationException $e) {
            $message = "Validation Error";
            $errors = $e->errors();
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

    /**
     * Resume signup state
     */
    public function getSignupState(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $request->validate([
                'temp_token' => 'required|string',
            ]);

            $tempUser = TempUser::where('temp_token', $request->temp_token)->first();

            if (!$tempUser) {
                throw new \Exception("Invalid or expired session.");
            }

            $status = "1";
            $message = "Signup state fetched successfully.";
            $o_data['current_step'] = $tempUser->current_step;
            $o_data['onboarding_data'] = $tempUser->onboarding_data;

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

    /**
     * BMI Calculation
     */
    public function getBmiAndInsights(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $request->validate([
                'temp_token' => 'required|string',
            ]);

            $tempUser = TempUser::where('temp_token', $request->temp_token)->first();

            if (!$tempUser) {
                throw new \Exception("Invalid or expired session.");
            }

            $data = $tempUser->onboarding_data ?? [];

            $height = $data['height'] ?? null;
            $weight = $data['current_weight'] ?? null;

            if (!$height || !$weight) {
                throw new \Exception("Height and weight must be provided in earlier steps.");
            }

            // Assuming height is in cm and weight is in kg
            $heightMeters = $height / 100;
            $bmi = $weight / ($heightMeters * $heightMeters);
            $bmi = round($bmi, 1);

            $category = "Normal";
            if ($bmi < 18.5) $category = "Underweight";
            elseif ($bmi >= 25 && $bmi < 30) $category = "Overweight";
            elseif ($bmi >= 30) $category = "Obese";

            $status = "1";
            $message = "BMI calculated successfully.";
            $o_data['bmi'] = (string) $bmi;
            $o_data['category'] = $category;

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

    /**
     * Final Step: Complete Signup
     */
    public function completeSignup(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $request->validate([
                'temp_token' => 'required|string',
            ]);

            $tempUser = TempUser::where('temp_token', $request->temp_token)->first();

            if (!$tempUser) {
                throw new \Exception("Invalid or expired session.");
            }

            DB::beginTransaction();

            $data = $tempUser->onboarding_data ?? [];

            // Create User
            $user = new User();
            
            // Set name and username
            $user->name = $tempUser->name;
            $user->username = $tempUser->username;

            // $tempUser->email already decrypts, so we must encrypt it again to save into User properly
            $user->email = EncryptionHelper::encrypt($tempUser->email);
            $user->password = $tempUser->password; 
            
            // Device and Location Info (from Request)
            $user->device_type = $request->device_type;
            $user->device_model = $request->device_model;
            $user->timezone = $request->timezone;
            $user->location_name = $request->location_name;
            $user->latitude = $request->latitude;
            $user->longitude = $request->longitude;
            $user->user_device_token = $request->fcm_token ?? '';

            // Map single selections
            $user->body_type_id = $data['body_type_id'] ?? null;
            $user->best_shape_id = $data['best_shape_id'] ?? null;
            $user->weight_change_id = $data['weight_change_id'] ?? null;
            $user->tai_chi_familiarity_id = $data['tai_chi_familiarity_id'] ?? null;
            $user->workout_preference_id = $data['workout_preference_id'] ?? null;
            $user->training_frequency_id = $data['training_frequency_id'] ?? null;
            $user->workout_duration_id = $data['workout_duration_id'] ?? null;
            $user->water_intake_id = $data['water_intake_id'] ?? null;
            $user->energy_level_id = $data['energy_level_id'] ?? null;
            $user->sleep_hour_id = $data['sleep_hour_id'] ?? null;

            $user->save();

            // Handle multi selections (pivot tables) using sync
            if (!empty($data['bothering_issues']) && is_array($data['bothering_issues'])) {
                $user->bothering_issues()->sync($data['bothering_issues']);
            }
            if (!empty($data['main_goals']) && is_array($data['main_goals'])) {
                $user->main_goals()->sync($data['main_goals']);
            }
            if (!empty($data['special_occasions']) && is_array($data['special_occasions'])) {
                $user->special_occasions()->sync($data['special_occasions']);
            }
            if (!empty($data['target_zones']) && is_array($data['target_zones'])) {
                $inserts = [];
                foreach ($data['target_zones'] as $zone_id) {
                    $inserts[] = [
                        'user_id' => $user->id,
                        'target_zone_id' => $zone_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                DB::table('user_target_zones')->insert($inserts);
            }
            
            if (!empty($data['avoid_training_zones']) && is_array($data['avoid_training_zones'])) {
                $inserts = [];
                foreach ($data['avoid_training_zones'] as $zone_id) {
                    $inserts[] = [
                        'user_id' => $user->id,
                        'avoid_training_zone_id' => $zone_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                DB::table('user_avoid_training_zones')->insert($inserts);
            }

            // Create UserOnboarding for non-master data
            UserOnboarding::create([
                'user_id' => $user->id,
                'gender' => $data['gender'] ?? null,
                'height' => $data['height'] ?? null,
                'height_unit' => $data['height_unit'] ?? null,
                'current_weight' => $data['current_weight'] ?? null,
                'weight_unit' => $data['weight_unit'] ?? null,
                'target_weight' => $data['target_weight'] ?? null,
                'target_weight_unit' => $data['target_weight_unit'] ?? null,
                'age' => $data['age'] ?? null,
                'gentle_flow_rating' => $data['gentle_flow_rating'] ?? null,
                'breathing_rating' => $data['breathing_rating'] ?? null,
                'balance_rating' => $data['balance_rating'] ?? null,
            ]);

            // Generate Token
            $tokenResult = $user->createToken('auth_token');
            $token = $tokenResult->plainTextToken;
            
            $user->access_token = $token;
            $user->last_login_at = gmdate('Y-m-d H:i:s');
            $user->save();

            // Delete Temp User
            $tempUser->delete();

            DB::commit();

            // Firebase Node Update
            exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

            $status = "1";
            $message = "Signup completed successfully.";
            $o_data['token'] = $token;
            // Decode the email to send to frontend instead of encrypted format
            $userData = $user->toArray();
            $userData['email'] = $tempUser->email;
            $o_data['user'] = $userData;

        } catch (\Exception $e) {
            DB::rollBack();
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
