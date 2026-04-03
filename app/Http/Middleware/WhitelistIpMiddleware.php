<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\WhitelistedIp;
use Illuminate\Http\Request;

class WhitelistIpMiddleware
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
        // // Check if the user is authenticated and has the "super_admin" role
        // if (auth()->check() && auth()->user()->hasRole('super_admin')) {
        //     // If the user is a super_admin, allow them without IP address check
        //     return $next($request);
        // }

        // // If not a super_admin, continue with the IP address check
        // $whitelistedIps = WhitelistedIp::where('status', '1')->pluck('ip_address')->toArray();
        // $clientIp = $request->ip();
    
        // if (!in_array($clientIp, $whitelistedIps)) {
        //     abort(403, 'You are restricted to access the site.');
        // }

        return $next($request);
    }
}
