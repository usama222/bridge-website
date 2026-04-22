<?php

namespace App\Http\Middleware;

use App\Models\AdminSpatiePermissions;
use Closure;
use Illuminate\Http\Request;

class CheckRoutePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->guard('Admin')->user();

        if (!$user) {
            abort(401);
        }

        $routeName = $request->route()->getName();

        if (!$routeName) {
            return $next($request);
        }

        if (!$user->can($routeName)) {
            abort(403, 'Unauthorized Access to: ' . $routeName);
        }

        return $next($request);
    }
}
