<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectUserTimezone
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if timezone is sent from client (via AJAX or cookie)
        if ($request->hasCookie('user_timezone')) {
            $timezone = $request->cookie('user_timezone');
            set_user_timezone($timezone);
        }
        
        // If timezone in request (from JavaScript POST)
        if ($request->has('timezone') && $request->ajax()) {
            $timezone = $request->input('timezone');
            set_user_timezone($timezone);
            
            return response()->json(['status' => 'success']);
        }
        
        return $next($request);
    }
}
