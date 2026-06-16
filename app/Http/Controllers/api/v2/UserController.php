<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Get User Profile
     */
    public function viewProfile(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $rules = [
                'access_token' => 'required',
            ];

            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $message = "Please fix the form errors.";
                $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                
                if (!$user_id) {
                    return response()->json([
                        'status' => '0',
                        'message' => 'Unauthorized.',
                        'oData' => (object) [],
                        'errors' => (object) [],
                    ], 200); // 200 to match old architecture
                }

                $profileData = User::get_user_profile_data($user_id);

                if ($profileData) {
                    $user = User::find($user_id);
                    $profileData['is_reminder_enabled'] = $user->is_reminder_enabled ? 1 : 0;
                    $profileData['reminder_time'] = $user->reminder_time;
                    $profileData['reminder_days'] = $user->reminder_days ?? [];

                    $status = '1';
                    $message = 'Profile fetched successfully.';
                    $o_data['user'] = $profileData;
                } else {
                    $message = 'User profile data could not be generated.';
                }
            }

        } catch (\Exception $e) {
            $message = 'Something went wrong: ' . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function setWorkoutReminder(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $rules = [
                'access_token' => 'required',
                'is_reminder_enabled' => 'nullable|in:0,1',
                'reminder_time' => 'nullable',
                'reminder_days' => 'nullable|array',
            ];

            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $message = "Please fix the form errors.";
                $errors = $validator->errors();
            } else {
                $user_id = validateAccesToken($request->access_token);
                
                if (!$user_id) {
                    return response()->json(['status' => '0', 'message' => 'Unauthorized.', 'oData' => (object) [], 'errors' => (object) []], 200);
                }

                $user = User::find($user_id);
                
                if ($request->has('is_reminder_enabled')) {
                    $user->is_reminder_enabled = $request->is_reminder_enabled;
                }
                
                if ($request->has('reminder_time') && !empty($request->reminder_time)) {
                    $user->reminder_time = date('H:i:s', strtotime($request->reminder_time));
                }
                
                if ($request->has('reminder_days')) {
                    $user->reminder_days = $request->reminder_days;
                }

                $user->save();

                $status = '1';
                $message = 'Workout reminder settings updated successfully.';
                
                $o_data['is_reminder_enabled'] = $user->is_reminder_enabled ? 1 : 0;
                $o_data['reminder_time'] = $user->reminder_time;
                $o_data['reminder_days'] = $user->reminder_days;
            }

        } catch (\Exception $e) {
            $message = 'Something went wrong: ' . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
}
