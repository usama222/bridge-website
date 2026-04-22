<?php

namespace App\Http\Middleware;


use Illuminate\Http\Request;
use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\AuthorizedUsers;

class CheckUserActivity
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

        if (app('impersonate')->isImpersonating()) {
            return $next($request);
        }

        if (Auth::guard('Authorized')->check()) {
            $user = Auth::guard('Authorized')->user();
            $now = Carbon::now();
            $inactivityPeriod = 30;
        
            if ($user->is_login === 0) {
                $user->update([
                    'last_login' => $now,
                ]);
        
                Auth::guard('Authorized')->logout();

                return redirect()->route('Auth.Forms')
                    ->with('Success!', 'Successfully logged out due to inactivity.');
            }
            
            $lastActivity = Carbon::parse($user->last_activity);

            if ($lastActivity->diffInMinutes($now) > $inactivityPeriod) {
                $user->update([
                    'is_login' => max(0, $user->is_login - 1),
                    'last_login' => $now,
                ]);
        
                Auth::guard('Authorized')->logout();
                return redirect()->route('Auth.Forms')
                       ->with('Success!', 'Successfully logged out due to 30 minutes of inactivity.');
            }

            $user->last_activity = $now;
            $user->save();
        }

        return $next($request);
        
    }
}
