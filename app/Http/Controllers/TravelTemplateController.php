<?php

namespace App\Http\Controllers;

use App\Models\TravelTemplate;
use App\Models\Travel;
use App\Models\Itinerary;
use App\Models\Expense;
use App\Models\CopiedTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TravelTemplateController extends Controller
{
    /**
     * Display a listing of templates (user-owned and copied templates)
     */
    public function index()
    {
        $userId = Auth::id();

        if ($userId) {
            // Get templates owned by the user OR copied by the user
            $templates = TravelTemplate::with(['user'])
                ->where(function($query) use ($userId) {
                    $query->where('user_id', $userId) // Templates owned by user
                          ->orWhereHas('copies', function($q) use ($userId) {
                              $q->where('user_id', $userId); // Templates copied by user
                          });
                })
                ->orderBy('is_featured', 'desc')
                ->orderBy('copy_count', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate(12);
        } else {
            // Unauthenticated user - show empty collection
            $templates = TravelTemplate::whereRaw('1 = 0')->paginate(12);
        }

        return view('templates.index', compact('templates'));
    }

    /**
     * Display a listing of all public templates for discovery
     */
    public function discover()
    {
        $templates = TravelTemplate::with(['user', 'copies' => function($query) {
            if (Auth::check()) {
                $query->where('user_id', Auth::id());
            }
        }])
            ->public()
            ->orderBy('is_featured', 'desc')
            ->orderBy('copy_count', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('templates.discover', compact('templates'));
    }

    /**
     * Show the form for creating a new template
     */
    public function create()
    {
        return view('templates.create');
    }

    /**
     * Store a newly created template
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'estimated_budget' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'itinerary_data' => 'nullable|array',
            'expenses_data' => 'nullable|array',
            'is_public' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('templates', 'public');
        }

        // Ensure arrays are not null
        $data['itinerary_data'] = $data['itinerary_data'] ?? [];
        $data['expenses_data'] = $data['expenses_data'] ?? [];

        try {
            TravelTemplate::create($data);
            return redirect()->route('templates.index')
                ->with('success', 'Travel template created successfully!');
        } catch (\Exception $e) {
            \Log::error('Template creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create template: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified template
     */
    public function show(TravelTemplate $template)
    {
        $template->load('user');
        return view('templates.show', compact('template'));
    }

    /**
     * Show the form for editing the template
     */
    public function edit(TravelTemplate $template)
    {
        // Only allow the creator to edit
        if ($template->user_id !== Auth::id()) {
            abort(403, 'You can only edit your own templates.');
        }

        return view('templates.edit', compact('template'));
    }

    /**
     * Update the specified template
     */
    public function update(Request $request, TravelTemplate $template)
    {
        // Only allow the creator to update
        if ($template->user_id !== Auth::id()) {
            abort(403, 'You can only edit your own templates.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'estimated_budget' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'itinerary_data' => 'nullable|array',
            'expenses_data' => 'nullable|array',
            'is_public' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Preserve existing itinerary and expenses data if not provided
        if (!isset($data['itinerary_data']) || empty($data['itinerary_data'])) {
            $data['itinerary_data'] = $template->itinerary_data;
        }
        if (!isset($data['expenses_data']) || empty($data['expenses_data'])) {
            $data['expenses_data'] = $template->expenses_data;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($template->image_path) {
                Storage::disk('public')->delete($template->image_path);
            }
            $data['image_path'] = $request->file('image')->store('templates', 'public');
        }

        $template->update($data);

        return redirect()->route('templates.show', $template)
            ->with('success', 'Travel template updated successfully!');
    }

    /**
     * Remove the specified template
     */
    public function destroy(TravelTemplate $template)
    {
        // Only allow the creator to delete
        if ($template->user_id !== Auth::id()) {
            abort(403, 'You can only delete your own templates.');
        }

        // Delete image if exists
        if ($template->image_path) {
            Storage::disk('public')->delete($template->image_path);
        }

        $template->delete();

        return redirect()->route('templates.index')
            ->with('success', 'Travel template deleted successfully!');
    }

    /**
     * Copy a template to user's template collection
     */
    public function copy(TravelTemplate $template)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to copy this template.');
        }

        // Check if user has already copied this template
        $existingCopy = CopiedTemplate::where('user_id', Auth::id())
            ->where('template_id', $template->id)
            ->first();

        if ($existingCopy) {
            return redirect()->back()
                ->with('error', 'You have already copied this template. Check your "My Templates" page.');
        }

        try {
            // Just add the template to user's collection (no travel plan created yet)
            CopiedTemplate::create([
                'user_id' => Auth::id(),
                'template_id' => $template->id,
                'travel_id' => null, // No travel plan created yet
            ]);

            // Increment copy count
            $template->incrementCopyCount();

            return redirect()->back()
                ->with('success', 'Template copied to your collection! You can now find it in "My Templates" and import it when you\'re ready to create a travel plan.');

        } catch (\Exception $e) {
            Log::error('Template copy failed', [
                'user_id' => Auth::id(),
                'template_id' => $template->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to copy template. Please try again.');
        }
    }

    /**
     * Import a template to create a new travel plan (for owned and copied templates)
     */
    public function import(TravelTemplate $template)
    {
        // Check if user owns the template or has copied it
        $isOwner = $template->user_id === Auth::id();
        $isCopied = $template->copies->where('user_id', Auth::id())->isNotEmpty();

        if (!$isOwner && !$isCopied) {
            abort(403, 'You can only import templates you own or have copied.');
        }

        $newTravel = Travel::create([
            'title' => $template->title,
            'description' => $template->description,
            'destination' => $template->destination,
            'start_date' => $template->start_date,
            'end_date' => $template->end_date,
            'budget' => $template->estimated_budget,
            'currency' => $template->currency,
            'created_by' => Auth::id(),
            'status' => 'planning',
        ]);

        // Add the creator as a collaborator
        $newTravel->users()->attach(Auth::id(), ['role' => 'owner']);

        // Copy itinerary data
        if ($template->itinerary_data) {
            foreach ($template->itinerary_data as $itineraryItem) {
                Itinerary::create([
                    'travel_id' => $newTravel->id,
                    'day' => $itineraryItem['day'] ?? 1,
                    'title' => $itineraryItem['title'] ?? '',
                    'description' => $itineraryItem['description'] ?? '',
                    'location' => $itineraryItem['location'] ?? '',
                    'start_time' => $itineraryItem['start_time'] ?? '09:00',
                    'end_time' => $itineraryItem['end_time'] ?? '17:00',
                    'activity_type' => $itineraryItem['activity_type'] ?? 'sightseeing',
                    'date' => $template->start_date->addDays(($itineraryItem['day'] ?? 1) - 1),
                    'created_by' => Auth::id(),
                ]);
            }
        }

        // Copy expenses data
        if ($template->expenses_data) {
            foreach ($template->expenses_data as $expenseItem) {
                $expense = Expense::create([
                    'travel_id' => $newTravel->id,
                    'title' => $expenseItem['title'] ?? '',
                    'description' => $expenseItem['description'] ?? '',
                    'amount' => $expenseItem['amount'] ?? 0,
                    'currency' => $expenseItem['currency'] ?? $template->currency,
                    'category' => $expenseItem['category'] ?? 'other',
                    'payer_id' => Auth::id(),
                    'paid_by' => Auth::id(),
                    'created_by' => Auth::id(),
                    'date' => $expenseItem['date'] ?? $template->start_date,
                    'expense_date' => $expenseItem['date'] ?? $template->start_date,
                ]);

                // Create expense share for the creator
                $expense->shares()->create([
                    'user_id' => Auth::id(),
                    'amount' => $expenseItem['amount'] ?? 0,
                ]);
            }
        }

        // If this was a copied template, update the CopiedTemplate record with the travel_id
        if ($isCopied) {
            $copiedTemplate = CopiedTemplate::where('user_id', Auth::id())
                ->where('template_id', $template->id)
                ->first();

            if ($copiedTemplate) {
                $copiedTemplate->update(['travel_id' => $newTravel->id]);
            }
        }

        return redirect()->route('travels.show', $newTravel)
            ->with('success', 'Template imported as travel plan successfully! You can now customize and manage your travel plan.');
    }

    /**
     * Get user's own templates
     */
    public function myTemplates()
    {
        $templates = TravelTemplate::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('templates.my-templates', compact('templates'));
    }

    /**
     * Remove a copied template from user's collection
     */
    public function removeCopied(TravelTemplate $template)
    {
        $copiedTemplate = CopiedTemplate::where('user_id', Auth::id())
            ->where('template_id', $template->id)
            ->first();

        if (!$copiedTemplate) {
            return redirect()->back()
                ->with('error', 'Template not found in your collection.');
        }

        $copiedTemplate->delete();

        return redirect()->back()
            ->with('success', 'Template removed from your collection successfully!');
    }

    /**
     * Generate a share code for a template
     */
    public function generateShareCode(TravelTemplate $template)
    {
        // Check if user owns this template
        if ($template->user_id !== Auth::id()) {
            return redirect()->back()
                ->with('error', 'You can only generate share codes for your own templates.');
        }

        // Deactivate existing share codes
        $template->shareCodes()->update(['is_active' => false]);

        // Create new share code
        $shareCode = \App\Models\TemplateShareCode::createForTemplate($template);

        return redirect()->back()
            ->with('success', 'Share code generated successfully! Code: ' . $shareCode->share_code);
    }

    /**
     * Show the redeem template form
     */
    public function showRedeemForm()
    {
        return view('templates.redeem');
    }

    /**
     * Redeem a template using share code
     */
    public function redeemTemplate(Request $request)
    {
        $request->validate([
            'share_code' => 'required|string|size:12',
        ]);

        $shareCode = \App\Models\TemplateShareCode::where('share_code', strtoupper($request->share_code))->first();

        if (!$shareCode) {
            return redirect()->back()
                ->with('error', 'Invalid share code.');
        }

        if (!$shareCode->isValid()) {
            return redirect()->back()
                ->with('error', 'This share code is no longer valid or has expired.');
        }

        $template = $shareCode->template;

        // Check if user already has this template
        $existingCopy = CopiedTemplate::where('user_id', Auth::id())
            ->where('template_id', $template->id)
            ->first();

        if ($existingCopy) {
            return redirect()->back()
                ->with('error', 'You already have this template in your collection.');
        }

        // Create a new Travel instance
        $newTravel = Travel::create([
            'user_id' => Auth::id(),
            'title' => $template->title . ' (Copy)',
            'description' => $template->description,
            'destination' => $template->destination,
            'start_date' => $template->start_date,
            'end_date' => $template->end_date,
            'estimated_budget' => $template->estimated_budget,
            'currency' => $template->currency,
            'image_path' => $template->image_path,
            'status' => 'planning',
        ]);

        // Add the creator as a collaborator
        $newTravel->users()->attach(Auth::id(), ['role' => 'owner']);

        // Copy itinerary data
        if ($template->itinerary_data) {
            foreach ($template->itinerary_data as $itineraryItem) {
                Itinerary::create([
                    'travel_id' => $newTravel->id,
                    'day' => $itineraryItem['day'] ?? 1,
                    'title' => $itineraryItem['title'] ?? '',
                    'description' => $itineraryItem['description'] ?? '',
                    'location' => $itineraryItem['location'] ?? '',
                    'start_time' => $itineraryItem['start_time'] ?? '09:00',
                    'end_time' => $itineraryItem['end_time'] ?? '17:00',
                    'activity_type' => $itineraryItem['activity_type'] ?? 'sightseeing',
                    'date' => $template->start_date->addDays(($itineraryItem['day'] ?? 1) - 1),
                    'created_by' => Auth::id(),
                ]);
            }
        }

        // Copy expenses data
        if ($template->expenses_data) {
            foreach ($template->expenses_data as $expenseItem) {
                $expense = Expense::create([
                    'travel_id' => $newTravel->id,
                    'title' => $expenseItem['title'] ?? '',
                    'description' => $expenseItem['description'] ?? '',
                    'amount' => $expenseItem['amount'] ?? 0,
                    'currency' => $expenseItem['currency'] ?? $template->currency,
                    'category' => $expenseItem['category'] ?? 'other',
                    'payer_id' => Auth::id(),
                    'paid_by' => Auth::id(),
                    'created_by' => Auth::id(),
                    'date' => $expenseItem['date'] ?? $template->start_date,
                    'expense_date' => $expenseItem['date'] ?? $template->start_date,
                ]);

                // Create expense share for the creator
                $expense->shares()->create([
                    'user_id' => Auth::id(),
                    'amount' => $expenseItem['amount'] ?? 0,
                ]);
            }
        }

        // Track the copied template
        CopiedTemplate::create([
            'user_id' => Auth::id(),
            'template_id' => $template->id,
            'travel_id' => $newTravel->id,
        ]);

        // Increment share code usage
        $shareCode->incrementUsedCount();

        return redirect()->route('travels.show', $newTravel)
            ->with('success', 'Template redeemed successfully! Your new travel plan is ready.');
    }
}
