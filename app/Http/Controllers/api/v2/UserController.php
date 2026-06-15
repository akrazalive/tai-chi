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
}
