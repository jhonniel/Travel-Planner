<?php

namespace App\Http\Controllers;

use App\Helpers\ExpenseHelper;
use App\Models\Expense;
use App\Models\Travel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index(Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        $expenses = $travel->expenses()
            ->with(['payer', 'shares.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($expenses);
    }

    public function store(Request $request, Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        // Check if user can add expenses
        if (!$travel->canUserAdd(Auth::id())) {
            abort(403, 'You do not have permission to add expenses. Only owners and editors can add expenses.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:3',
            'type' => 'required|in:accommodation,transport,food,activity,shopping,other',
            'category' => 'required|string|max:255',
            'expense_date' => 'required|date',
            'payer_id' => 'required|exists:users,id',
            'split_type' => 'required|in:equal,per_person,custom',
            'split_meta' => 'nullable|array',
            'notes' => 'nullable|string',
            'participants' => 'required|array|min:1',
            'participants.*' => 'exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['created_by'] = Auth::id();

            // Ensure category is not empty - set to 'other' if empty
            if (empty($data['category'])) {
                $data['category'] = 'other';
            }

            // Use the helper method that automatically handles balance calculations
            $expense = ExpenseHelper::createExpenseWithBalances($travel->id, $data, $request->participants ?? []);

            DB::commit();

            return redirect()->route('travels.show', $travel)
                ->with('success', 'Expense added successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to create expense: ' . $e->getMessage());
        }
    }

    public function show(Expense $expense)
    {
        // Check if user can access this expense
        if (!$expense->travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this expense.');
        }

        $expense->load(['payer', 'shares.user', 'travel']);

        return response()->json($expense);
    }

    public function edit(Expense $expense)
    {
        // Check if user can access this expense
        if (!$expense->travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this expense.');
        }

        // Check if user can edit expenses
        if (!$expense->travel->canUserEdit(Auth::id())) {
            abort(403, 'You do not have permission to edit expenses. Only owners and editors can edit expenses.');
        }

        $expense->load(['payer', 'shares.user', 'travel']);

        return view('expenses.edit', [
            'expense' => $expense,
        ]);
    }

    public function update(Request $request, Expense $expense)
    {
        // Check if user can edit this expense
        if (!$expense->travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this expense.');
        }

        // Check if user can edit expenses
        if (!$expense->travel->canUserEdit(Auth::id())) {
            abort(403, 'You do not have permission to edit expenses. Only owners and editors can edit expenses.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:3',
            'type' => 'required|in:accommodation,transport,food,activity,shopping,other',
            'category' => 'required|string|max:255',
            'expense_date' => 'required|date',
            'payer_id' => 'required|exists:users,id',
            'split_type' => 'required|in:equal,per_person,custom',
            'split_meta' => 'nullable|array',
            'notes' => 'nullable|string',
            'participants' => 'required|array|min:1',
            'participants.*' => 'exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['paid_by'] = $data['payer_id']; // Set paid_by to same as payer_id

            // Ensure category is not empty - set to 'other' if empty
            if (empty($data['category'])) {
                $data['category'] = 'other';
            }

            $expense->update($data);

            // Recalculate expense shares (automatically includes payer and owner)
            ExpenseHelper::createExpenseShares($expense, $request->participants ?? []);

            DB::commit();

            return redirect()->route('travels.show', $expense->travel)
                ->with('success', 'Expense updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to update expense: ' . $e->getMessage());
        }
    }

    public function destroy(Expense $expense)
    {
        // Check if user can delete this expense
        if (!$expense->travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this expense.');
        }

        // Check if user can edit expenses (needed for deletion)
        if (!$expense->travel->canUserEdit(Auth::id())) {
            abort(403, 'You do not have permission to delete expenses. Only owners and editors can delete expenses.');
        }

        $expense->delete();

        return response()->json(['message' => 'Expense deleted successfully']);
    }

    public function calculateShares(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'split_type' => 'required|in:equal,per_person,custom',
            'split_meta' => 'nullable|array',
            'participants' => 'required|array|min:1',
        ]);

        $expense = new Expense($request->all());
        $shares = ExpenseHelper::computeExpenseShares($expense, $request->participants);

        return response()->json($shares);
    }

    public function importFromItinerary(Request $request, Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        $request->validate([
            'itinerary_ids' => 'required|array|min:1',
            'itinerary_ids.*' => 'exists:itineraries,id',
        ]);

        $importedCount = 0;
        $participants = collect([$travel->creator->id])->merge($travel->users->pluck('id'))->toArray();

        DB::beginTransaction(); 
        try {
            foreach ($request->itinerary_ids as $itineraryId) {
                $itinerary = $travel->itineraries()->findOrFail($itineraryId);

                if ($itinerary->estimated_cost > 0 && !$itinerary->imported_as_expense) {
                    $expense = Expense::create([
                        'travel_id' => $travel->id,
                        'title' => $itinerary->title,
                        'description' => $itinerary->description,
                        'amount' => $itinerary->estimated_cost,
                        'currency' => $itinerary->currency ?? \App\Models\SystemSetting::getDefaultCurrency(),
                        'type' => 'group',
                        'category' => $itinerary->activity_type,
                        'expense_date' => $itinerary->date,
                        'paid_by' => Auth::id(),
                        'payer_id' => Auth::id(),
                        'split_type' => 'equal',
                        'split_meta' => null,
                        'notes' => 'Imported from itinerary: ' . $itinerary->location,
                        'created_by' => Auth::id(),
                    ]);

                    // Create expense shares for equal split
                    ExpenseHelper::createExpenseShares($expense, $participants);

                    // Mark itinerary as imported
                    $itinerary->update([
                        'imported_as_expense' => true,
                        'imported_expense_id' => $expense->id,
                    ]);

                    $importedCount++;
                }
            }

            DB::commit();

            $message = "Successfully imported {$importedCount} expense(s) from itinerary!";
            if ($importedCount == 0) {
                $message = "No new expenses were imported. All selected items may already be imported or have no estimated cost.";
            }

            return redirect()->route('travels.show', $travel)
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to import expenses: ' . $e->getMessage());
        }
    }

    public function unlinkFromItinerary(Request $request, Travel $travel, \App\Models\Itinerary $itinerary)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        // Check if itinerary is actually imported
        if (!$itinerary->imported_as_expense) {
            return back()->with('error', 'This itinerary item is not imported as an expense.');
        }

        DB::beginTransaction();
        try {
            // Find and delete the associated expense
            $expense = Expense::find($itinerary->imported_expense_id);
            if ($expense) {
                $expense->delete();
            }

            // Reset itinerary import status
            $itinerary->update([
                'imported_as_expense' => false,
                'imported_expense_id' => null,
            ]);

            DB::commit();

            return redirect()->route('travels.show', $travel)
                ->with('success', 'Itinerary item unlinked from expense. You can now re-import it with different settings.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to unlink itinerary from expense: ' . $e->getMessage());
        }
    }
}
