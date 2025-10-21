<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create wallets for all existing users who don't have one
        $users = User::whereDoesntHave('wallet')->get();

        foreach ($users as $user) {
            Wallet::create([
                'user_id' => $user->id,
                'balance' => 0.00,
                'currency' => 'PHP',
                'is_active' => true,
            ]);
        }

        $this->command->info('Created wallets for ' . $users->count() . ' users.');
    }
}
