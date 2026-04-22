<?php

namespace App\Http\Middleware;

use App\Traits\ProfileVerifyPercentageTrait;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentProfileVerify
{
    use ProfileVerifyPercentageTrait;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $excludedRoutes = [
            'User.LogOut',
            'User.Profile',
            'User.Profile.Update',
            'User.Notification.Update',
            'User.Contract',
            'User.New.Contact',
            'User.Delete.Contact',
            'User.Company.Search',
            'User.Add.Network',
            'User.Blocked.Network',
            'User.Update.Network',
            'User.Delete.Contract',
            'User.Add.Disputes',
            'User.View.Disputes',
            'User.Update.Documents',
            'User.Certificate.Assign',
        ];

        if(Auth::guard('Authorized')->check()){
             $user = Auth::guard('Authorized')->user();
             $user_profile_verify = $this->profile_verify_percentage($user->id);
            if ($user_profile_verify < 50 && !in_array($request->route()->getName(), $excludedRoutes)) {
                return redirect()->route('User.Profile');
            }
        }
        return $next($request);
    }
}
