<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index()
    {
        $page_heading = "Staff Management";
        return view('vendor.staff.list', compact('page_heading'));
    }

    public function list(Request $request)
    {
        $vendor_user_id = Auth::id();
        $query = User::where('vendor_user_id', $vendor_user_id)->where('role', 4)->orderBy('id', 'desc');

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->editColumn('user_image', function ($row) {
                return '<img src="' . $row->user_image_url . '" class="avatar-sm rounded-circle img-thumbnail" alt="staff-img">';
            })
            ->editColumn('email', function ($row) {
                return $row->email;
                
            })
            ->editColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('action', function ($row) {
                $edit = "<li class='list-inline-item'><a href='" . route('vendor.staff.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('vendor.staff.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['user_image', 'status', 'action'])
            ->toJson();
    }

    public function create($id = null)
    {
        $page_heading = "Add Staff";
        $staff = null;
        $vendor_user_id = Auth::id();

        if ($id) {
            $page_heading = "Edit Staff";
            $staff = User::where('id', $id)->where('vendor_user_id', $vendor_user_id)->where('role', 4)->firstOrFail();
        }

        return view('vendor.staff.form', compact('page_heading', 'staff', 'id'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $is_edit = !empty($id);
        $vendor_user_id = Auth::id();

        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username' . ($is_edit ? ',' . $id : ''),
            'email' => 'required|email|max:255',
            'status' => 'nullable|in:0,1',
            'staff_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        if (!$is_edit || $request->password) {
            $rules['password'] = 'required|string|min:6';
            $rules['confirm_password'] = 'required|string|same:password';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        $email = EncryptionHelper::encrypt($request->email);
        
        // Simple check for existing email (excluding current staff)
        $existingEmailQuery = User::where('email', $email);
        if ($is_edit) {
            $existingEmailQuery->where('id', '!=', $id);
        }
        $existingEmail = $existingEmailQuery->first();
        
        if ($existingEmail) {
            return response()->json(['status' => 'error', 'errors' => ['email' => ['The email has already been taken.']], 'message' => 'The email has already been taken.'], 422);
        }

        DB::beginTransaction();
        try {
            if ($is_edit) {
                $staff = User::where('id', $id)->where('vendor_user_id', $vendor_user_id)->where('role', 4)->firstOrFail();
            } else {
                $staff = new User();
                $staff->vendor_user_id = $vendor_user_id;
                $staff->role = 4; // Staff role
            }

            $staff->name = $request->name;
            $staff->username = $request->username;
            $staff->email = $email;
            
            if ($request->password) {
                $staff->password = Hash::make($request->password);
            }
            
            if ($request->has('status')) {
                $staff->status = $request->status;
            } elseif (!$is_edit) {
                $staff->status = 1; // Default to active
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

            $message = $is_edit ? 'Staff updated successfully.' : 'Staff created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $vendor_user_id = Auth::id();
            $staff = User::where('id', $id)->where('vendor_user_id', $vendor_user_id)->where('role', 4)->firstOrFail();
            $staff->delete();
            return response()->json(['status' => 'success', 'message' => 'Staff deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.'], 500);
        }
    }
}
