<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    /**
     * Display a listing of the staff for the logged-in vendor.
     */
    public function index(Request $request)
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

        // Validate access token
        $vendor_user_id = validateAccesToken($request->access_token);
        if (!$vendor_user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $staff = User::where('vendor_user_id', $vendor_user_id)
            ->where('role', 4)
            ->get();

        $staff_list = $staff->map(function ($item) {
            return [
                'id' => (string) $item->id,
                'name' => $item->name,
                'username' => $item->username,
                'email' => $item->email,
                'dial_code' => $item->dial_code,
                'phone' => $item->phone,
                'status' => (string) $item->status,
                'user_image_url' => $item->user_image_url,
            ];
        });

        $status = "1";
        $message = "Staff list fetched successfully.";
        $o_data['staff'] = convert_all_elements_to_string($staff_list->toArray(), true);

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Store a newly created staff in storage.
     */
    public function store(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6',
            'confirm_password' => 'required|string|same:password',
            'dial_code' => 'nullable|string',
            'phone_number' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = $validator->errors()->first();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Validate access token
        $vendor_user_id = validateAccesToken($request->access_token);
        if (!$vendor_user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Check if email already exists (even if encrypted, we need to handle this)
        // Since email is encrypted in DB, we'd normally have to decrypt and check or use a hash
        // But for now, let's assume username is the primary unique identifier
        
        $encEmail = EncryptionHelper::encrypt($request->email);
        
        // Simple check for existing email
        $existingEmail = User::where('email', $encEmail)->first();
        if ($existingEmail) {
            $message = "The email has already been taken.";
            $errors['email'] = ["The email has already been taken."];
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        DB::beginTransaction();
        try {
            $user = new User();
            $user->vendor_user_id = $vendor_user_id;
            $user->name = $request->name;
            $user->username = $request->username;
            $user->email = $encEmail;
            $user->password = Hash::make($request->password);
            
            if ($request->dial_code) {
                $user->dial_code = str_replace("+", "", $request->dial_code);
            }
            
            if ($request->phone_number) {
                $user->phone = EncryptionHelper::encrypt(ltrim($request->phone_number, "0"));
            }
            
            $user->role = 4; // Staff role
            $user->status = 1; // Active by default
            
            // Handle image upload if provided
            if ($request->hasFile('staff_image')) {
                $file = $request->file('staff_image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $user->user_image = $file_name;
            }
            
            $user->save();
            DB::commit();

            $status = "1";
            $message = "Staff created successfully.";
            $o_data['staff_id'] = (string) $user->id;

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Something went wrong. " . $e->getMessage();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 500);
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Display the specified staff.
     */
    public function show(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'staff_id' => 'required|exists:users,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Validate access token
        $vendor_user_id = validateAccesToken($request->access_token);
        if (!$vendor_user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $staff = User::where('id', $request->staff_id)
            ->where('vendor_user_id', $vendor_user_id)
            ->where('role', 4)
            ->first();

        if (!$staff) {
            $message = "Staff not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $o_data['staff'] = [
            'id' => (string) $staff->id,
            'name' => $staff->name,
            'username' => $staff->username,
            'email' => $staff->email,
            'dial_code' => $staff->dial_code,
            'phone' => $staff->phone,
            'status' => (string) $staff->status,
            'user_image_url' => $staff->user_image_url,
        ];

        $status = "1";
        $message = "Staff details fetched successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) convert_all_elements_to_string($o_data['staff'], true),
            'errors' => (object) $errors
        ]);
    }

    /**
     * Update the specified staff in storage.
     */
    public function update(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'staff_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $request->staff_id,
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|min:6',
            'confirm_password' => 'nullable|string|same:password',
            'dial_code' => 'nullable|string',
            'phone_number' => 'nullable|string',
            'status' => 'nullable|in:0,1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = $validator->errors()->first();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Validate access token
        $vendor_user_id = validateAccesToken($request->access_token);
        if (!$vendor_user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $staff = User::where('id', $request->staff_id)
            ->where('vendor_user_id', $vendor_user_id)
            ->where('role', 4)
            ->first();

        if (!$staff) {
            $message = "Staff not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $encEmail = EncryptionHelper::encrypt($request->email);
        
        // Simple check for existing email (excluding current staff)
        $existingEmail = User::where('email', $encEmail)->where('id', '!=', $staff->id)->first();
        if ($existingEmail) {
            $message = "The email has already been taken.";
            $errors['email'] = ["The email has already been taken."];
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        DB::beginTransaction();
        try {
            $staff->name = $request->name;
            $staff->username = $request->username;
            $staff->email = $encEmail;
            
            if ($request->password) {
                $staff->password = Hash::make($request->password);
            }
            
            if ($request->dial_code) {
                $staff->dial_code = str_replace("+", "", $request->dial_code);
            }
            
            if ($request->phone_number) {
                $staff->phone = EncryptionHelper::encrypt(ltrim($request->phone_number, "0"));
            }
            
            if ($request->has('status')) {
                $staff->status = $request->status;
            }
            
            // Handle image upload if provided
            if ($request->hasFile('staff_image')) {
                $file = $request->file('staff_image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $staff->user_image = $file_name;
            }
            
            $staff->save();
            DB::commit();

            $status = "1";
            $message = "Staff updated successfully.";

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Something went wrong. " . $e->getMessage();
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 500);
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }

    /**
     * Remove the specified staff from storage.
     */
    public function destroy(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'staff_id' => 'required|exists:users,id',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        // Validate access token
        $vendor_user_id = validateAccesToken($request->access_token);
        if (!$vendor_user_id) {
            return response()->json(['status' => $status, 'message' => 'Unauthorized', 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $staff = User::where('id', $request->staff_id)
            ->where('vendor_user_id', $vendor_user_id)
            ->where('role', 4)
            ->first();

        if (!$staff) {
            $message = "Staff not found.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $staff->delete();

        $status = "1";
        $message = "Staff deleted successfully.";

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ]);
    }
}
