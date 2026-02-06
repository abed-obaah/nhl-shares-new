<?php

namespace App\Http\Controllers;

use App\Models\Broadcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $broadcasts = Broadcast::latest()->paginate(10);

        return view('notifications.index', compact('broadcasts', 'user'));
    }

    public function markAsRead(Broadcast $broadcast)
    {
        $user = Auth::user();

        if (!$user->broadcasts()->where('broadcast_id', $broadcast->id)->exists()) {
            $user->broadcasts()->attach($broadcast->id, ['read_at' => now()]);
        }

        return back()->with('status', 'Marked as read.');
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        $broadcasts = Broadcast::all();

        foreach ($broadcasts as $broadcast) {
            if (!$user->broadcasts()->where('broadcast_id', $broadcast->id)->exists()) {
                $user->broadcasts()->attach($broadcast->id, ['read_at' => now()]);
            }
        }

        return back()->with('status', 'All notifications marked as read.');
    }
}
