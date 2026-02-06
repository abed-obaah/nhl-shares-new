<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetCategory;

class ValueTrackerController extends Controller
{
    public function index()
    {
        $categories = AssetCategory::with([
            'assets' => function ($query) {
                $query->take(1);
            }
        ])->get();

        // Mock Chart Data
        $labels = ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'];
        $datasets = [];

        $colors = ['#00bcd4', '#ff4081', '#4caf50', '#ff9800', '#9c27b0'];
        $i = 0;

        foreach ($categories as $cat) {
            // Simulate trend based on category type
            $data = [];
            $base = 10000;
            if ($cat->code === 'PRIME')
                $base = 15000;
            if ($cat->code === 'VIRAL')
                $base = 8000;

            $currentInfo = $base;
            for ($j = 0; $j < 6; $j++) {
                $change = rand(-5, 15); // Generally trending up
                $currentInfo = $currentInfo * (1 + ($change / 100));
                $data[] = round($currentInfo, 2);
            }

            $datasets[] = [
                'label' => $cat->name,
                'data' => $data,
                'borderColor' => $colors[$i % count($colors)],
                'backgroundColor' => $colors[$i % count($colors)] . '20', // transparent
                'tension' => 0.4,
                'fill' => false
            ];
            $i++;
        }

        return view('tracker', compact('labels', 'datasets', 'categories'));
    }
}
