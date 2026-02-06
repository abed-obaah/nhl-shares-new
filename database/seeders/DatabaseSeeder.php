<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AssetCategory;
use App\Models\Asset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminSeeder::class);
        /*
        User::create([
            'email' => 'admin@iceshares.nhl.com',
            'first_name' => 'Admin',
            'last_name' => 'User',
            'password' => bcrypt('password'), // Change in production
            'is_active' => true,
        ]);
        */

        // Asset Categories
        $categories = [
            [
                'code' => 'PRIME',
                'name' => 'Virtual On-Ice Logos',
                'tagline' => 'The Prime Real Estate Share',
            ],
            [
                'code' => 'DYNAMIC',
                'name' => 'Digitally Enhanced Dasherboards (DED)',
                'tagline' => 'The Dynamic Share',
            ],
            [
                'code' => 'MOMENTUM',
                'name' => 'Goal Flash Virtual Glass Overlay',
                'tagline' => 'The Momentum Share',
            ],
            [
                'code' => 'VIRAL',
                'name' => 'Official Social Media & Highlight Sponsorships',
                'tagline' => 'The Viral Share',
            ],
            [
                'code' => 'DATA',
                'name' => 'Official NHL App/Web Stat & Scoreboard Banner',
                'tagline' => 'The Data-Driven Share',
            ],
        ];

        foreach ($categories as $cat) {
            $category = AssetCategory::where('code', $cat['code'])->first();
            if (!$category) {
                $category = AssetCategory::create([
                    'category_id' => (string) Str::uuid(),
                    'code' => $cat['code'],
                    'name' => $cat['name'],
                    'tagline' => $cat['tagline'],
                    'is_active' => true,
                ]);
            }
        }

        // Seed some assets for testing
        $prime = AssetCategory::where('code', 'PRIME')->first();
        if ($prime) {
            Asset::create([
                'category_id' => $prime->category_id,
                'name' => 'Virtual On-Ice Logos - Week 8 BOS@TOR',
                'season' => '2025-2026',
                'game_date' => '2025-11-15',
                'initial_price' => 15000.00,
                'total_shares' => 1000,
                'shares_available' => 1000,
                'status' => 'listed',
            ]);
        }
    }
}
