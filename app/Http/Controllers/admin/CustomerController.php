<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\MembershipPlan;
use Illuminate\Support\Facades\Validator;
use App\Helpers\EncryptionHelper;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;



class CustomerController extends Controller
{
    public function index()
    {
        $page_heading = "Customers";
        $plans = MembershipPlan::where('status', 1)->get();
        return view('admin.customers.list', compact('page_heading','plans'));
        
    }
    
    public function customers_report()
    {
        $page_heading = "Customers";
        $plans = MembershipPlan::where('status', 1)->get();
        return view('admin.customers.customers_report', compact('page_heading','plans'));
        
    }

    public function list(Request $request)
    {
        $query = \App\Models\User::with('membershipPlan')->where('role', 3)->orderBy('id', 'desc');

        // Custom search handling (mimicking the provided example)
        $search = null;
        if ($request->has('custom_search') && !empty($request->custom_search)) {
            $search = trim($request->custom_search);
        } elseif ($request->has('search') && !empty($request->search['value'])) {
             $search = trim($request->search['value']);
        }



        return datatables()
            ->of($query)
            ->filter(function ($instance) use ($request) {
                // Date Filtering
                if ($request->has('date_from') && !empty($request->date_from)) {
                    $instance->whereDate('created_at', '>=', $request->date_from);
                }
                if ($request->has('date_to') && !empty($request->date_to)) {
                    $instance->whereDate('created_at', '<=', $request->date_to);
                }
                
                if ($request->has('membership_plan_id') && !empty($request->membership_plan_id)) {
                    $instance->where('membership_plan_id', $request->membership_plan_id);
                } 
                  if ($request->filled('user_status')) {
    $instance->where('status', $request->user_status);
}
                
                // Manually handle search to prevent DataTables from applying its own global search
                // which messes up encrypted email searches.
                if ($request->has('search') && !empty($request->search['value'])) {
                    $search = trim($request->search['value']);
                    $instance->where(function ($w) use ($search) {
                       $lower = strtolower($search);
                       $w->whereRaw('LOWER(name) LIKE ?', ["%{$lower}%"])
                         ->orWhereRaw('LOWER(username) LIKE ?', ["%{$lower}%"]);
                       
                       // Encrypted Email Search (Exact Match Only)
                       try {
                           $enc = \App\Helpers\EncryptionHelper::encrypt($lower);
                           $w->orWhere('email', $enc);
                       } catch (\Exception $e) {}
                    });
                }
            })
            ->addIndexColumn()
            ->editColumn('name', function ($row) {
                return '<div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-2">
                                <img src="' . $row->user_image_url . '" alt="" class="avatar-xs rounded-circle" />
                            </div>
                            <div class="flex-grow-1">' . $row->name . '</div>
                        </div>';
            })
            ->addColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y h:i A');
            })
            ->addColumn('status', function ($row) {
                return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('action', function ($row) {
                return '
                 <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="View Customer">
                 <a href="' . route('admin.customers.show', $row->id) . '" class="btn btn-sm btn-info">
                        <i class="ri-eye-line"></i>
                    </a>
                    </li>
                 <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="Edit Customer">
                 <a href="' . route('admin.customers.edit', $row->id) . '" class="btn btn-sm btn-primary">
                        <i class="ri-edit-line"></i>
                    </a>
                    </li>';
            })
            ->addColumn('plan', function ($row) {
    if ($row->membershipPlan) {
        $currency = config('global.default_currency_code');
        return $row->membershipPlan->title . ' - ' . $currency . ' ' . $row->membershipPlan->price;
    }
    return '<span class="text-muted">No Plan</span>';
})
            ->rawColumns(['name', 'status', 'action','plan'])
            ->toJson();
    }

    public function show($id)
    {
        $page_heading = "Customer Details";
        $user = User::with([
            'membershipPlan',
            'bodyType',
            'bestShape',
            'weightChange',
            'taiChiFamiliarity',
            'workoutPreference',
            'trainingFrequency',
            'workoutDuration',
            'waterIntake',
            'energyLevel',
            'sleepHour',
            'specialOccasion'
        ])->findOrFail($id);

        $bothering_issues = [];
        if (!empty($user->bothering_issues)) {
            $issueIds = explode(',', $user->bothering_issues);
            $bothering_issues = \App\Models\BotheringIssue::whereIn('id', $issueIds)->get();
        }

        $main_goals = [];
        if (!empty($user->main_goals)) {
            $goalIds = explode(',', $user->main_goals);
            $main_goals = \App\Models\MainGoal::whereIn('id', $goalIds)->get();
        }

        return view('admin.customers.show', compact('page_heading', 'user', 'bothering_issues', 'main_goals'));
    }

    public function create($id = null){
        $page_heading = "Create Customer";
        $name    = "";
        $phone        = "";
        $email        = "";
        $username      = "";
        $membership_plan_id      = 0;
        $status       = "";
        $today        = date("Y-m-d");
        if(!empty($id)) {
            $page_heading = "Edit Customer";
            $user = User::find($id);
            $name = $user->name;
            $phone = $user->phone;
            $email = $user->email;
            $username  = $user->username ;
            $membership_plan_id  = $user->membership_plan_id ;
            $status = $user->status;
            
        }
        
        
        $plans = MembershipPlan::where('status', 1)->get();
        return view('admin.customers.create',compact('page_heading','id', 'name', 'phone', 'email',  'status', 'today','username','plans','membership_plan_id'));
    }


    public function store(Request $request)
        {
           $userId = $request->id;

$rules = [
    'username' => 'required|max:255|unique:users,username,' . $userId,
    'name'     => 'required|max:255',
    'email'    => 'required|email',
    'membership_plan_id' => 'nullable|exists:membership_plans,id',

    'password' => [
        empty($userId) ? 'required' : 'nullable',
        'min:8',
        'regex:/[A-Z]/',
        'regex:/[a-z]/',
        'regex:/[0-9]/',
        'regex:/[@$!%*#?&]/',
        'confirmed'
    ],
];

$messages = [
    'password.required' => 'Minimum 8 characters required, Password must contain uppercase, lowercase, number and special character.',
    'password.min' => 'Minimum 8 characters required, Password must contain uppercase, lowercase, number and special character.',
    'password.regex' => 'Minimum 8 characters required, Password must contain uppercase, lowercase, number and special character.',
    'password.confirmed' => 'Passwords do not match.',
];

$validator = Validator::make($request->all(), $rules, $messages);

if ($validator->fails()) {
    return response()->json([
        'status' => 'error',
        'errors' => $validator->errors(),
        'message' => 'Please fix the form errors.'
    ], 422);
}

            DB::beginTransaction();

            try {

                $user = $userId ? User::find($userId) : new User();

                if (!$user) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'User not found'
                    ]);
                }

                // EMAIL ENCRYPTION
                $email = strtolower($request->email);
                $encEmail = EncryptionHelper::encrypt($email);

                $emailExists = User::where('email', $encEmail)
                    ->when($userId, fn($q) => $q->where('id', '!=', $userId))
                    ->exists();

                if ($emailExists) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Email already exists',
                        'errors' => ['email' => ['Email already exists']]
                    ], 422);
                }

                // SAVE DATA
                $user->username = $request->username;
                $user->name     = $request->name;
                $user->email    = $encEmail;

                // ✅ MEMBERSHIP PLAN
                $user->membership_plan_id = $request->membership_plan_id;

                if (!empty($request->password)) {
                    $user->password = Hash::make($request->password);
                }

                $user->save();

                // Firebase sync
                exec("php " . base_path() . "/artisan update:firebase_node " . $user->id . " > /dev/null 2>&1 & ");

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => $userId ? 'User updated successfully' : 'User created successfully'
                ]);

            } catch (\Exception $e) {

                DB::rollBack();

                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong',
                    'error' => $e->getMessage()
                ]);
            }
        }
        public function importUsers(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    try {
        Excel::import(new UsersImport, $request->file('file'));

        return response()->json([
            'status' => 'success',
            'message' => 'Users imported successfully'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
}

public function export(Request $request)
{
    $query = \App\Models\User::with('membershipPlan')
        ->where('role', 3);

    // ✅ SAME FILTERS AS DATATABLE

    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    if ($request->filled('membership_plan_id')) {
        $query->where('membership_plan_id', $request->membership_plan_id);
    }

    if ($request->filled('user_status')) {
        $query->where('status', $request->user_status);
    }

    if (!empty($request->search)) {
        $search = strtolower(trim($request->search));

        $query->where(function ($q) use ($search) {
            $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
              ->orWhereRaw('LOWER(username) LIKE ?', ["%{$search}%"]);
        });
    }

    $users = $query->orderBy('id', 'desc')->get();
   

    return Excel::download(new \App\Exports\CustomersExport($users), 'customers.xlsx');
}
}
