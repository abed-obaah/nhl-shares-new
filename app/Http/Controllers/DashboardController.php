<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Position;
use App\Models\Wallet;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        $positions = $user->positions()->with('asset.category')->get();

        // Calculate Portfolio Value (Mock calculation: current price = initial price * random factor or fixed for now)
        // In real app, fetch from pricing_ticks
        $portfolioValue = 0;
        foreach ($positions as $pos) {
            // Mock: Assume price increased by 10% for demo
            $currentPrice = $pos->asset->initial_price * 1.10;
            $portfolioValue += $currentPrice * $pos->quantity;
        }

        return view('dashboard', compact('user', 'wallet', 'positions', 'portfolioValue'));
    }
}
