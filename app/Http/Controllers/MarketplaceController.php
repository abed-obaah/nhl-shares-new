<?php

namespace App\Http\Controllers;

use App\Models\AssetCategory;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function index()
    {
        $categories = AssetCategory::with([
            'assets' => function ($query) {
                $query->where('status', 'listed')->take(3); // Show 3 examples per category
            }
        ])->where('is_active', true)->get();

        return view('marketplace', compact('categories'));
    }
}
