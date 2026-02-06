<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Asset;
use App\Models\Order;
use App\Models\Position;
use App\Models\Transaction;
use App\Models\Wallet;

class OrderController extends Controller
{
    public function showBuy(Asset $asset)
    {
        return view('market.buy', compact('asset'));
    }

    public function buy(Request $request, Asset $asset)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = $request->quantity;
        $totalCost = $asset->initial_price * $quantity; // Using initial_price as current price for MVP

        $user = Auth::user();
        $wallet = $user->wallet;

        if ($wallet->available < $totalCost) {
            return back()->withErrors(['amount' => 'Insufficient funds.']);
        }

        if ($asset->shares_available < $quantity) {
            return back()->withErrors(['quantity' => 'Not enough shares available.']);
        }

        // Initialize these to capture them from inside the transaction closure
        $transaction = null;
        $order = null;

        DB::transaction(function () use ($user, $wallet, $asset, $quantity, $totalCost, &$transaction, &$order) {
            // Deduct funds
            $wallet->available -= $totalCost;
            $wallet->invested += $totalCost;
            $wallet->save();

            // Create Order (Filled immediately for Primary Market)
            $order = Order::create([
                'order_id' => (string) Str::uuid(),
                'user_id' => $user->user_id,
                'asset_id' => $asset->asset_id,
                'side' => 'buy',
                'quantity' => $quantity,
                'limit_price' => $asset->initial_price,
                'status' => 'filled',
                'filled_quantity' => $quantity,
            ]);

            // Update Asset
            $asset->shares_available -= $quantity;
            $asset->save();

            // Create/Update Position
            $position = Position::where('user_id', $user->user_id)->where('asset_id', $asset->asset_id)->first();
            if ($position) {
                // Avg cost calculation simplified
                $totalValueOld = $position->quantity * $position->cost_basis;
                $position->quantity += $quantity;
                $position->cost_basis = ($totalValueOld + $totalCost) / $position->quantity;
                $position->save();
            } else {
                Position::create([
                    'position_id' => (string) Str::uuid(),
                    'user_id' => $user->user_id,
                    'asset_id' => $asset->asset_id,
                    'quantity' => $quantity,
                    'cost_basis' => $asset->initial_price,
                ]);
            }

            // Transaction Record
            $transaction = Transaction::create([
                'tx_id' => (string) Str::uuid(),
                'user_id' => $user->user_id,
                'tx_type' => 'buy',
                'amount' => $totalCost,
                'currency' => 'USD', // or XRP equivalent
                'status' => 'completed',
                'related_order_id' => $order->order_id,
            ]);
        });

        try {
            if ($transaction && $order) {
                \Illuminate\Support\Facades\Mail::to($user)->send(new \App\Mail\PurchaseConfirmed($user, $transaction, $order));
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send purchase confirmation email: ' . $e->getMessage());
        }

        // Notify Admin
        try {
            $adminEmail = env('ADMIN_EMAIL', 'admin@nhliceshares.com');
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminNotification(
                "Purchase — {$user->email} — {$asset->name}",
                "Qty {$quantity} @ {$asset->initial_price}, Order " . ($order->order_id ?? 'N/A') . "."
            ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to notify admin of purchase: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('status', 'Shares purchased successfully!');
    }

    public function showSell(Position $position)
    {
        if ($position->user_id !== Auth::id()) {
            abort(403);
        }

        $pendingQuantity = \App\Models\Order::where('user_id', Auth::id())
            ->where('asset_id', $position->asset_id)
            ->where('side', 'sell')
            ->where('status', 'pending_approval')
            ->sum('quantity');

        $availableQuantity = $position->quantity - $pendingQuantity;

        return view('market.sell', compact('position', 'availableQuantity', 'pendingQuantity'));
    }

    public function sell(Request $request, Position $position)
    {
        if ($position->user_id !== Auth::id()) {
            abort(403);
        }

        $pending = \App\Models\Order::where('user_id', Auth::id())
            ->where('asset_id', $position->asset_id)
            ->where('side', 'sell')
            ->where('status', 'pending_approval')
            ->sum('quantity');

        $available = $position->quantity - $pending;

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $available,
        ]);

        // Sell logic: Create pending order wait for admin
        $order = Order::create([
            'order_id' => (string) Str::uuid(),
            'user_id' => Auth::id(),
            'asset_id' => $position->asset_id,
            'side' => 'sell',
            'quantity' => $request->quantity,
            'limit_price' => null, // Market/Admin decided
            'status' => 'pending_approval',
            'cost_basis' => $position->cost_basis, // Snapshot cost basis for profit calculation
        ]);

        // Logic updated: Shares remain in portfolio as 'pending' until admin approval.
        // Prevent double sell via validation.

        try {
            \Illuminate\Support\Facades\Mail::to(Auth::user())->send(new \App\Mail\SaleConfirmed(Auth::user(), $order));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send sale confirmation email: ' . $e->getMessage());
        }

        // Notify Admin
        try {
            $adminEmail = env('ADMIN_EMAIL', 'admin@nhliceshares.com');
            $asset = \App\Models\Asset::find($order->asset_id);
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminNotification(
                "Sale — " . Auth::user()->email . " — " . ($asset->name ?? 'Asset'),
                "Qty {$order->quantity}, Proceeds Pending Admin Approval, Order {$order->order_id}. Approve to release funds."
            ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to notify admin of sale: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('status', 'Sell order submitted for approval.');
    }
}
