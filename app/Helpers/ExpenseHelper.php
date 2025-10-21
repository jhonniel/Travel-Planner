<?php

namespace App\Helpers;

use App\Models\Expense;
use App\Models\ExpenseShare;
use App\Models\User;

class ExpenseHelper
{
    /**
     * Calculate expense shares based on split type
     */
    public static function computeExpenseShares(Expense $expense, array $participants = [])
    {
        $amount = $expense->amount;
        $shares = [];

        switch ($expense->split_type) {
            case 'equal':
                $shareAmount = $amount / count($participants);
                foreach ($participants as $userId) {
                    $shares[] = [
                        'user_id' => $userId,
                        'share_amount' => round($shareAmount, 2),
                        'paid_amount' => 0, // This will be calculated separately in BalanceHelper
                    ];
                }
                break;

            case 'per_person':
                $splitMeta = $expense->split_meta ?? [];
                foreach ($participants as $userId) {
                    $userShare = $splitMeta[$userId] ?? 0;
                    $shares[] = [
                        'user_id' => $userId,
                        'share_amount' => round($userShare, 2),
                        'paid_amount' => 0, // This will be calculated separately in BalanceHelper
                    ];
                }
                break;

            case 'custom':
                $splitMeta = $expense->split_meta ?? [];
                foreach ($participants as $userId) {
                    $userShare = $splitMeta[$userId] ?? 0;
                    $shares[] = [
                        'user_id' => $userId,
                        'share_amount' => round($userShare, 2),
                        'paid_amount' => 0, // This will be calculated separately in BalanceHelper
                    ];
                }
                break;
        }

        return $shares;
    }

    /**
     * Create expense shares for an expense
     *
     * @param Expense $expense The expense to create shares for
     * @param array $participants Array of user IDs to include in the expense
     *                           If empty, will include all travel users + payer + owner
     *                           If provided, will use exactly those participants (respects user's choice)
     * @return array Array of created shares
     */
    public static function createExpenseShares(Expense $expense, array $participants = [])
    {
        // Delete existing shares
        $expense->shares()->delete();

        // Get participants from travel if not provided
        if (empty($participants)) {
            $participants = $expense->travel->users()->pluck('users.id')->toArray();
            // If no participants provided, include payer and owner by default
            if (!in_array($expense->payer_id, $participants)) {
                $participants[] = $expense->payer_id;
            }
            if (!in_array($expense->travel->created_by, $participants)) {
                $participants[] = $expense->travel->created_by;
            }
        }
        // If participants are provided (from form), use them as-is to respect user's choice
        // This allows users to remove participants from expenses

        // Remove duplicates
        $participants = array_unique($participants);

        // Calculate shares
        $shares = self::computeExpenseShares($expense, $participants);

        // Create shares
        foreach ($shares as $share) {
            ExpenseShare::create([
                'expense_id' => $expense->id,
                'user_id' => $share['user_id'],
                'share_amount' => $share['share_amount'],
                'paid_amount' => $share['paid_amount'],
            ]);
        }

        return $shares;
    }

    /**
     * Get expense summary for a user
     */
    public static function getUserExpenseSummary($userId, $travelId = null)
    {
        $query = ExpenseShare::where('user_id', $userId);

        if ($travelId) {
            $query->whereHas('expense', function ($q) use ($travelId) {
                $q->where('travel_id', $travelId);
            });
        }

        $shares = $query->get();

        return [
            'total_owed' => $shares->sum('share_amount'),
            'total_paid' => $shares->sum('paid_amount'),
            'remaining' => $shares->sum('share_amount') - $shares->sum('paid_amount'),
            'expenses_count' => $shares->count(),
        ];
    }

    /**
     * Create expense with automatic balance calculation
     *
     * This method automatically:
     * 1. Creates the expense record
     * 2. Includes the payer in participants (they pay the full amount but also owe their share)
     * 3. Includes the travel owner in participants
     * 4. Creates expense shares for all participants
     * 5. The BalanceHelper will automatically calculate:
     *    - total_paid: Full amount of expenses the user paid for
     *    - total_owed: Sum of all their shares across all expenses
     *    - balance: total_paid - total_owed (positive = owed to them, negative = they owe)
     */
    public static function createExpenseWithBalances($travelId, $data, $participants = [])
    {
        $travel = \App\Models\Travel::findOrFail($travelId);

        // Create the expense
        $expense = \App\Models\Expense::create([
            'travel_id' => $travelId,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'type' => $data['type'],
            'category' => $data['category'] ?? 'other',
            'expense_date' => $data['expense_date'],
            'payer_id' => $data['payer_id'],
            'paid_by' => $data['payer_id'],
            'split_type' => $data['split_type'],
            'split_meta' => $data['split_meta'] ?? null,
            'notes' => $data['notes'] ?? null,
            'created_by' => $data['created_by'] ?? \Illuminate\Support\Facades\Auth::id(),
        ]);

        // Create expense shares (this automatically includes payer and owner)
        self::createExpenseShares($expense, $participants);

        return $expense;
    }

    /**
     * Get travel expense summary
     */
    public static function getTravelExpenseSummary($travelId)
    {
        $expenses = Expense::where('travel_id', $travelId)->get();
        $shares = ExpenseShare::whereHas('expense', function ($q) use ($travelId) {
            $q->where('travel_id', $travelId);
        })->get();

        return [
            'total_expenses' => $expenses->sum('amount'),
            'total_owed' => $shares->sum('share_amount'),
            'total_paid' => $shares->sum('paid_amount'),
            'remaining' => $shares->sum('share_amount') - $shares->sum('paid_amount'),
            'expenses_count' => $expenses->count(),
        ];
    }
}
