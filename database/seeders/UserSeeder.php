<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Administrator Account
        User::updateOrCreate(
            ['email' => 'admin@krishnahealthmix.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin1234'),
                'role' => 'admin',
            ]
        );

        // Test User Account
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular Customer',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}
