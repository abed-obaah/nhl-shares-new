<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\AdminUser;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        AdminUser::create([
            'admin_user_id' => (string) Str::uuid(),
            'email' => 'admin@iceshares.nhl.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);

        // Compliance Officer
        AdminUser::create([
            'admin_user_id' => (string) Str::uuid(),
            'email' => 'compliance@iceshares.nhl.com',
            'password' => Hash::make('password'),
            'role' => 'compliance',
        ]);

        // Operations Manager
        AdminUser::create([
            'admin_user_id' => (string) Str::uuid(),
            'email' => 'ops@iceshares.nhl.com',
            'password' => Hash::make('password'),
            'role' => 'ops',
        ]);
    }
}
