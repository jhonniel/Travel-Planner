<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lent;
use App\Models\User;

class LoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some users to create loans between
        $users = User::where('role', 'user')->take(3)->get();

        if ($users->count() >= 2) {
            // Create a lent amount from user 1 to user 2
            Lent::create([
                'lender_id' => $users[0]->id,
                'borrower_id' => $users[1]->id,
                'amount' => 500.00,
                'currency' => 'PHP',
                'description' => 'Emergency fund for medical expenses',
                'purpose' => 'emergency',
                'loan_date' => now()->subDays(30),
                'due_date' => now()->addDays(30),
                'status' => 'active',
                'paid_amount' => 100.00,
                'notes' => 'To be paid back in monthly installments',
            ]);

            // Create another lent amount from user 2 to user 1
            Lent::create([
                'lender_id' => $users[1]->id,
                'borrower_id' => $users[0]->id,
                'amount' => 200.00,
                'currency' => 'PHP',
                'description' => 'Travel expenses for weekend trip',
                'purpose' => 'travel',
                'loan_date' => now()->subDays(15),
                'due_date' => now()->addDays(15),
                'status' => 'active',
                'paid_amount' => 0.00,
                'notes' => 'Quick loan for travel expenses',
            ]);

            // Create a paid lent amount
            if ($users->count() >= 3) {
                Lent::create([
                    'lender_id' => $users[0]->id,
                    'borrower_id' => $users[2]->id,
                    'amount' => 150.00,
                    'currency' => 'PHP',
                    'description' => 'Business startup loan',
                    'purpose' => 'business',
                    'loan_date' => now()->subDays(60),
                    'due_date' => now()->subDays(30),
                    'status' => 'paid',
                    'paid_amount' => 150.00,
                    'notes' => 'Successfully paid back in full',
                ]);
            }
        }
    }
}
