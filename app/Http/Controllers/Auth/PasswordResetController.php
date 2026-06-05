<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Helpers\EncryptionHelper;

class PasswordResetController extends Controller
{
    public function showResetForm(Request $request, $token = null)
    {
        // Simple validation only if email is present (which it should be from the link)
        if ($request->has('email')) {
            $passwordReset = DB::table('password_reset_tokens')->where([
                ['email', $request->email],
                ['token', $token],
            ])->first();

            // If token not found or expired (> 60 mins), show expired page
            if (!$passwordReset || Carbon::parse($passwordReset->created_at)->addMinutes(120)->isPast()) {
                 return view('auth.passwords.expired');
            }
        } else {
             // If email is missing from link, we can't validate immediately but likely it's an invalid link usage
             // We could show the form but submitting will fail anyway. 
             // Or we can just show expired if we want to be strict that links must have email.
             // Given the requirements "once used when coming to this page itslef show expired", 
             // and since the link generated includes email, we can assume valid links have email.
             return view('auth.passwords.expired');
        }

        return view('auth.passwords.reset')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        // Check if token exists for the email (plain email comparison)
        $passwordReset = DB::table('password_reset_tokens')->where([
            ['email', $request->email],
            ['token', $request->token],
        ])->first();

        if (!$passwordReset) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid email or token.']);
        }

        // Check token expiry (e.g. 60 mins)
        if (Carbon::parse($passwordReset->created_at)->addMinutes(60)->isPast()) {
             DB::table('password_reset_tokens')->where('email', $request->email)->delete();
             return back()->withErrors(['email' => 'This password reset token is invalid or expired.']);
        }

        // Find user - Encrypt email to match database
        $encEmail = EncryptionHelper::encrypt($request->email);
        $user = User::where('email', $encEmail)->first();

        if (!$user) {
             return back()->withErrors(['email' => "We can't find a user with that email address."]);
        }

        // Update password
        $user->forceFill([
            'password' => Hash::make($request->password)
        ])->setRememberToken(Str::random(60));

        $user->save();
        
        // Invalidate token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        
        // Redirect to success page or login with message
        // Assuming there is a login route, usually 'login' or 'admin.login'
        // I'll return a simple success view for now or reuse the login page if I knew where it was for general users
        // Since this seems to be for API users (mobile app users?), they might need to go back to app.
        // But this is a web page.
        
        return redirect()->route('password.reset.success');
    }
    
    public function success() {
        return view('auth.passwords.success');
    }
}
