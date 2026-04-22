<?php

namespace App\Http\Middleware;

use App\Models\Impersonate_Activity;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TrackImpersonationActivity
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
        $response = $next($request);

        if (session()->has('impersonation_log_id') && app('impersonate')->isImpersonating()) {

            if ($request->is('check-impersonation-activity') || 
                $request->is('Get-Message') ||
                $request->is('log-impersonation-activity') || 
                $request->is('Get-Notification') ||
                $request->is('Get-Counts') || 
                $request->is('Get-Quote-Counts')
                ) 
            {
                return $response;
            }

            try {
                Impersonate_Activity::create([
                    'impersonate_history_id' => session('impersonation_log_id'),
                    'route_name' => $request->route()->getName(),
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                ]);
            } catch (\Exception $e) {
                Log::warning('Could not log impersonation action: ' . $e->getMessage());
            }
        }



        // if ($request->is('check-impersonation-activity') || 
        //     $request->is('Get-Message') ||
        //     $request->is('log-impersonation-activity') || 
        //     $request->is('Get-Notification') ||
        //     $request->is('Get-Counts') || 
        //     $request->is('Get-Quote-Counts')) {
        //     return $response;
        // }

        // if (app('impersonate')->isImpersonating()) {
        //     $impersonatedUser = Auth::guard('Authorized')->user();
        //     $impersonatedUser->update([
        //         'admin_current_page' => $request->fullUrl(),
        //         'admin_activity' => 'Visited: ' . $request->path(),
        //         'last_impersonation_activity' => now(),
        //     ]);
        // }

        return $response;
    }
}
