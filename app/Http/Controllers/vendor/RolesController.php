<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;
class RolesController extends Controller
{
    public function index(){
        $page_heading = "Roles";
        return view('vendor.roles.list',compact('page_heading'));
    }
    public function rolesList(Request $request){
        $query = Role::query();
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where('name', 'LIKE', "%$search%");
        }
        $query->orderBy('created_at','desc');

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers

            ->addColumn('action', function($row) {
                if(auth()->user()->can("roles-edit") || auth()->user()->can("roles-delete")){
                    $edit='';
                    if(auth()->user()->can("roles-edit")){
                        if($row->id != 1 && $row->id !=2){
                            $edit="<li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Edit'>
                                    <a href='" . route('vendor.roles.edit', $row->id) . "' class='text-primary d-inline-block'>
                                        <i class='ri-pencil-fill fs-16'></i>
                                    </a>
                                </li>";
                        }
                    }
                    $delete='';
                    if(auth()->user()->can("roles-delete")){
                        if($row->id != 1 && $row->id !=2){
                            $delete="<li class='list-inline-item' data-bs-toggle='tooltip' data-bs-trigger='hover' data-bs-placement='top' title='Remove'>
                                    <a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='".route('vendor.roles.destroy', $row->id)."' data-id='" . $row->id . "'>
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
            ->rawColumns(['status_html', 'action']) // Allow HTML in these columns
            ->toJson();
    }

    public function create($id = null){
        $page_heading     = "Add Role";
        $name             = "";
        $permissions      = Permission::all();
        $role_permissions = array();
        if(!empty($id)){
            $role = Role::where("id", $id)->with('permissions')->first();
            $name = $role->name;
            $role_permissions = $role->permissions->pluck('id')->toArray();
            $page_heading = "Edit Role";
        }


        return view('vendor.roles.create',compact('page_heading','id', 'permissions', 'name', 'role_permissions'));
    }

    public function store(Request $request){

        $rules = [
            'name' => 'required|string|max:250|unique:roles,name',
            'permissions' => 'required|array|min:1'
        ];

        if(!empty($request->input('id'))){
            $rules['name'] = [
                    'required',
                    'string',
                    'max:250',
                    Rule::unique('roles', 'name')->ignore($request->input('id')), // $roleId is the ID of the record being updated
            ];
        }


        $validator = Validator::make($request->all(), $rules,[
            'permissions.min' => 'Please select at least one permission.'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }
        try {
            /*$permissionsID = array_map(
                function($value) { return (int)$value; },
                $request->input('permissions')
            );*/

            if($request->input("id")) {
                $role = Role::find($request->input("id"));
            } else {
                $role = new Role();
            }
            $permissions = Permission::whereIn('id', $request->permissions)->get(['name'])->toArray();
            $role->name = $request->input('name');
            $role->save();
            $role->syncPermissions($permissions);
            $message = 'New role is added successfully.';
            if($request->input("id")) {
                $message = 'Role is updated successfully.';
            }
            return response()->json(['status' => 'success', 'message' => $message], 200);
        }catch (\Exception $exception){
            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 500);
        }
    }
    public function destroy($id){
        try {
            $role = Role::findOrFail($id);
            $role->delete();
            $message = 'Role is deleted successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        }catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle the exception if the model is not found
            return response()->json(['status' => 'error', 'message' => 'Role not found'], 404);
        }
        catch (\Exception $exception){
            return response()->json(['status' => 'error', 'message' => "Something went wrong. Please try later."], 500);
        }
    }
}
