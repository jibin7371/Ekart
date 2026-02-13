<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminLoggedInOrNot
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->guard('admin')->check()){
            return $next($request);
        }

        // Prevent redirect loop by checking if we're already going to login
  if ($request->routeIs('admin.login') || $request->routeIs('admin.do-login')) {
        return $next($request);
    }
        return redirect()->route('admin.login');
    }
}
