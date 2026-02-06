<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FALaravel\Facade as Google2FA;
use Illuminate\Support\Facades\Crypt;

class TwoFactorController extends Controller
{
    /**
     * Show the 2FA setup page (QR code).
     */
    public function setup()
    {
        $user = Auth::user();

        // Generate secret if not exists
        if (!$user->two_factor_secret) {
            $user->two_factor_secret = Google2FA::generateSecretKey();
            $user->save();
        }

        // Generate Inline QR Code (SVG)
        $qrCodeInline = Google2FA::getQRCodeInline(
            config('app.name'),
            $user->email,
            $user->two_factor_secret
        );

        return view('auth.2fa-setup', [
            'secret' => $user->two_factor_secret,
            'qrCodeUrl' => $qrCodeInline
        ]);
    }

    /**
     * Confirm 2FA setup with a code.
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        $valid = Google2FA::verifyKey($user->two_factor_secret, $request->code);

        if ($valid) {
            $user->two_factor_enabled = true;
            $user->two_factor_confirmed_at = now();
            $user->save();

            return redirect()->route('settings')->with('status', '2fa-enabled');
        }

        return back()->withErrors(['code' => 'Invalid 2FA code. Please try again.']);
    }

    /**
     * Disable 2FA.
     */
    public function destroy()
    {
        $user = Auth::user();
        $user->two_factor_enabled = false;
        $user->two_factor_secret = null; // Optional: clear secret on disable to force new setup? 
        // Or keep it? Usually better to clear or rotate.
        // Let's clear it to be safe.
        $user->two_factor_confirmed_at = null;
        $user->save();

        return back()->with('status', '2fa-disabled');
    }

    /**
     * Show the 2FA challenge page during login.
     */
    public function index()
    {
        return view('auth.2fa-challenge');
    }

    /**
     * Verify the 2FA code during login.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();

        // Safety check: if user ended up here but has no secret/enabled, let them pass or error?
        // If not enabled, just redirect to dashboard.
        if (!$user->two_factor_enabled || !$user->two_factor_secret) {
            return redirect()->intended('dashboard');
        }

        $valid = Google2FA::verifyKey($user->two_factor_secret, $request->code);

        if ($valid) {
            $request->session()->put('2fa_verified', true);
            return redirect()->intended('dashboard');
        }

        return back()->withErrors(['code' => 'Invalid code.']);
    }

    /**
     * Handle the old "Toggle" POST request for backward compatibility.
     */
    public function handleOldToggle(Request $request)
    {
        $user = Auth::user();

        // If user is trying to enable (currently disabled)
        if (!$user->two_factor_enabled) {
            return redirect()->route('2fa.setup');
        }

        // If user is trying to disable (currently enabled)
        // We can treat this as a destroy call
        return $this->destroy();
    }
}
