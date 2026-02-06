<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Position;

class PortfolioController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $positions = $user->positions()->with('asset.category')->get();

        // Calculate Portfolio Value (Mock calculation shared with Dashboard)
        $portfolioValue = 0;
        foreach ($positions as $pos) {
            $currentPrice = $pos->asset->initial_price * 1.10; // Mock +10%
            $portfolioValue += $currentPrice * $pos->quantity;
        }

        return view('portfolio.index', compact('user', 'positions', 'portfolioValue'));
    }
}
