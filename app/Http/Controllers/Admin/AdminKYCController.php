<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KycProfile;
use App\Models\User;

class AdminKYCController extends Controller
{
    public function index()
    {
        $pending = KycProfile::with('user')->where('status', 'pending')->get();
        return view('admin.kyc.index', compact('pending'));
    }

    public function show($id)
    {
        $profile = KycProfile::with(['user', 'user.documents'])->findOrFail($id);
        return view('admin.kyc.show', compact('profile'));
    }

    public function approve(Request $request, $id)
    {
        $profile = KycProfile::findOrFail($id);
        $profile->status = 'approved';
        $profile->reviewed_at = now();
        $profile->save();

        $profile->user->kyc_status = 'approved';
        $profile->user->save();

        \Illuminate\Support\Facades\Mail::to($profile->user)->send(new \App\Mail\PromptDeposit($profile->user));

        return redirect()->route('admin.kyc.index')->with('status', 'User approved for trading.');
    }

    public function reject(Request $request, $id)
    {
        $profile = KycProfile::findOrFail($id);
        $profile->status = 'rejected';
        $profile->status_reason = $request->input('reason', 'Documents unclear');
        $profile->reviewed_at = now();
        $profile->save();

        $profile->user->kyc_status = 'rejected';
        $profile->user->save();

        return redirect()->route('admin.kyc.index')->with('status', 'User KYC rejected.');
    }
}
