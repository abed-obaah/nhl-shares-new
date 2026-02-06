<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckOnboarding
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        $routeName = $request->route()->getName();

        // Whitelist routes that are part of the onboarding process or essential
        $allowedRoutes = [
            'verification.notice',
            'verification.verify',
            'verification.verify.mock',
            'verification.send',
            'verification.upload',
            'verification.submit',
            'verification.submit',
            'wallet.deposit',
            'wallet.deposit.store',
            'logout',
            'settings.index',
            'settings.update-profile',
            'settings.update-password',
            'settings.toggle-2fa',
            'support.show',
            'support.store',
        ];

        if (in_array($routeName, $allowedRoutes)) {
            return $next($request);
        }

        // 1. Check Email Verification
        if (!$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        // 2. Check ID Verification
        // Using 'approved' as the requirement. If 'none' or 'pending' or 'in_review' or 'rejected', force them.
        if ($user->id_status !== 'approved' && $user->kyc_status !== 'approved') {
            // If they are strictly using id_status column I added:
            if ($user->id_status !== 'approved') {
                return redirect()->route('verification.upload')->with('warning', 'You must verify your identity to continue.');
            }
        }

        // 3. Check Initial Deposit (Active Wallet)
        // If available + invested <= 0? Or just total check?
        // Prompt says "Deposit XRP (to activate Buy/Sell)".
        // Assuming we want at least SOME balance.
        $balance = $user->wallet ? ($user->wallet->available + $user->wallet->invested) : 0;
        if ($balance <= 0) {
            return redirect()->route('wallet.deposit')->with('warning', 'You must make an initial deposit to activate your account.');
        }

        return $next($request);
    }
}
