<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    // Public Contact Page
    public function index()
    {
        return view('contact-public');
    }

    // Dashboard Support Page (Ticket History + Create)
    public function dashboard()
    {
        return view('dashboard.support');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Validation based on auth status
        $rules = [
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ];

        if (!$user) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|string|email|max:255';
            $rules['captcha'] = 'nullable'; // In real app, enforce captcha for guests
        }

        $request->validate($rules);

        SupportTicket::create([
            'user_id' => $user ? $user->user_id : null,
            'name' => $user ? $user->first_name . ' ' . $user->last_name : $request->name,
            'email' => $user ? $user->email : $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'open',
        ]);

        return back()->with('success', 'Ticket submitted successfully. We will reply via email shortly.');
    }
}
