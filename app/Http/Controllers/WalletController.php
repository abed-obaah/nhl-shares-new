<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\Transaction;
use App\Models\SystemSetting;

class WalletController extends Controller
{
    private function getXrpPrice()
    {
        $link = SystemSetting::get('xrp_price_link', 'https://api.coingecko.com/api/v3/simple/price?ids=ripple&vs_currencies=usd');

        try {
            $response = Http::get($link);
            if ($response->successful()) {
                $data = $response->json();
                // Handle standard CoinGecko format: {'ripple': {'usd': 0.50}}
                if (isset($data['ripple']['usd'])) {
                    return $data['ripple']['usd'];
                }
                // Fallback or generic handling if user changes link structure
                return 0.50;
            }
        } catch (\Exception $e) {
            // Log error
        }

        return 0.50; // Fallback price
    }

    public function index()
    {
        $transactions = Auth::user()->walletTransactions()->orderBy('created_at', 'desc')->paginate(10);
        return view('wallet.index', ['user' => Auth::user(), 'wallet' => Auth::user()->wallet, 'transactions' => $transactions]);
    }

    public function showDeposit()
    {
        $xrpPrice = $this->getXrpPrice();
        return view('wallet.deposit', ['user' => Auth::user(), 'wallet' => Auth::user()->wallet, 'xrpPrice' => $xrpPrice]);
    }

    public function deposit(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Deposit request started', ['user_id' => Auth::id(), 'data' => $request->all()]);

        $user = Auth::user();

        if ($user->kyc_status !== 'approved') {
            \Illuminate\Support\Facades\Log::info('Deposit blocked: KYC not approved', ['status' => $user->kyc_status]);
            try {
                \Illuminate\Support\Facades\Mail::to($user)->send(new \App\Mail\PromptIdentityVerification($user));
            } catch (\Exception $e) {
                // Log failed mail but don't block flow
                \Illuminate\Support\Facades\Log::error('Failed to send verification email: ' . $e->getMessage());
            }
            return redirect()->route('verification.notice')->with('error', 'Please complete ID verification before making a deposit.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:1', // XRP amount
            'proof' => 'required|file|image|max:2048',
        ]);

        try {
            $path = $request->file('proof')->store('deposits', 'local');
            \Illuminate\Support\Facades\Log::info('Proof file stored', ['path' => $path]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('File storage failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to upload proof. Please try again.');
        }

        $xrpPrice = $this->getXrpPrice();
        $usdValue = $request->amount * $xrpPrice;

        try {
            // Create Deposit Transaction
            $transaction = Transaction::create([
                'tx_id' => (string) Str::uuid(),
                'user_id' => Auth::id(),
                'tx_type' => 'deposit',
                'amount' => $request->amount, // Storing XRP amount
                'currency' => 'XRP',
                'status' => 'pending',
                'external_ref' => $path, // Proof path
                // usd_value is calculated but we can store it now that it is fillable, though not strictly required for deposit logic here, good for history
                'usd_value' => $usdValue,
            ]);
            \Illuminate\Support\Facades\Log::info('Transaction created successfully', ['tx_id' => $transaction->tx_id]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Transaction creation failed: ' . $e->getMessage());
            return back()->with('error', 'Database error: ' . $e->getMessage());
        }

        try {
            \Illuminate\Support\Facades\Mail::to($user)->send(new \App\Mail\DepositReceived($user, $transaction));
            \Illuminate\Support\Facades\Log::info('Deposit received email sent');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send deposit received email: ' . $e->getMessage());
        }

        // Notify Admin
        try {
            $adminEmail = env('ADMIN_EMAIL', 'admin@nhliceshares.com');
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminNotification(
                "Deposit submitted: {$user->email} — {$request->amount} XRP",
                "Awaiting review. Validate proof & on-chain receipt."
            ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to notify admin of deposit: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('status', "Deposit of {$request->amount} XRP submitted. Estimated value: $" . number_format($usdValue, 2));
    }

    public function showWithdraw()
    {
        $xrpPrice = $this->getXrpPrice();
        return view('wallet.withdraw', ['user' => Auth::user(), 'wallet' => Auth::user()->wallet, 'xrpPrice' => $xrpPrice]);
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1', // XRP amount to withdraw
            'address' => 'required|string',
        ]);

        $xrpPrice = $this->getXrpPrice();
        $usdRequired = $request->amount * $xrpPrice;
        $wallet = Auth::user()->wallet;

        // Check if user has enough USD to cover the XRP extraction
        if ($wallet->available < $usdRequired) {
            return back()->withErrors(['amount' => "Insufficient USD funds. You need $" . number_format($usdRequired, 2) . " for this XRP withdrawal."]);
        }

        $transaction = Transaction::create([
            'tx_id' => (string) Str::uuid(),
            'user_id' => Auth::id(),
            'tx_type' => 'withdrawal',
            'amount' => $request->amount, // XRP amount
            'currency' => 'XRP',
            'status' => 'processing',
            'external_ref' => $request->address,
            'usd_value' => $usdRequired, // Store exact USD deducted
        ]);

        // Deduct USD immediately
        $wallet->available = (float) $wallet->available - (float) $usdRequired;
        $wallet->save();

        try {
            \Illuminate\Support\Facades\Mail::to(Auth::user())->send(new \App\Mail\WithdrawalReceived(Auth::user(), $transaction));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send withdrawal received email: ' . $e->getMessage());
        }

        // Notify Admin
        try {
            $adminEmail = env('ADMIN_EMAIL', 'admin@nhliceshares.com');
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminNotification(
                "Withdrawal requested: " . Auth::user()->email . " — {$request->amount} XRP",
                "Body: Process payout, attach on-chain tx, set status."
            ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to notify admin of withdrawal: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('status', "Withdrawal of {$request->amount} XRP requested ($" . number_format($usdRequired, 2) . ").");
    }
}
