<?php

namespace App\Helpers;

use App\Models\Travel;
use App\Models\User;
use App\Models\Expense;
use App\Models\ExpenseShare;

class BalanceHelper
{
    /**
     * Calculate balances for all users in a travel
     *
     * Balance Logic:
     * - total_paid: Full amount of expenses the user paid for (payer_id)
     * - total_owed: Sum of all their shares across all expenses (from expense_shares)
     * - balance: total_paid - total_owed
     *   * Positive balance = money owed to them (they paid more than their share)
     *   * Negative balance = they owe money (they paid less than their share)
     *   * Zero balance = all settled (they paid exactly their share)
     *
     * Example:
     * - User A pays $100 for dinner, their share is $25
     * - User A gets +$100 in total_paid, +$25 in total_owed
     * - User A's balance = $100 - $25 = +$75 (they are owed $75)
     *
     * - User B doesn't pay for dinner, their share is $25
     * - User B gets +$0 in total_paid, +$25 in total_owed
     * - User B's balance = $0 - $25 = -$25 (they owe $25)
     */
    public static function calculateTravelBalances(Travel $travel)
    {
        $users = $travel->users;
        $balances = [];

        // Get system default currency
        $systemCurrency = \App\Models\SystemSetting::getDefaultCurrency();

        // Initialize balances for all users
        foreach ($users as $user) {
            $balances[$user->id] = [
                'user' => $user,
                'total_paid' => 0,
                'total_owed' => 0,
                'balance' => 0, // positive = money owed to them, negative = they owe money
                'currency' => $systemCurrency
            ];
        }

        // Add the travel owner (if not already in users)
        if (!isset($balances[$travel->created_by])) {
            $balances[$travel->created_by] = [
                'user' => $travel->creator,
                'total_paid' => 0,
                'total_owed' => 0,
                'balance' => 0,
                'currency' => $systemCurrency
            ];
        }

        // Get all expenses for this travel
        $expenses = $travel->expenses()->with(['shares', 'payer'])->get();

        foreach ($expenses as $expense) {
            $payerId = $expense->payer_id;
            $expenseAmount = $expense->amount;

            // Add to payer's total_paid
            if (isset($balances[$payerId])) {
                $balances[$payerId]['total_paid'] += $expenseAmount;
            }

            // Calculate shares for this expense
            $shares = $expense->shares;
            foreach ($shares as $share) {
                $userId = $share->user_id;
                $shareAmount = $share->share_amount;

                if (isset($balances[$userId])) {
                    $balances[$userId]['total_owed'] += $shareAmount;
                }
            }
        }

        // Calculate final balance for each user
        foreach ($balances as $userId => &$balance) {
            $balance['balance'] = $balance['total_paid'] - $balance['total_owed'];
        }

        return $balances;
    }

    /**
     * Get balance for a specific user in a travel
     */
    public static function getUserBalance(Travel $travel, User $user)
    {
        $balances = self::calculateTravelBalances($travel);

        if (isset($balances[$user->id])) {
            return $balances[$user->id];
        }

        return null;
    }

    /**
     * Get simplified balance summary for a user
     */
    public static function getUserBalanceSummary(Travel $travel, User $user)
    {
        $balance = self::getUserBalance($travel, $user);

        if (!$balance) {
            return null;
        }

        $balanceAmount = $balance['balance'];
        $currency = $balance['currency'];

        if ($balanceAmount > 0) {
            return [
                'status' => 'owed',
                'amount' => $balanceAmount,
                'currency' => $currency,
                'total_paid' => $balance['total_paid'],
                'total_owed' => $balance['total_owed'],
                'message' => 'You are owed ' . \App\Helpers\CurrencyHelper::format($balanceAmount, $currency)
            ];
        } elseif ($balanceAmount < 0) {
            return [
                'status' => 'owes',
                'amount' => abs($balanceAmount),
                'currency' => $currency,
                'total_paid' => $balance['total_paid'],
                'total_owed' => $balance['total_owed'],
                'message' => 'You owe ' . \App\Helpers\CurrencyHelper::format(abs($balanceAmount), $currency)
            ];
        } else {
            return [
                'status' => 'settled',
                'amount' => 0,
                'currency' => $currency,
                'total_paid' => $balance['total_paid'],
                'total_owed' => $balance['total_owed'],
                'message' => 'You are all settled up!'
            ];
        }
    }

    /**
     * Get expense summary for a travel
     */
    public static function getExpenseSummary(Travel $travel)
    {
        $expenses = $travel->expenses;
        $totalExpenses = $expenses->sum('amount');
        $systemCurrency = \App\Models\SystemSetting::getDefaultCurrency();

        return [
            'total_expenses' => $totalExpenses,
            'currency' => $systemCurrency,
            'formatted_total' => \App\Helpers\CurrencyHelper::format($totalExpenses, $systemCurrency),
            'expense_count' => $expenses->count()
        ];
    }
}
