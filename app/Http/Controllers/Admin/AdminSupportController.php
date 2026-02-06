<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Auth;

class AdminSupportController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.support.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = SupportTicket::with('user')->findOrFail($id);
        return view('admin.support.show', compact('ticket'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string',
        ]);

        $ticket = SupportTicket::findOrFail($id);
        $ticket->update([
            'admin_reply' => $request->reply,
            'status' => 'answered',
            'replied_by' => Auth::guard('admin')->id(),
            'replied_at' => now(),
        ]);

        return redirect()->route('admin.support.index')->with('success', 'Reply sent successfully.');
    }
}
