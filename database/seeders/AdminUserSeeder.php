<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@travelplanner.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('admin');

        // Create a sample regular user
        $user = User::firstOrCreate(
            ['email' => 'user@travelplanner.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
                'phone' => '+1234567890',
                'location' => 'New York, USA',
                'bio' => 'Travel enthusiast and adventure seeker!',
            ]
        );

        $user->assignRole('user');
    }
}
