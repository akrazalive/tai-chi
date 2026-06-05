<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use DB, Validator;
use App\Models\User;
use App\Models\AdminActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\DeviceData;
use App\Models\Devices;
use Carbon\Carbon;

class LoginController extends Controller
{
    //
    private function log_admin_logins($type='Login'){
        $item = new AdminActivityLog();
        $item->action = $type;
        $item->ip_address = request()->ip();
        $item->user_agent = request()->userAgent();
        $item->user_id = Auth::user()->id;
        $item->created_at = gmdate('Y-m-d H:i:s');
        $item->updated_at = gmdate('Y-m-d H:i:s');
        $item->save();
    }
    public function login()
    {
        
        //send_email_test("soorajsabu117@gmail.com","hi","test");
        if (Auth::check() && (Auth::user()->role == '1')) {
            //return redirect()->route('admin.dashboard');
        }

        return view('customer.login');
    }
    public function check_login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            $status = "0";
            $message = "Validation error occured";
            $errors = $validator->messages();
            return response()->json(['success' => false, 'message' => $errorString = implode(",", $validator->messages()->all())]);
        } else {

            // Validate request
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                if (Auth::check()) {
                    $this->log_admin_logins('Login');

                    return response()->json(['success' => true, 'message' => "Logged in successfully."]);
                } else {
                    return response()->json(['success' => false, 'message' => "Invalid Credentials!"]);
                }
            }

            return response()->json(['success' => false, 'message' => "Invalid Credentials!"]);
        }
    }
    public function logout()
    {
        session()->pull("user_id");
        $this->log_admin_logins('Logout');
        Auth::logout();
        return redirect()->route('customer.login');
    }
    
    public function dashboard(){
        $page_heading    = "Dashboard";
        // $device_data =  Devices::with(['device_data_list'=>function($q){
        //     $q->orderBy('id','desc')->limit(1);
            
        // }])->where(['user_id'=>Auth::user()->id])->orderBy('id','desc')->get();
        // printr($device_data->toArray()); exit;
        $device_data = Devices::with('latest_data')
        ->where(['user_id' => Auth::user()->id])
        ->orderBy('id', 'desc')
        ->get();
        return view('customer.dashboard',compact('page_heading', 'device_data'));
    }
    
    public function change_status(REQUEST $request){
        $device = Devices::find($request->device_id);
        if($device){
            $device->device_customer_status = $request->status;
            $device->save();
            return response()->json(['success' => true]);
        }else{
            return response()->json(['success' => false]);
        }
    }
    public function store_data(Request $request){
        $response['status']    = "error";
        $response['message']   = "Request failed";
        $deviceId                = $request->device_id;
        $rules = [
            
            
            'device_id'            => 'required',
        ];

        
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
            $customer    = Devices::findOrFail($deviceId);
                
           
            $customer->device_function_1 = $request->device_function_1??'';
            $customer->device_function_2 = $request->device_function_2??'';
            $customer->device_function_3 = $request->device_function_3??'';
            
            $customer->updated_at   = gmdate('Y-m-d H:i:s');
            $customer->created_by   = Auth::user()->id;
            $customer->save();


            DB::commit();
            $message  = "Data updated successfully.";
            return response()->json(['status' => "success", "message" => $message], 200);
        } catch (\Exception $e) {
            // If anything goes wrong, roll back the transaction
            DB::rollBack();
            return response()->json(['status' => "error", 'message' => 'There was an error saving the data. Please try again.'.$e->getMessage()]);
        }
    }
}
