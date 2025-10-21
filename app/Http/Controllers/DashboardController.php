<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Travel;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get user's travels (both owned and collaborated)
        $ownedTravels = $user->createdTravels;
        $collaborativeTravels = $user->travels()->wherePivot('accepted', true)->get();
        $userTravels = $ownedTravels->merge($collaborativeTravels)->unique('id');

        // Get recent travels
        $recentTravels = $userTravels->sortByDesc('created_at')->take(5);

        // Get upcoming travels
        $upcomingTravels = $userTravels->where('start_date', '>=', now())->sortBy('start_date')->take(5);

        // Get ongoing travels
        $ongoingTravels = $userTravels->where('status', 'ongoing');

        // Get total expenses for user's travels
        $totalExpenses = Expense::whereIn('travel_id', $userTravels->pluck('id'))->sum('amount');

        // Get budget vs expenses for each travel
        $budgetData = $userTravels->map(function ($travel) {
            $expenses = $travel->expenses()->sum('amount');
            return [
                'travel' => $travel,
                'budget' => $travel->budget ?? 0,
                'expenses' => $expenses,
                'remaining' => ($travel->budget ?? 0) - $expenses,
            ];
        });

        return view('dashboard', compact(
            'user',
            'userTravels',
            'recentTravels',
            'upcomingTravels',
            'ongoingTravels',
            'totalExpenses',
            'budgetData'
        ));
    }
}
