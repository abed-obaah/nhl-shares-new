<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'kyc_approved' => User::where('kyc_status', 'approved')->count(),
            'total_deposits' => Transaction::where('tx_type', 'deposit')->where('status', 'completed')->sum('amount'),
            'total_withdrawals' => Transaction::where('tx_type', 'withdrawal')->where('status', 'completed')->sum('amount'),
            'total_orders' => DB::table('orders')->count(),
        ];

        $recent_users = User::latest()->take(5)->get();

        return view('admin.reports.index', compact('stats', 'recent_users'));
    }

    public function userReport()
    {
        $users = User::withCount(['transactions', 'positions'])->paginate(20);
        return view('admin.reports.users', compact('users'));
    }

    public function financeReport()
    {
        $transactions = Transaction::with('user')->latest()->paginate(20);
        return view('admin.reports.finance', compact('transactions'));
    }
}
