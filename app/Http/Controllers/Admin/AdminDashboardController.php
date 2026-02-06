<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\KycProfile;
use App\Models\Transaction;

use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_users' => User::count(),
            'pending_kyc' => KycProfile::where('status', 'in_review')->count(),
            'pending_deposits' => Transaction::where('tx_type', 'deposit')->where('status', 'pending')->count(),
            'pending_withdrawals' => Transaction::where('tx_type', 'withdrawal')->where('status', 'processing')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
