<?php

namespace App\Http\Controllers;

use App\Models\Lent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get lents where user is the lender
        $lentsLent = $user->lentsLent()
                          ->with('borrower')
                          ->orderBy('created_at', 'desc')
                          ->get();

        // Get lents where user is the borrower
        $lentsBorrowed = $user->lentsBorrowed()
                             ->with('lender')
                             ->orderBy('created_at', 'desc')
                             ->get();

        // Calculate totals
        $totalLent = $user->getTotalLentAmount();
        $totalBorrowed = $user->getTotalBorrowedAmount();
        $totalDebt = $user->getTotalDebtAmount();
        $totalToReceive = $user->getTotalToReceiveAmount();

        // Get overdue lents
        $overdueLents = Lent::where('borrower_id', $user->id)
                           ->overdue()
                           ->with('lender')
                           ->get();

        return view('lending.index', compact(
            'lentsLent',
            'lentsBorrowed',
            'totalLent',
            'totalBorrowed',
            'totalDebt',
            'totalToReceive',
            'overdueLents'
        ));
    }

    public function create()
    {
        $users = User::where('id', '!=', Auth::id())
                    ->where('role', '!=', 'admin')
                    ->orderBy('name')
                    ->get();

        return view('lending.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrower_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'description' => 'nullable|string|max:1000',
            'purpose' => 'nullable|string|max:255',
            'loan_date' => 'required|date',
            'due_date' => 'nullable|date|after:loan_date',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Prevent lending to yourself
        if ($request->borrower_id == Auth::id()) {
            return back()->withErrors(['borrower_id' => 'You cannot lend money to yourself.']);
        }

        $lent = Lent::create([
            'lender_id' => Auth::id(),
            'borrower_id' => $request->borrower_id,
            'amount' => $request->amount,
            'currency' => $request->currency,
            'description' => $request->description,
            'purpose' => $request->purpose,
            'loan_date' => $request->loan_date,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
            'status' => 'active',
        ]);

        return redirect()->route('lending.index')->with('success', 'Lent amount recorded successfully!');
    }

    public function show(Lent $lent)
    {
        // Check if user is involved in this lent amount
        if ($lent->lender_id !== Auth::id() && $lent->borrower_id !== Auth::id()) {
            abort(403, 'You are not authorized to view this lent amount.');
        }

        $lent->load(['lender', 'borrower']);

        return view('lending.show', compact('lent'));
    }

    public function edit(Lent $lent)
    {
        // Only the lender can edit the lent amount
        if ($lent->lender_id !== Auth::id()) {
            abort(403, 'Only the lender can edit this lent amount.');
        }

        $users = User::where('id', '!=', Auth::id())
                    ->where('role', '!=', 'admin')
                    ->orderBy('name')
                    ->get();

        return view('lending.edit', compact('lent', 'users'));
    }

    public function update(Request $request, Lent $lent)
    {
        // Only the lender can update the lent amount
        if ($lent->lender_id !== Auth::id()) {
            abort(403, 'Only the lender can update this lent amount.');
        }

        $request->validate([
            'borrower_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'description' => 'nullable|string|max:1000',
            'purpose' => 'nullable|string|max:255',
            'loan_date' => 'required|date',
            'due_date' => 'nullable|date|after:loan_date',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Prevent lending to yourself
        if ($request->borrower_id == Auth::id()) {
            return back()->withErrors(['borrower_id' => 'You cannot lend money to yourself.']);
        }

        $lent->update($request->all());

        return redirect()->route('lending.show', $lent)->with('success', 'Lent amount updated successfully!');
    }

    public function destroy(Lent $lent)
    {
        // Only the lender can delete the lent amount
        if ($lent->lender_id !== Auth::id()) {
            abort(403, 'Only the lender can delete this lent amount.');
        }

        $lent->delete();

        return redirect()->route('lending.index')->with('success', 'Lent amount deleted successfully!');
    }

    public function addPayment(Request $request, Lent $lent)
    {
        // Check if user is involved in this lent amount
        if ($lent->lender_id !== Auth::id() && $lent->borrower_id !== Auth::id()) {
            abort(403, 'You are not authorized to add payments to this lent amount.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $lent->remaining_amount,
            'notes' => 'nullable|string|max:500',
        ]);

        // If the borrower is adding the payment, it goes to pending
        if ($lent->borrower_id === Auth::id()) {
            $lent->recordPendingPayment($request->amount, $request->notes);

            // Notify the lender
            $lent->lender->notifications()->create([
                'type' => 'payment_pending',
                'title' => 'Payment Pending Confirmation',
                'message' => Auth::user()->name . ' recorded a payment of ' . \App\Helpers\CurrencyHelper::format($request->amount, $lent->currency) . ' for "' . $lent->description . '". Please confirm this payment.',
                'data' => [
                    'lent_id' => $lent->id,
                    'borrower_id' => Auth::id(),
                    'amount' => $request->amount,
                    'notes' => $request->notes,
                ],
            ]);

            return back()->with('success', 'Payment recorded and sent for confirmation! The lender will be notified to confirm your payment.');
        } else {
            // If the lender is adding the payment, it's automatically confirmed
            $lent->addPayment($request->amount, $request->notes);
            return back()->with('success', 'Payment recorded successfully!');
        }
    }

    public function markAsPaid(Lent $lent)
    {
        // Only the lender can mark as paid
        if ($lent->lender_id !== Auth::id()) {
            abort(403, 'Only the lender can mark this lent amount as paid.');
        }

        $lent->update([
            'status' => 'paid',
            'paid_amount' => $lent->amount,
        ]);

        return back()->with('success', 'Lent amount marked as paid!');
    }

    public function cancel(Lent $lent)
    {
        // Only the lender can cancel the lent amount
        if ($lent->lender_id !== Auth::id()) {
            abort(403, 'Only the lender can cancel this lent amount.');
        }

        $lent->update(['status' => 'cancelled']);

        return back()->with('success', 'Lent amount cancelled!');
    }

    public function confirmPayment(Lent $lent)
    {
        // Only the lender can confirm payments
        if ($lent->lender_id !== Auth::id()) {
            abort(403, 'Only the lender can confirm payments.');
        }

        if (!$lent->has_pending_payment) {
            return back()->with('error', 'No pending payment to confirm.');
        }

        $lent->confirmPendingPayment();

        // Notify the borrower
        $lent->borrower->notifications()->create([
            'type' => 'payment_confirmed',
            'title' => 'Payment Confirmed',
            'message' => Auth::user()->name . ' confirmed your payment of ' . $lent->formatted_pending_payment_amount . ' for "' . $lent->description . '".',
            'data' => [
                'lent_id' => $lent->id,
                'lender_id' => Auth::id(),
                'amount' => $lent->pending_payment_amount,
            ],
        ]);

        return back()->with('success', 'Payment confirmed successfully!');
    }

    public function rejectPayment(Lent $lent)
    {
        // Only the lender can reject payments
        if ($lent->lender_id !== Auth::id()) {
            abort(403, 'Only the lender can reject payments.');
        }

        if (!$lent->has_pending_payment) {
            return back()->with('error', 'No pending payment to reject.');
        }

        $lent->rejectPendingPayment();

        // Notify the borrower
        $lent->borrower->notifications()->create([
            'type' => 'payment_rejected',
            'title' => 'Payment Rejected',
            'message' => Auth::user()->name . ' rejected your payment of ' . $lent->formatted_pending_payment_amount . ' for "' . $lent->description . '". Please contact them for more information.',
            'data' => [
                'lent_id' => $lent->id,
                'lender_id' => Auth::id(),
                'amount' => $lent->pending_payment_amount,
            ],
        ]);

        return back()->with('success', 'Payment rejected successfully!');
    }
}
