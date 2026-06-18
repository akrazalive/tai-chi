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
use App\Models\TrainingFrequency;
use App\Models\EnergyLevel;
use App\Models\TaiChiFamiliarity;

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

            $tempUser = TempUser::where('email', $encryptedEmail)->first();

            if ($tempUser) {
                $tempUser->password = Hash::make($request->password);
                $tempUser->temp_token = $tempToken;
                $tempUser->current_step = 1;
                $tempUser->onboarding_data = [];
                $tempUser->save();
            } else {
                $username = $usernamePrefix;
                $counter = 1;
                
                // Ensure unique username across users and temp_users
                while (User::where('username', $username)->exists() || TempUser::where('username', $username)->exists()) {
                    $username = $usernamePrefix . $counter;
                    $counter++;
                }

                $tempUser = TempUser::create([
                    'username' => $username,
                    'name' => $usernamePrefix,
                    'email' => $encryptedEmail, 
                    'password' => Hash::make($request->password),
                    'temp_token' => $tempToken,
                    'current_step' => 1,
                    'onboarding_data' => []
                ]);
            }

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
     * Health Analytics (Biological Age & BMI Summary)
     */
    public function getHealthAnalytics(Request $request)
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

            // 1. Calculations for BMI & Category
            $height = $data['height'] ?? null;
            $weight = $data['current_weight'] ?? null;
            $age = $data['age'] ?? 30; // Default if missing
            $training_frequency_id = $data['training_frequency_id'] ?? null;
            $tai_chi_familiarity_id = $data['tai_chi_familiarity_id'] ?? null;
            $energy_level_id = $data['energy_level_id'] ?? null;
            $sleep_hour_id = $data['sleep_hour_id'] ?? null;

            $bmi = 0;
            $category = "Normal";
            $insight_title = "Keep up the great work!";
            $insight_desc = "Maintaining a normal BMI is great for your overall health.";

            if ($height && $weight) {
                $heightMeters = $height / 100;
                $bmi = round($weight / ($heightMeters * $heightMeters), 1);

                if ($bmi < 18.5) {
                    $category = "Underweight";
                    $insight_title = "Build healthy mass to improve immunity";
                    $insight_desc = "Being underweight can compromise your immune system and lead to frailty.";
                } elseif ($bmi >= 25 && $bmi < 30) {
                    $category = "Overweight";
                    $insight_title = "Gain more muscle to combat an unhealthy BMI";
                    $insight_desc = "High blood pressure, heart disease, stroke, type 2 diabetes, some types of cancer, osteoarthritis, back pain, all cause mortality.";
                } elseif ($bmi >= 30) {
                    $category = "Obese";
                    $insight_title = "Gain more muscle to combat an unhealthy BMI";
                    $insight_desc = "High blood pressure, heart disease, stroke, type 2 diabetes, some types of cancer, osteoarthritis, back pain, all cause mortality.";
                }
            }

            // Fetch Master Data Strings
            $training_freq_str = $training_frequency_id ? (TrainingFrequency::find($training_frequency_id)->title ?? 'Unknown') : 'Not Set';
            $tai_chi_str = $tai_chi_familiarity_id ? (TaiChiFamiliarity::find($tai_chi_familiarity_id)->title ?? 'Beginner') : 'Beginner';
            $energy_str = $energy_level_id ? (EnergyLevel::find($energy_level_id)->title ?? 'Unknown') : 'Low';

            // 2. Calculations for Biological Age Projection
            $base_bio_age = $age;
            
            // Basic penalties logic
            if ($bmi >= 25) {
                $base_bio_age += ($bmi - 25) * 0.5;
            } elseif ($bmi < 18.5) {
                $base_bio_age += 1;
            }
            
            // Assume lower ID or specific text means poor habits (simple logic for now)
            if ($training_freq_str == 'Rarely' || stripos($training_freq_str, 'few') !== false) {
                $base_bio_age += 2;
            }
            
            $base_bio_age = round($base_bio_age, 1);
            $target_bio_age = max(18, $age - 1); // Target is slightly younger than chronological age

            // Generate arrays (4 weeks)
            $traj_without = [];
            $traj_with = [];
            
            $current_without = $base_bio_age;
            $current_with = $base_bio_age;
            
            $step_with = ($base_bio_age - $target_bio_age) / 4; // smooth decrease

            for ($i = 0; $i <= 4; $i++) {
                if ($i == 0) {
                    $traj_without[] = (float) number_format($current_without, 1, '.', '');
                    $traj_with[] = (float) number_format($current_with, 1, '.', '');
                } else {
                    // Worsens or stays erratic
                    $current_without = $current_without + (rand(-2, 4) / 10); 
                    $traj_without[] = (float) number_format($current_without, 1, '.', '');
                    
                    // Smoothly improves
                    $current_with = $base_bio_age - ($step_with * $i);
                    $traj_with[] = (float) number_format($current_with, 1, '.', '');
                }
            }

            $status = "1";
            $message = "Health analytics fetched successfully.";
            
            $o_data['biological_age_chart'] = [
                'x_axis_labels' => ['Today', 'Week 1', 'Week 2', 'Week 3', 'First month'],
                'current_biological_age' => $base_bio_age,
                'chronological_age' => $age,
                'trajectory_without_app' => $traj_without,
                'trajectory_with_app' => $traj_with,
            ];

            $o_data['active_level_summary'] = [
                'bmi_data' => [
                    'current_bmi' => $bmi,
                    'target_normal_bmi' => 21.5,
                    'category_name' => $category,
                ],
                'user_metrics' => [
                    'exercise_frequency' => $training_freq_str,
                    'activity_level' => $energy_str,
                    'tai_chi_level' => $tai_chi_str,
                ],
                'dynamic_insight' => [
                    'title' => $insight_title,
                    'description' => $insight_desc,
                ]
            ];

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
            
            // Set Role and Status
            $user->role = 3;
            $user->status = 1;
            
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

            // Generate personalized 30-day plan asynchronously
            exec("php " . base_path() . "/artisan plan:generate " . $user->id . " > /dev/null 2>&1 & ");

            $status = "1";
            $message = "Signup completed successfully.";
            $o_data['token'] = $token;
            // Decode the email to send to frontend instead of encrypted format
            $userData = User::get_user_profile_data($user->id);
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
