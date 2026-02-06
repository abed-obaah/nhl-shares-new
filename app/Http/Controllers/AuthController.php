<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 1. Try Admin Login
        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        // 2. Try User Login
        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required', 'string'],
            'team_preference' => ['nullable', 'string'],
        ]);

        // Note: Password storage in Users table for simplicity with Auth::attempt,
        // respecting schema request (merged or synced with auth_credentials).
        // Here we just use standard User model logic.

        $user = User::create([
            'user_id' => (string) Str::uuid(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'team_preference' => $request->team_preference,
            'kyc_status' => 'pending',
            'is_active' => true,
        ]);

        // Also create an empty wallet for the user
        // We need to resolve dependency injection or just create it.
        // Assuming Wallet model and relations.
        $user->wallet()->create([
            'wallet_id' => (string) Str::uuid(),
            'available' => 0,
            'invested' => 0,
        ]);

        // Send Email Verification
        $user->sendEmailVerificationNotification();

        // Notify Admin
        try {
            $adminEmail = env('ADMIN_EMAIL', 'admin@nhliceshares.com');
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminNotification(
                "New signup: {$user->email}",
                "New account created. Team: " . ($user->team_preference ?? 'None') . ". Verify KYC status."
            ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to notify admin of new signup: ' . $e->getMessage());
        }

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

}
