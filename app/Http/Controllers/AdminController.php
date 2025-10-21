<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use App\Models\User;
use App\Models\SystemSetting;
use App\Models\CustomCurrency;
use App\Models\Wallet;
use App\Models\CreditTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        // Admin middleware is applied in routes
    }

    public function index()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $users = User::withCount(['createdTravels', 'travels'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $travels = Travel::with(['creator', 'users'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Enhanced stats with wallet management data
        $stats = [
            'total_users' => User::count(),
            'total_travels' => Travel::count(),
            'active_travels' => Travel::where('status', 'ongoing')->count(),
            'completed_travels' => Travel::where('status', 'done')->count(),
            'total_wallets' => Wallet::count(),
            'active_wallets' => Wallet::where('is_active', true)->count(),
            'total_transactions' => CreditTransaction::count(),
            'pending_transactions' => CreditTransaction::where('status', 'pending')->count(),
            'approved_transactions' => CreditTransaction::where('status', 'approved')->count(),
            'rejected_transactions' => CreditTransaction::where('status', 'rejected')->count(),
            'total_volume' => CreditTransaction::where('status', 'approved')->sum('amount'),
            'pending_volume' => CreditTransaction::where('status', 'pending')->sum('amount'),
        ];

        // Recent wallet transactions
        $recentTransactions = CreditTransaction::with(['user', 'wallet'])
            ->latest()
            ->take(10)
            ->get();

        // Top users by wallet balance
        $topUsersByBalance = User::with('wallet')
            ->whereHas('wallet')
            ->get()
            ->sortByDesc(function ($user) {
                return $user->wallet ? $user->wallet->balance : 0;
            })
            ->take(5);

        // Monthly transaction trends (SQLite compatible)
        $monthlyTransactions = CreditTransaction::selectRaw('strftime("%Y-%m", created_at) as month, COUNT(*) as count, SUM(amount) as total')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.index', [
            'users' => $users,
            'travels' => $travels,
            'stats' => $stats,
            'recentTransactions' => $recentTransactions,
            'topUsersByBalance' => $topUsersByBalance,
            'monthlyTransactions' => $monthlyTransactions,
        ]);
    }

    public function users()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $users = User::withCount(['createdTravels', 'travels'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.users', [
            'users' => $users,
        ]);
    }

    public function travels()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $travels = Travel::with(['creator', 'users'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.travels', [
            'travels' => $travels,
        ]);
    }

    public function updateUserRole(Request $request, User $user)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'User role updated successfully.');
    }

    public function deleteUser(User $user)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        // Prevent deleting the last admin
        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Cannot delete the last admin user.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    public function deleteTravel(Travel $travel)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $travel->delete();

        return back()->with('success', 'Travel deleted successfully.');
    }

    /**
     * Show currency settings page
     */
    public function currencySettings()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $currentCurrency = SystemSetting::getDefaultCurrency();
        $availableCurrencies = \App\Helpers\CurrencyHelper::getAvailableCurrencies();
        $customCurrencies = CustomCurrency::orderBy('code')->get();
        $supportedLocales = \App\Helpers\CurrencyHelper::getSupportedLocales();

        return view('admin.currency-settings', [
            'currentCurrency' => $currentCurrency,
            'availableCurrencies' => $availableCurrencies,
            'customCurrencies' => $customCurrencies,
            'supportedLocales' => $supportedLocales,
        ]);
    }

    /**
     * Update currency settings
     */
    public function updateCurrencySettings(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $request->validate([
            'default_currency' => 'required|string|max:3',
        ]);

        // Validate that the currency exists (built-in or custom)
        $availableCurrencies = \App\Helpers\CurrencyHelper::getAvailableCurrencies();
        if (!array_key_exists($request->default_currency, $availableCurrencies)) {
            return back()->withErrors(['default_currency' => 'The selected currency is not available.']);
        }

        SystemSetting::setDefaultCurrency($request->default_currency);

        return back()->with('success', 'Currency settings updated successfully!');
    }

    /**
     * Store a new custom currency
     */
    public function storeCustomCurrency(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $request->validate([
            'code' => 'required|string|size:3|unique:custom_currencies,code',
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
            'locale' => 'nullable|string|max:10',
            'decimal_places' => 'required|integer|min:0|max:4',
            'description' => 'nullable|string',
        ]);

        CustomCurrency::create($request->all());

        return back()->with('success', 'Custom currency added successfully!');
    }

    /**
     * Update a custom currency
     */
    public function updateCustomCurrency(Request $request, CustomCurrency $customCurrency)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $request->validate([
            'code' => 'required|string|size:3|unique:custom_currencies,code,' . $customCurrency->id,
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
            'locale' => 'nullable|string|max:10',
            'decimal_places' => 'required|integer|min:0|max:4',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $customCurrency->update($request->all());

        return back()->with('success', 'Custom currency updated successfully!');
    }

    /**
     * Delete a custom currency
     */
    public function deleteCustomCurrency(CustomCurrency $customCurrency)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $customCurrency->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Custom currency deleted successfully!']);
        }

        return back()->with('success', 'Custom currency deleted successfully!');
    }

    /**
     * Toggle custom currency active status
     */
    public function toggleCustomCurrency(CustomCurrency $customCurrency)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        $customCurrency->update(['is_active' => !$customCurrency->is_active]);

        $status = $customCurrency->is_active ? 'activated' : 'deactivated';

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => "Custom currency {$status} successfully!"]);
        }

        return back()->with('success', "Custom currency {$status} successfully!");
    }
}
