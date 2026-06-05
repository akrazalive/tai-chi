<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AppAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //if($request->header('X-App-Token')!==null){
            if ($request->header('X-App-Token') !== config('global.app_api_token')) {
                return response()->json(['status'=>"0",'oData'=>(object)[],'message' => 'Unauthorized','errors'=>(object)[]], 401);
            }
       // }
        
        return $next($request);
        
    }
}
