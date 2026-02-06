<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->has('status')) {
            $query->where('kyc_status', $request->get('status'));
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['kycProfile', 'wallet', 'documents', 'transactions.ledgerEntries'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function sendEmail(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            \Illuminate\Support\Facades\Mail::raw($request->message, function ($message) use ($user, $request) {
                $message->to($user->email)
                    ->subject($request->subject);
            });
            return back()->with('status', 'Email sent successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    public function downloadDocument($id)
    {
        // Actually $id here likely refers to document_id if route is /documents/{id}/download
        // But route definition was /documents/{id}/download
        // So we need to fetch Document model.

        $document = \App\Models\Document::findOrFail($id);

        // Path should be relative to storage/app usually
        // $document->storage_url might be full path or relative.
        // In VerificationController: $path = $request->file('document')->store('documents', 'local');
        // This stores as 'documents/filename.ext' in 'local' disk (usually storage/app).
        // Storage::download requires path relative to the disk root.

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($document->storage_url)) {
            return \Illuminate\Support\Facades\Storage::disk('local')->download($document->storage_url);
        }

        return back()->with('error', 'File not found on server.');
    }

    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role' => 'required|in:user,admin,ops,compliance',
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('status', 'User role updated successfully.');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        return back()->with('status', 'User status toggled successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->user_id === auth()->user()->user_id) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'User deleted successfully.');
    }
}
