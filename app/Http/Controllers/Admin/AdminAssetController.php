<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\AssetCategory;
use Illuminate\Support\Str;

class AdminAssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with('category')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.assets.index', compact('assets'));
    }

    public function create()
    {
        $categories = AssetCategory::where('is_active', true)->get();
        return view('admin.assets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:asset_categories,category_id',
            'name' => 'required|string|max:255',
            'season' => 'required|string|max:50',
            'game_date' => 'required|date',
            'initial_price' => 'required|numeric|min:0.01',
            'total_shares' => 'required|integer|min:1',
        ]);

        Asset::create([
            'asset_id' => (string) Str::uuid(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'season' => $request->season,
            'game_date' => $request->game_date,
            'initial_price' => $request->initial_price,
            'total_shares' => $request->total_shares,
            'shares_available' => $request->total_shares,
            'status' => 'listed', // Default status for new IPOs, or could be 'scheduled'
        ]);

        return redirect()->route('admin.assets.index')->with('success', 'Asset created successfully (IPO Listed).');
    }
}
