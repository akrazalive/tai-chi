<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UsersController extends Controller
{
    public function index(){
        $page_heading = "Users";
        return view('vendor.users.list',compact('page_heading'));
    }
    public function create($id = null){
        $page_heading = "Create User";
        $name    = "";
        $phone        = "";
        $email        = "";
        $status       = "";
        $today        = date("Y-m-d");
        $roles        = Role::where('id','!=',2)->pluck('name');
        $userRoles    = [];
        if(!empty($id)) {
            $page_heading = "Edit User";
            $user = User::find($id);
            $name = $user->name;
            $phone = $user->phone;
            $email = $user->email;
            $status = $user->status;
            $userRoles   = $user->roles->pluck('name')->all();
        }
        return view('vendor.users.create',compact('page_heading','id', 'name', 'phone', 'email',  'status', 'today', 'roles', 'userRoles'));
    }
    public function store(Request $request){
        $response['status']    = "error";
        $response['message']   = "Request failed";
        $userId                = $request->id;
        $rules = [
            'phone'                 => 'required',
            'name'            => 'required|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
            'password_confirmation' => 'required',
            'status'                => 'required',
        ];

        if(!empty($userId)){
            $rules['email']         = [
                'required',
                'email',
                Rule::unique('users')->ignore($userId),
            ];
            $rules['password']      = [
                'confirmed'
            ];
            $rules['password_confirmation'] = '';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors'  => $validator->errors(),
                'message' => 'Please fix the form errors.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            if(!empty($userId)){
                $user    = User::find($userId);
                if (!empty($request->input('password'))) {
                    $user->password = bcrypt($request->input('password'));
                }

            } else {
                $user            = new User();
                $user->password  = bcrypt($request->input("password"));
            }

            $user->phone      = $request->input('phone');
            $user->name       = $request->input("name");
            $user->email      = $request->input('email');
            $user->status     = $request->input('status');
            $roleId = Role::where('name', $request->role)->value('id');
            $user->role       = $roleId;
            $user->save();
            $user->syncRoles([$request->role]);
            DB::commit();
            $message  = "New user created successfully.";
            if(!empty($userId)){
                $message  = "Update user successfully.";
            }
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            // If anything goes wrong, roll back the transaction
            DB::rollBack();
            return response()->json(['status' => "error", 'message' => 'There was an error saving the data. Please try again.'.$e->getMessage()]);
        }

    }
    public function list(Request $request){
        $query = User::query();
        $query->with('roles')->where('role','!=',2);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where(function($query) use($search){
                $query->where('name', 'LIKE', "%$search%");
                $query->orWhere('email', 'LIKE', "%$search%");
                $query->orWhere('phone', 'LIKE', "%$search%");
            });
            
        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers
            ->addColumn('action', function($row) {
                if(auth()->user()->can("roles-edit") || auth()->user()->can("users-delete")){
                    $edit='';
                    if(auth()->user()->can("users-edit")){
                        $edit="<li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                                <a href='" . route('vendor.users.edit', $row->id) . "' class='text-primary d-inline-block'>
                                    <i class='ri-pencil-fill fs-16'></i>
                                </a>
                            </li>";
                    }
                    $delete='';
                    if(auth()->user()->can("users-delete")){
                        if($row->id != 1){
                            $delete="<li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                                        <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('vendor.users.destroy', $row->id)."' data-id='" . $row->id . "'>
                                            <i class='ri-delete-bin-5-fill fs-16'></i>
                                        </a>
                                    </li>";
                        }
                    }
                    return "
                        <ul class='list-inline hstack gap-2 mb-0'>
                            $edit
                            $delete
                        </ul>";
                }else{
                    return '';
                }
                
            })
            ->rawColumns(['action']) // Allow HTML in these columns
            ->toJson();

    }
    public function destroy($id){
        try {
            $user = User::findOrFail($id);
            $user->phone = $user->phone."__deleted_account".$user->id;
            $user->email = $user->email."__deleted_account".$user->id;
            $user->save();
            $user->delete();
            $message = 'User is deleted successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        }catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle the exception if the model is not found
            return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
        }
        catch (\Exception $exception){
            return response()->json(['status' => 'error', 'message' => "Something went wrong. Please try later."], 500);
        }
    }
}
