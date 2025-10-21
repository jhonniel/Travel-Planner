<?php

namespace App\Http\Controllers;

use App\Models\CreditTransaction;
use App\Models\Wallet;
use App\Helpers\UserDebtHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wallet = $user->getOrCreateWallet();

        $transactions = $wallet->transactions()
            ->with('approver')
            ->latest()
            ->paginate(10);

        // Get user's debt information
        $debtSummary = UserDebtHelper::getUserDebtSummary($user);

        return view('wallet.index', compact('wallet', 'transactions', 'debtSummary'));
    }

    public function topUp(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000',
            'description' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $wallet = $user->getOrCreateWallet();

        try {
            DB::beginTransaction();

            $transaction = $wallet->requestTopUp(
                $request->amount,
                $request->description
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Top-up request submitted successfully. Please wait for admin approval.',
                'transaction' => [
                    'id' => $transaction->id,
                    'reference_number' => $transaction->reference_number,
                    'amount' => $transaction->formatted_amount,
                    'status' => $transaction->status,
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit top-up request: ' . $e->getMessage()
            ], 500);
        }
    }

    public function transactionHistory(Request $request)
    {
        $user = Auth::user();
        $wallet = $user->getOrCreateWallet();

        $query = $wallet->transactions()->with('approver');

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(15);

        if ($request->ajax()) {
            return response()->json([
                'transactions' => $transactions->items(),
                'pagination' => [
                    'current_page' => $transactions->currentPage(),
                    'last_page' => $transactions->lastPage(),
                    'per_page' => $transactions->perPage(),
                    'total' => $transactions->total(),
                ]
            ]);
        }

        return view('wallet.history', compact('wallet', 'transactions'));
    }

    public function showTransaction(CreditTransaction $transaction)
    {
        // Ensure user can only view their own transactions
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to transaction');
        }

        return view('wallet.transaction-details', compact('transaction'));
    }

    public function getWalletStats()
    {
        $user = Auth::user();
        $wallet = $user->getOrCreateWallet();

        $stats = [
            'current_balance' => $wallet->formatted_balance,
            'total_topups' => $wallet->transactions()->where('type', 'topup')->where('status', 'approved')->sum('amount'),
            'total_expenses' => abs($wallet->transactions()->where('type', 'expense')->where('status', 'completed')->sum('amount')),
            'pending_requests' => $wallet->transactions()->where('status', 'pending')->count(),
            'this_month_topups' => $wallet->transactions()
                ->where('type', 'topup')
                ->where('status', 'approved')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
        ];

        return response()->json($stats);
    }

    public function getDebtSummary()
    {
        $user = Auth::user();
        $debtSummary = UserDebtHelper::getUserDebtSummary($user);

        return response()->json($debtSummary);
    }
}
