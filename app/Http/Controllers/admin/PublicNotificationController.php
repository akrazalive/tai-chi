<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PublicNotification;
use App\Models\User;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PublicNotificationController extends Controller
{
    public function index()
    {
        $page_heading = 'Public Notifications';
        return view('admin.public_notifications.list', compact('page_heading'));
    }

    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = PublicNotification::orderBy('created_at', 'desc');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('type_badge', function ($row) {
                    $badges = [
                        'general' => 'bg-primary-subtle text-primary',
                        'announcement' => 'bg-info-subtle text-info',
                        'alert' => 'bg-warning-subtle text-warning',
                        'urgent' => 'bg-danger-subtle text-danger',
                    ];
                    $class = $badges[$row->type] ?? 'bg-secondary-subtle text-secondary';
                    return '<span class="badge ' . $class . '">' . ucfirst($row->type) . '</span>';
                })
                ->addColumn('recipients', function ($row) {
                    $count = 0;
                    if ($row->user_ids) {
                        $count = count($row->user_ids);
                    }
                    return '<span class="badge bg-success-subtle text-success">' . $count . ' Users</span>';
                })
                ->addColumn('created_at_formatted', function ($row) {
                    return web_date_in_timezone($row->created_at, 'd M Y H:i');
                })
                ->addColumn('action', function ($row) {
                    $sendBtn = '<button class="btn btn-sm btn-success me-1 send-notification" data-id="' . $row->id . '" title="Send Notification"><i class="ri-send-plane-fill"></i></button>';
                    $deleteBtn = '<button class="btn btn-sm btn-danger delete-notification" data-id="' . $row->id . '" title="Delete"><i class="ri-delete-bin-fill"></i></button>';
                    return $sendBtn . $deleteBtn;
                })
                ->rawColumns(['type_badge', 'recipients', 'action'])
                ->make(true);
        }
    }

    public function create()
    {
        $page_heading = 'Create Public Notification';
        $companies = User::where('role', 6)->where('status', 1)->get(); // Role 6 is Company
        return view('admin.public_notifications.create', compact('page_heading', 'companies'));
    }

    public function getManagers(Request $request)
    {
        $companyIds = $request->company_ids;
        
        if (empty($companyIds)) {
            return response()->json([]);
        }

        $managers = User::whereIn('company_id', $companyIds)
            ->where('role', 2)
            ->where('status', 1)
            ->get(['id', 'name', 'email', 'company_id']);

        return response()->json($managers);
    }

    public function getEmployees(Request $request)
    {
        $companyIds = $request->company_ids;
        
        if (empty($companyIds)) {
            return response()->json([]);
        }

        $employees = User::whereIn('company_id', $companyIds)
            ->where('role', 3)
            ->where('status', 1)
            ->get(['id', 'name', 'email', 'company_id']);

        return response()->json($employees);
    }

    public function getStaff(Request $request)
    {
        // Role 4 = Help Desk Staff, Role 5 = Field Staff
        $staff = User::whereIn('role', [3])
            ->where('status', 1)
            ->get(['id', 'name', 'email', 'role']);

        return response()->json($staff);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'title_fa'    => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_fa' => 'nullable|string',
            'type'        => 'required|string|in:general,announcement,alert,urgent',
            'company_ids' => 'nullable|array',
            'manager_ids' => 'nullable|array',
            'employee_ids' => 'nullable|array',
            'staff_ids'   => 'nullable|array',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()]);
        }

        DB::beginTransaction();
        try {
            $notification = new PublicNotification();
            $notification->title       = $request->title;
            $notification->title_fa    = $request->title_fa;
            $notification->description = $request->description;
            $notification->description_fa = $request->description_fa;
            $notification->type        = $request->type;
            
            // Handle company IDs
            $companyIds = $request->company_ids ?? [];
            if (in_array('all', $companyIds)) {
                $companyIds = User::where('role', 6)->where('status', 1)->pluck('id')->toArray();
            }
            $notification->company_ids = $companyIds;

            // Handle manager and employee IDs
            $managerIds = $request->manager_ids ?? [];
            $employeeIds = $request->employee_ids ?? [];
            $staffIds = $request->staff_ids ?? [];

            // If "all" companies selected, get all managers and employees
            if (in_array('all', $request->company_ids ?? [])) {
                $managerIds = User::where('role', 2)->where('status', 1)->pluck('id')->toArray();
                $employeeIds = User::where('role', 3)->where('status', 1)->pluck('id')->toArray();
            } else {
                // If "all_managers" selected, get all managers from selected companies
                if (in_array('all_managers', $managerIds)) {
                    $managerIds = User::whereIn('company_id', $companyIds)
                        ->where('role', 2)
                        ->where('status', 1)
                        ->pluck('id')
                        ->toArray();
                }

                // If "all_employees" selected, get all employees from selected companies
                if (in_array('all_employees', $employeeIds)) {
                    $employeeIds = User::whereIn('company_id', $companyIds)
                        ->where('role', 3)
                        ->where('status', 1)
                        ->pluck('id')
                        ->toArray();
                }
            }

            // Handle staff IDs
            if (in_array('all_staff', $staffIds)) {
                $staffIds = User::whereIn('role', [4, 5])->where('status', 1)->pluck('id')->toArray();
            }

            // Merge manager, employee, and staff IDs
            $userIds = array_merge($managerIds, $employeeIds, $staffIds);
            $notification->user_ids = array_unique($userIds);

            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '', $file->getClientOriginalName());
                $dir = config('global.public_notification_upload_dir', 'public_notifications');
                $file->storeAs($dir, $filename, config('global.upload_bucket'));
                $notification->image = $filename;
            }

            $notification->save();

            DB::commit();

            exec("php " . base_path() . "/artisan app:send-public-notification " . $notification->id . " > /dev/null 2>&1 & ");

            return response()->json([
                'status' => 'success',
                'message' => 'Notification created successfully',
                'redirect' => route('admin.public_notifications')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to create notification: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $notification = PublicNotification::findOrFail($id);
            
            // Delete image if exists
            if ($notification->image) {
                $path = config('global.public_notification_upload_dir', 'public_notifications') . '/' . $notification->image;
                if (\Storage::disk(config('global.upload_bucket'))->exists($path)) {
                    \Storage::disk(config('global.upload_bucket'))->delete($path);
                }
            }
            
            $notification->delete();

            return response()->json(['status' => 'success', 'message' => 'Notification deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to delete notification: ' . $e->getMessage()]);
        }
    }

    public function sendNotification($id)
    {
        try {
            $notification = PublicNotification::findOrFail($id);
            
            // Trigger the console command
            exec("php " . base_path() . "/artisan app:send-public-notification " . $notification->id . " > /dev/null 2>&1 & ");

            return response()->json(['status' => 'success', 'message' => 'Notification is being sent to users']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to send notification: ' . $e->getMessage()]);
        }
    }
}
