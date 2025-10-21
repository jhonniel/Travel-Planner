<?php

namespace App\Http\Controllers;

use App\Models\CreditTransaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminWalletController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('admin');
    // }

    public function index()
    {
        $pendingTransactions = CreditTransaction::with(['user', 'wallet'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        $recentTransactions = CreditTransaction::with(['user', 'wallet', 'approver'])
            ->latest()
            ->take(10)
            ->get();

        $stats = [
            'total_pending' => CreditTransaction::where('status', 'pending')->count(),
            'approved_today' => CreditTransaction::where('status', 'approved')
                ->whereDate('approved_at', today())
                ->count(),
            'total_users' => Wallet::where('is_active', true)->count(),
            'total_volume' => \App\Helpers\CurrencyHelper::format(CreditTransaction::where('status', 'approved')->sum('amount')),
            'rejected_today' => CreditTransaction::where('status', 'rejected')
                ->whereDate('approved_at', today())
                ->count(),
            'average_amount' => \App\Helpers\CurrencyHelper::format(CreditTransaction::where('status', 'approved')->avg('amount') ?? 0),
        ];

        return view('admin.wallet.index', compact('pendingTransactions', 'recentTransactions', 'stats'));
    }

    public function pendingRequests()
    {
        $pendingTransactions = CreditTransaction::with(['user', 'wallet'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('admin.wallet.pending', compact('pendingTransactions'));
    }

    public function approveTransaction(Request $request, CreditTransaction $transaction)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);

        if ($transaction->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Transaction is not pending for approval'
            ], 400);
        }

        try {
            DB::beginTransaction();

            $admin = Auth::user();
            $transaction->approve($admin, $request->admin_notes);

            // Create notification for user
            $transaction->user->notifications()->create([
                'title' => 'Credit Top-up Approved',
                'message' => "Your credit top-up request of {$transaction->formatted_amount} has been approved and credited to your wallet.",
                'type' => 'credit_approved',
                'read' => false,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction approved successfully',
                'transaction' => [
                    'id' => $transaction->id,
                    'status' => $transaction->status,
                    'approved_at' => $transaction->approved_at->format('M j, Y g:i A'),
                    'approved_by' => $admin->name,
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to approve transaction: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectTransaction(Request $request, CreditTransaction $transaction)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        if ($transaction->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Transaction is not pending for approval'
            ], 400);
        }

        try {
            DB::beginTransaction();

            $admin = Auth::user();
            $transaction->reject($admin, $request->admin_notes);

            // Create notification for user
            $transaction->user->notifications()->create([
                'title' => 'Credit Top-up Rejected',
                'message' => "Your credit top-up request of {$transaction->formatted_amount} has been rejected. Reason: {$request->admin_notes}",
                'type' => 'credit_rejected',
                'read' => false,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction rejected successfully',
                'transaction' => [
                    'id' => $transaction->id,
                    'status' => $transaction->status,
                    'approved_at' => $transaction->approved_at->format('M j, Y g:i A'),
                    'approved_by' => $admin->name,
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to reject transaction: ' . $e->getMessage()
            ], 500);
        }
    }

    public function transactionHistory(Request $request)
    {
        $query = CreditTransaction::with(['user', 'wallet', 'approver']);

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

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

        $transactions = $query->latest()->paginate(20);

        $users = User::where('role', 'user')->orderBy('name')->get();

        return view('admin.wallet.history', compact('transactions', 'users'));
    }

    public function userWallets()
    {
        $wallets = Wallet::with(['user'])
            ->where('is_active', true)
            ->orderBy('balance', 'desc')
            ->paginate(15);

        $stats = [
            'total_wallets' => Wallet::where('is_active', true)->count(),
            'total_balance' => Wallet::where('is_active', true)->sum('balance'),
            'average_balance' => Wallet::where('is_active', true)->avg('balance'),
            'users_with_zero_balance' => Wallet::where('is_active', true)->where('balance', 0)->count(),
        ];

        return view('admin.wallet.users', compact('wallets', 'stats'));
    }

    public function showTransaction(CreditTransaction $transaction)
    {
        $transaction->load(['user', 'wallet', 'approver']);

        return view('admin.wallet.transaction-details', compact('transaction'));
    }

    public function getStats()
    {
        $stats = [
            'total_pending' => CreditTransaction::where('status', 'pending')->count(),
            'total_approved_today' => CreditTransaction::where('status', 'approved')
                ->whereDate('approved_at', today())
                ->count(),
            'total_amount_pending' => CreditTransaction::where('status', 'pending')
                ->where('type', 'topup')
                ->sum('amount'),
            'total_users_with_wallets' => Wallet::where('is_active', true)->count(),
            'total_balance_all_users' => Wallet::where('is_active', true)->sum('balance'),
            'transactions_this_month' => CreditTransaction::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return response()->json($stats);
    }
}
