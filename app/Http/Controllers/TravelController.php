<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TravelController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get user's travels (owned and collaborated)
        $ownedTravels = $user->createdTravels()
            ->with(['creator', 'users'])
            ->get();

        $collaboratedTravels = $user->travels()
            ->wherePivot('accepted', 1)
            ->with(['creator', 'users'])
            ->get();

        // Merge and deduplicate travels
        $allTravels = $ownedTravels->merge($collaboratedTravels)
            ->unique('id')
            ->sortByDesc('created_at');

        return view('travels.index', [
            'travels' => $allTravels,
            'user' => $user,
        ]);
    }

    public function create()
    {
        return view('travels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:planning,ongoing,completed,cancelled',
            'is_public' => 'boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'collaborators' => 'nullable|array',
            'collaborators.*.email' => 'required_with:collaborators|email|exists:users,email',
            'collaborators.*.role' => 'required_with:collaborators|in:editor,viewer',
        ]);

        $data = $request->all();
        $data['created_by'] = Auth::id();

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            try {
                $data['cover_image'] = $request->file('cover_image')->store('travels', 'public');
                \Log::info('Cover image uploaded successfully: ' . $data['cover_image']);
            } catch (\Exception $e) {
                \Log::error('Cover image upload failed: ' . $e->getMessage());
                return back()->withErrors(['cover_image' => 'Failed to upload cover image: ' . $e->getMessage()]);
            }
        }

        $travel = Travel::create($data);

        // Note: Creator is automatically the owner via created_by field
        // No need to add them to the pivot table

        // Add collaborators if provided
        if ($request->has('collaborators')) {
            foreach ($request->collaborators as $collaborator) {
                $user = User::where('email', $collaborator['email'])->first();
                if ($user && $user->id !== Auth::id()) {
                    $travel->users()->attach($user->id, [
                        'role' => $collaborator['role'],
                        'accepted' => false,
                        'invited_at' => now(),
                    ]);

                    // Create notification for the invited user
                    $user->notifications()->create([
                        'type' => 'travel_invitation',
                        'title' => 'Travel Invitation',
                        'message' => Auth::user()->name . ' invited you to collaborate on "' . $travel->title . '"',
                        'data' => [
                            'travel_id' => $travel->id,
                            'inviter_id' => Auth::id(),
                            'role' => $collaborator['role'],
                        ],
                    ]);
                }
            }
        }

        return redirect()->route('travels.show', $travel)
            ->with('success', 'Travel created successfully!');
    }

    public function show(Travel $travel)
    {
        // Check if user can access this travel
        if (!$travel->canUserAccess(Auth::id())) {
            abort(403, 'You do not have access to this travel.');
        }

        $travel->load([
            'creator',
            'users',
            'itineraries' => function($query) {
                $query->orderBy('date')->orderBy('start_time');
            },
            'expenses.shares.user',
            'expenses.payer',
            'messages.user',
        ]);

        // Calculate balances
        $balances = \App\Helpers\BalanceHelper::calculateTravelBalances($travel);
        $userBalance = \App\Helpers\BalanceHelper::getUserBalanceSummary($travel, Auth::user());
        $expenseSummary = \App\Helpers\BalanceHelper::getExpenseSummary($travel);

        // Check if current user is the travel owner
        $isOwner = $travel->created_by === Auth::id();

        return view('travels.show', [
            'travel' => $travel,
            'balances' => $balances,
            'userBalance' => $userBalance,
            'expenseSummary' => $expenseSummary,
            'isOwner' => $isOwner,
        ]);
    }

    public function edit(Travel $travel)
    {
        // Check if user can edit this travel
        if (!$travel->isOwner(Auth::id()) && !$travel->users()->where('user_id', Auth::id())->where('travel_user.role', 'editor')->exists()) {
            abort(403, 'You do not have permission to edit this travel.');
        }

        return view('travels.edit', [
            'travel' => $travel,
        ]);
    }

    public function update(Request $request, Travel $travel)
    {
        // Check if user can edit this travel
        if (!$travel->isOwner(Auth::id()) && !$travel->users()->where('user_id', Auth::id())->where('travel_user.role', 'editor')->exists()) {
            abort(403, 'You do not have permission to edit this travel.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:planning,ongoing,completed,cancelled',
            'is_public' => 'boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'collaborators' => 'nullable|array',
            'collaborators.*.email' => 'required_with:collaborators|email|exists:users,email',
            'collaborators.*.role' => 'required_with:collaborators|in:editor,viewer',
        ]);

        $data = $request->all();

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            try {
                // Delete old image
                if ($travel->cover_image) {
                    Storage::disk('public')->delete($travel->cover_image);
                }
                $data['cover_image'] = $request->file('cover_image')->store('travels', 'public');
                \Log::info('Cover image updated successfully: ' . $data['cover_image']);
            } catch (\Exception $e) {
                \Log::error('Cover image update failed: ' . $e->getMessage());
                return back()->withErrors(['cover_image' => 'Failed to upload cover image: ' . $e->getMessage()]);
            }
        }

        $travel->update($data);

        // Add new collaborators if provided
        if ($request->has('collaborators')) {
            foreach ($request->collaborators as $collaborator) {
                $user = User::where('email', $collaborator['email'])->first();
                if ($user && $user->id !== Auth::id() && !$travel->users()->where('user_id', $user->id)->exists()) {
                    $travel->users()->attach($user->id, [
                        'role' => $collaborator['role'],
                        'accepted' => false,
                        'invited_at' => now(),
                    ]);

                    // Create notification for the invited user
                    $user->notifications()->create([
                        'type' => 'travel_invitation',
                        'title' => 'Travel Invitation',
                        'message' => Auth::user()->name . ' invited you to collaborate on "' . $travel->title . '"',
                        'data' => [
                            'travel_id' => $travel->id,
                            'inviter_id' => Auth::id(),
                            'role' => $collaborator['role'],
                        ],
                    ]);
                }
            }
        }

        return redirect()->route('travels.show', $travel)
            ->with('success', 'Travel updated successfully!');
    }

    public function destroy(Travel $travel)
    {
        // Only owner can delete travel
        if (!$travel->isOwner(Auth::id())) {
            abort(403, 'You do not have permission to delete this travel.');
        }

        // Delete associated images
        if ($travel->cover_image) {
            Storage::disk('public')->delete($travel->cover_image);
        }

        $travel->delete();

        return redirect()->route('travels.index')
            ->with('success', 'Travel deleted successfully!');
    }

    public function addCollaborator(Request $request, Travel $travel)
    {
        // Check if user can add collaborators (owner or editor)
        if (!$travel->isOwner(Auth::id()) && !$travel->users()->where('user_id', Auth::id())->where('travel_user.role', 'editor')->exists()) {
            abort(403, 'You do not have permission to add collaborators to this travel.');
        }

        $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|in:editor,viewer',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if user is trying to add themselves
        if ($user->id === Auth::id()) {
            return back()->withErrors(['email' => 'You cannot add yourself as a collaborator.']);
        }

        // Check if user is already a collaborator
        if ($travel->users()->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['email' => 'This user is already a collaborator on this travel.']);
        }

        // Add the user as a collaborator
        $travel->users()->attach($user->id, [
            'role' => $request->role,
            'accepted' => false,
            'invited_at' => now(),
        ]);

        // Create notification for the invited user
        $user->notifications()->create([
            'type' => 'travel_invitation',
            'title' => 'Travel Invitation',
            'message' => Auth::user()->name . ' invited you to collaborate on "' . $travel->title . '"',
            'data' => [
                'travel_id' => $travel->id,
                'inviter_id' => Auth::id(),
                'role' => $request->role,
            ],
        ]);

        return back()->with('success', 'Collaborator invited successfully!');
    }

    /**
     * Update collaborator role
     */
    public function updateCollaboratorRole(Request $request, Travel $travel, User $user)
    {
        // Only the travel owner can update collaborator roles
        if ($travel->created_by !== Auth::id()) {
            abort(403, 'Only the travel owner can update collaborator roles.');
        }

        // Cannot update owner's role
        if ($user->id === $travel->created_by) {
            abort(403, 'Cannot update the travel owner\'s role.');
        }

        // Check if user is a collaborator
        if (!$travel->users()->where('user_id', $user->id)->exists()) {
            abort(404, 'User is not a collaborator on this travel.');
        }

        $request->validate([
            'role' => 'required|in:editor,viewer',
        ]);

        // Update the collaborator's role
        $travel->users()->updateExistingPivot($user->id, [
            'role' => $request->role,
            'updated_at' => now(),
        ]);

        // Create notification for the collaborator
        $user->notifications()->create([
            'type' => 'role_updated',
            'title' => 'Role Updated',
            'message' => Auth::user()->name . ' updated your role to ' . ucfirst($request->role) . ' for "' . $travel->title . '"',
            'data' => [
                'travel_id' => $travel->id,
                'updated_by' => Auth::id(),
                'new_role' => $request->role,
            ],
        ]);

        return back()->with('success', ucfirst($user->name) . '\'s role has been updated to ' . ucfirst($request->role) . '.');
    }
}
