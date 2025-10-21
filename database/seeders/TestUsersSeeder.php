<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test users for collaboration testing
        $testUsers = [
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'user',
                'bio' => 'Travel enthusiast and adventure seeker. Love exploring new places and cultures.',
                'location' => 'New York, USA',
                'phone' => '+1-555-0101',
                'date_of_birth' => '1990-05-15',
            ],
            [
                'name' => 'Bob Smith',
                'email' => 'bob@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'user',
                'bio' => 'Photographer and travel blogger. Always looking for the perfect shot.',
                'location' => 'London, UK',
                'phone' => '+44-20-7946-0958',
                'date_of_birth' => '1988-12-03',
            ],
            [
                'name' => 'Carol Davis',
                'email' => 'carol@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'user',
                'bio' => 'Food lover and cultural explorer. Passionate about trying local cuisines.',
                'location' => 'Tokyo, Japan',
                'phone' => '+81-3-1234-5678',
                'date_of_birth' => '1992-08-22',
            ],
        ];

        foreach ($testUsers as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }

        $this->command->info('Test users created successfully!');
        $this->command->info('Test user credentials:');
        $this->command->info('1. Alice Johnson - alice@example.com / password');
        $this->command->info('2. Bob Smith - bob@example.com / password');
        $this->command->info('3. Carol Davis - carol@example.com / password');
    }
}
