<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckPulseAuthorization
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $route = $request->getUri();
        Log::info($request->getUri());
        if (str_contains($route, 'liveware') || str_contains($route,'pulse')) {
            $user = Auth::guard('admin')->user();
            if ($user){
                return $next($request);
            }else{
                if (str_contains($route,'pulse-login')){
                    return $next($request);
                }else{
                    return redirect()->route('admin.pulse-login');
                }
            }
        }

        return $next($request);
    }
}
