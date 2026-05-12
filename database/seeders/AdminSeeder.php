<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create built-in admin account
        User::firstOrCreate(
            ['email' => 'admin@waterwatch.local'],
            [
                'name' => 'Administrator',
                'first_name' => 'Admin',
                'last_name' => 'Account',
                'password' => 'admin123', // Change this after first login
                'role' => 'admin',
                'barangay' => 'Maasin',
            ]
        );
    }
}
