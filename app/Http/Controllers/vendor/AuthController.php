<?php

namespace App\Http\Controllers\vendor;
use App\Http\Controllers\Controller;
use DB, Validator;
use App\Models\User;
use App\Models\AdminActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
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
            //return redirect()->route('vendor.dashboard');
        }


        //echo bcrypt('Hello@1985');exit;
        return view('vendor.login');
    }
  public function check_login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'username' => 'required',
        'password' => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => implode(",", $validator->messages()->all())
        ]);
    }

    // ✅ Attempt login
    if (Auth::attempt([
        'username' => $request->username,
        'password' => $request->password
    ])) {

        $user = Auth::user();

        // ✅ ROLE CHECK (IMPORTANT)
        if (!in_array($user->role, [2, 4])) { // vendor roles
            Auth::logout(); // logout immediately
            return response()->json([
                'success' => false,
                'message' => "Unauthorized access."
            ]);
        }

        // ✅ STATUS CHECK
        if ($user->status != 1) {
            Auth::logout();
            return response()->json([
                'success' => false,
                'message' => "Your account is inactive."
            ]);
        }

        // ✅ SUCCESS
        $this->log_admin_logins('Vendor Login');

        return response()->json([
            'success' => true,
            'message' => "Logged in successfully."
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => "Invalid Credentials!"
    ]);
}
    public function logout()
    {
        session()->pull("user_id");
        $this->log_admin_logins('Logout');
        Auth::logout();
        return redirect()->route('vendor.login');
    }
}
