<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@qurbaniposu.com'],
            [
                'name' => 'Admin',
                'email' => 'admin@qurbaniposu.com',
                'password' => Hash::make('admin123456'),
                'phone' => '01700000000',
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
