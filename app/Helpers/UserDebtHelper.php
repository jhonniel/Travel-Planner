<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\Travel;
use App\Models\ExpenseShare;
use App\Models\Lent;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;

class UserDebtHelper
{
    /**
     * Get total debt for a user across all travels and loans
     */
    public static function getUserTotalDebt(User $user): float
    {
        $totalDebt = 0;

        // Get all travels where user is a member
        $travels = $user->travels()->get();

        foreach ($travels as $travel) {
            $debt = self::getUserDebtForTravel($user, $travel);
            $totalDebt += $debt;
        }

        // Add loan debts
        $loanDebt = $user->getTotalDebtAmount();
        $totalDebt += $loanDebt;

        return $totalDebt;
    }

    /**
     * Get debt breakdown by travel and loans for a user
     */
    public static function getUserDebtBreakdown(User $user): array
    {
        $breakdown = [];

        // Get all travels where user is a member
        $travels = $user->travels()->get();

        foreach ($travels as $travel) {
            $debt = self::getUserDebtForTravel($user, $travel);

            if ($debt > 0) {
                $breakdown[] = [
                    'type' => 'travel',
                    'travel' => $travel,
                    'debt' => $debt,
                    'formatted_debt' => CurrencyHelper::format($debt),
                    'currency' => $travel->currency ?? SystemSetting::getDefaultCurrency(),
                ];
            }
        }

        // Add lent debts
        $lents = $user->lentsBorrowed()->where('status', 'active')->get();
        foreach ($lents as $lent) {
            $remainingAmount = $lent->amount - $lent->paid_amount;
            if ($remainingAmount > 0) {
                $breakdown[] = [
                    'type' => 'lent',
                    'lent' => $lent,
                    'debt' => $remainingAmount,
                    'formatted_debt' => CurrencyHelper::format($remainingAmount, $lent->currency),
                    'currency' => $lent->currency,
                ];
            }
        }

        // Sort by debt amount (highest first)
        usort($breakdown, function($a, $b) {
            return $b['debt'] <=> $a['debt'];
        });

        return $breakdown;
    }

    /**
     * Get user's debt for a specific travel
     */
    public static function getUserDebtForTravel(User $user, Travel $travel): float
    {
        // Get all expense shares for this user in this travel
        $expenseShares = ExpenseShare::whereHas('expense', function($query) use ($travel) {
            $query->where('travel_id', $travel->id);
        })->where('user_id', $user->id)->get();

        $totalOwed = 0;
        $totalPaid = 0;

        foreach ($expenseShares as $share) {
            $shareAmount = $share->share_amount ?? 0;
            $paidAmount = $share->paid_amount ?? 0;

            // Add what they owe (share_amount)
            $totalOwed += $shareAmount;

            // Add what they've paid (paid_amount)
            $totalPaid += $paidAmount;
        }

        // Also check if user paid for any expenses directly
        $directPayments = $travel->expenses()->where('paid_by', $user->id)->sum('amount');
        $totalPaid += $directPayments;

        // Debt = what they owe minus what they've paid
        return max(0, $totalOwed - $totalPaid);
    }

    /**
     * Get user's debt summary with travel breakdown
     */
    public static function getUserDebtSummary(User $user): array
    {
        $breakdown = self::getUserDebtBreakdown($user);
        $totalDebt = array_sum(array_column($breakdown, 'debt'));

        return [
            'total_debt' => $totalDebt,
            'formatted_total_debt' => CurrencyHelper::format($totalDebt),
            'breakdown' => $breakdown,
            'travel_count' => count($breakdown),
        ];
    }
}
