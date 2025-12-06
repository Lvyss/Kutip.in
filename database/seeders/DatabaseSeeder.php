<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        User::create([
            'username' => 'superadmin',
            'email' => 'eka@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'super_admin',
            'bio' => 'Super Administrator Kutipin',
        ]);

        // Create sample admin
        User::create([
            'username' => 'admin',
            'email' => 'nanda@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'bio' => 'Administrator Kutipin',
        ]);

        // Create sample user
        User::create([
            'username' => 'user',
            'email' => 'dhimas@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'user',
            'bio' => 'Regular user',
        ]);
    }
}