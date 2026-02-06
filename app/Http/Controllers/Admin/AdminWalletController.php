<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class AdminWalletController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user')
            ->whereIn('status', ['pending', 'processing'])
            ->whereIn('tx_type', ['deposit', 'withdrawal'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.wallet.index', ['deposits' => $transactions]); // variable name 'deposits' kept to avoid breaking view for now
    }

    public function approve(Request $request, $id)
    {
        $tx = Transaction::with('user')->findOrFail($id);

        if ($tx->tx_type === 'deposit') {
            // ... existing deposit logic ...
            // Fetch XRP Price for conversion
            $link = \App\Models\SystemSetting::get('xrp_price_link', 'https://api.coingecko.com/api/v3/simple/price?ids=ripple&vs_currencies=usd');
            $price = 0.50; // Fallback
            try {
                $response = \Illuminate\Support\Facades\Http::get($link);
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['ripple']['usd'])) {
                        $price = $data['ripple']['usd'];
                    }
                }
            } catch (\Exception $e) {
            }

            // Calculate USD Value
            $usdAmount = $tx->amount * $price;

            // Credit User Wallet
            $wallet = $tx->user->wallet;
            $wallet->available += $usdAmount;
            $wallet->save();

            $tx->status = 'completed';
            $tx->save();

            \Illuminate\Support\Facades\Mail::to($tx->user)->send(new \App\Mail\DepositApproved($tx->user, $tx));

            return redirect()->route('admin.wallet.index')->with('status', 'Deposit approved and wallet credited.');

        } elseif ($tx->tx_type === 'withdrawal') {
            // Withdrawal: user already had funds deducted. Admin confirms dispatch.
            $tx->status = 'completed';
            $tx->save();

            \Illuminate\Support\Facades\Mail::to($tx->user)->send(new \App\Mail\WithdrawalCompleted($tx->user, $tx));

            return redirect()->route('admin.wallet.index')->with('status', 'Withdrawal marked as completed.');
        }

        return back()->with('error', 'Unknown transaction type');
    }

    public function reject(Request $request, $id)
    {
        $tx = Transaction::with('user')->findOrFail($id);

        if ($tx->tx_type === 'withdrawal') {
            // Refund the user if withdrawal is rejected
            // Use stored usd_value if available, else estimate (legacy support)
            $refundAmount = $tx->usd_value;

            if (!$refundAmount) {
                // Fallback for old transactions without usd_value
                // We have to estimate using current price or just warn.
                // Let's try to fetch current price as best effort.
                $link = \App\Models\SystemSetting::get('xrp_price_link', 'https://api.coingecko.com/api/v3/simple/price?ids=ripple&vs_currencies=usd');
                $price = 0.50;
                try {
                    $response = \Illuminate\Support\Facades\Http::get($link);
                    if ($response->successful() && isset($response->json()['ripple']['usd'])) {
                        $price = $response->json()['ripple']['usd'];
                    }
                } catch (\Exception $e) {
                }
                $refundAmount = $tx->amount * $price;

                // Mark as legacy/estimated refund in status or just proceed
            }

            $wallet = $tx->user->wallet;
            $wallet->available += $refundAmount;
            $wallet->save();

            $tx->status = 'rejected';
            $tx->save();

            return redirect()->route('admin.wallet.index')->with('status', 'Withdrawal rejected and $' . number_format($refundAmount, 2) . ' refunded to user.');
        }

        $tx->status = 'rejected';
        $tx->save();

        return redirect()->route('admin.wallet.index')->with('status', 'Transaction rejected.');
    }

    public function downloadProof($id)
    {
        $tx = Transaction::findOrFail($id);

        if ($tx->tx_type !== 'deposit' || !$tx->external_ref) {
            abort(404);
        }

        $path = storage_path('app/' . $tx->external_ref); // 'deposits/filename' stored in external_ref

        if (!file_exists($path)) {
            // Try standard storage path if 'local' driver logic differs or if stored relative
            if (\Illuminate\Support\Facades\Storage::disk('local')->exists($tx->external_ref)) {
                return \Illuminate\Support\Facades\Storage::download($tx->external_ref);
            }
            abort(404, 'File not found');
        }

        return response()->download($path);
    }
}
