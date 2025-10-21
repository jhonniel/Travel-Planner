<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\Travel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItineraryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        $itineraries = $travel->itineraries()
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('itineraries.index', [
            'travel' => $travel,
            'itineraries' => $itineraries,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        // Check if user can add itinerary items
        if (!$travel->canUserAdd(Auth::id())) {
            abort(403, 'You do not have permission to add itinerary items. Only owners and editors can add items.');
        }

        return view('itineraries.create', [
            'travel' => $travel,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        // Check if user can add itinerary items
        if (!$travel->canUserAdd(Auth::id())) {
            abort(403, 'You do not have permission to add itinerary items. Only owners and editors can add items.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after_or_equal:' . $travel->start_date . '|before_or_equal:' . $travel->end_date,
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'activity_type' => 'required|in:accommodation,transport,food,activity,shopping,sightseeing,other',
            'estimated_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB max
        ]);

        $data = $request->all();
        $data['travel_id'] = $travel->id;
        $data['created_by'] = Auth::id();
        $data['currency'] = \App\Models\SystemSetting::getDefaultCurrency();

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('itinerary_images', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        // Set order based on date and time
        $data['order'] = $this->calculateOrder($travel, $request->date, $request->start_time);

        Itinerary::create($data);

        return redirect()->route('travels.show', $travel)
            ->with('success', 'Itinerary item added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Itinerary $itinerary)
    {
        $travel = $itinerary->travel;

        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        return view('itineraries.show', [
            'travel' => $travel,
            'itinerary' => $itinerary,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Itinerary $itinerary)
    {
        $travel = $itinerary->travel;

        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        // Check if user can edit itinerary items
        if (!$travel->canUserEdit(Auth::id())) {
            abort(403, 'You do not have permission to edit itinerary items. Only owners and editors can edit items.');
        }

        return view('itineraries.edit', [
            'travel' => $travel,
            'itinerary' => $itinerary,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Itinerary $itinerary)
    {
        $travel = $itinerary->travel;

        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        // Check if user can edit itinerary items
        if (!$travel->canUserEdit(Auth::id())) {
            abort(403, 'You do not have permission to edit itinerary items. Only owners and editors can edit items.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date|after_or_equal:' . $travel->start_date . '|before_or_equal:' . $travel->end_date,
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'activity_type' => 'required|in:accommodation,transport,food,activity,shopping,sightseeing,other',
            'estimated_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB max
            'remove_current_image' => 'nullable|boolean',
        ]);

        $data = $request->all();

        // Handle image upload/removal
        if ($request->has('remove_current_image') && $request->remove_current_image) {
            // Remove current image
            if ($itinerary->image && Storage::disk('public')->exists($itinerary->image)) {
                Storage::disk('public')->delete($itinerary->image);
            }
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            // Upload new image
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('itinerary_images', $imageName, 'public');
            $data['image'] = $imagePath;

            // Remove old image if exists
            if ($itinerary->image && Storage::disk('public')->exists($itinerary->image)) {
                Storage::disk('public')->delete($itinerary->image);
            }
        }

        // Update order if date or time changed
        if ($request->date !== $itinerary->date || $request->start_time !== $itinerary->start_time) {
            $data['order'] = $this->calculateOrder($travel, $request->date, $request->start_time);
        }

        $itinerary->update($data);

        return redirect()->route('travels.show', $travel)
            ->with('success', 'Itinerary item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Itinerary $itinerary)
    {
        $travel = $itinerary->travel;

        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        $itinerary->delete();

        return redirect()->route('travels.show', $travel)
            ->with('success', 'Itinerary item deleted successfully!');
    }

    public function updateStatus(Request $request, Travel $travel, Itinerary $itinerary)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        $request->validate([
            'status' => 'required|in:planned,completed,skipped,missed',
        ]);

        $itinerary->updateStatus($request->status, Auth::id());

        return response()->json([
            'success' => true,
            'message' => 'Itinerary status updated successfully!',
            'status' => $itinerary->status,
            'status_label' => $itinerary->status_label,
            'status_color' => $itinerary->status_color,
            'status_icon' => $itinerary->status_icon,
        ]);
    }

    /**
     * Calculate the order for an itinerary item based on date and time
     */
    private function calculateOrder(Travel $travel, $date, $time)
    {
        $datetime = $date . ' ' . $time;
        $timestamp = strtotime($datetime);

        // Get the number of minutes from travel start date
        $travelStart = strtotime($travel->start_date);
        $minutesDiff = ($timestamp - $travelStart) / 60;

        return max(0, $minutesDiff);
    }
}
