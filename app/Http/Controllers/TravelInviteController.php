<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class TravelInviteController extends Controller
{
    public function store(Request $request, Travel $travel)
    {
        // Check if user can invite others
        if (!$travel->isOwner(Auth::id()) && !$travel->users()->where('user_id', Auth::id())->where('travel_user.role', 'editor')->exists()) {
            abort(403, 'You do not have permission to invite users to this travel.');
        }

        $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|in:editor,viewer',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if user is already a member
        if ($travel->users()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'User is already a member of this travel.');
        }

        // Add user to travel
        $travel->users()->attach($user->id, [
            'role' => $request->role,
            'accepted' => false,
        ]);

        // TODO: Send email notification
        // Mail::to($user->email)->send(new TravelInvitation($travel, Auth::user()));

        return back()->with('success', 'Invitation sent successfully!');
    }

    public function accept(Request $request, Travel $travel)
    {
        $user = Auth::user();

        // Check if user has pending invitation
        $pivot = $travel->users()->where('user_id', $user->id)->first();
        if (!$pivot || $pivot->pivot->accepted == 1) {
            return back()->with('error', 'No pending invitation found.');
        }

        // Accept invitation
        $travel->users()->updateExistingPivot($user->id, [
            'accepted' => 1,
            'joined_at' => now(),
        ]);

        return back()->with('success', 'Invitation accepted successfully!');
    }

    public function reject(Request $request, Travel $travel)
    {
        $user = Auth::user();

        // Remove user from travel
        $travel->users()->detach($user->id);

        return back()->with('success', 'Invitation rejected.');
    }

    public function remove(Request $request, Travel $travel, User $user)
    {
        // Check if user can remove others
        if (!$travel->isOwner(Auth::id())) {
            abort(403, 'You do not have permission to remove users from this travel.');
        }

        // Cannot remove the owner
        if ($travel->isOwner($user->id)) {
            return back()->with('error', 'Cannot remove the travel owner.');
        }

        // Remove user from travel
        $travel->users()->detach($user->id);

        return back()->with('success', 'User removed from travel successfully.');
    }
}
