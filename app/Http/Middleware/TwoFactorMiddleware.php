<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->two_factor_enabled) {
            // Check if 2FA session flag is set
            if (!$request->session()->has('2fa_verified')) {
                // Allow access to 2FA challenge routes and logout
                if ($request->routeIs('2fa.*') || $request->routeIs('logout')) {
                    return $next($request);
                }

                return redirect()->route('2fa.index');
            }
        }

        return $next($request);
    }
}
