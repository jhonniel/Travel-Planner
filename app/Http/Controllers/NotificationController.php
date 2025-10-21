<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Travel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.index', [
            'notifications' => $notifications,
        ]);
    }

    public function invitations()
    {
        $user = Auth::user();
        $invitations = $user->notifications()
            ->where('type', 'travel_invitation')
            ->where('read', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('notifications.invitations', compact('invitations'));
    }

    public function markAsRead(Notification $notification)
    {
        // Ensure the notification belongs to the authenticated user
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        $unreadCount = Auth::user()->notifications()->unread()->count();

        Auth::user()->notifications()->unread()->update([
            'read' => true,
            'read_at' => now(),
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $unreadCount > 0 ? "Marked {$unreadCount} notifications as read" : "All notifications are already read",
                'unread_count' => 0
            ]);
        }

        return back()->with('success', $unreadCount > 0 ? "Marked {$unreadCount} notifications as read" : "All notifications are already read");
    }

    public function acceptInvitation(Notification $notification)
    {
        // Ensure the notification belongs to the authenticated user
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Ensure it's a travel invitation
        if ($notification->type !== 'travel_invitation') {
            abort(400, 'Invalid notification type');
        }

        DB::beginTransaction();
        try {
            $travelId = $notification->data['travel_id'];
            $travel = Travel::findOrFail($travelId);

            // Update the travel_user relationship to accepted
            $travel->users()->updateExistingPivot(Auth::id(), [
                'accepted' => 1,
                'joined_at' => now(),
            ]);

            // Mark notification as read
            $notification->markAsRead();

            // Create notification for the inviter
            $inviter = \App\Models\User::find($notification->data['inviter_id']);
            if ($inviter) {
                $inviter->notifications()->create([
                    'type' => 'travel_accepted',
                    'title' => 'Invitation Accepted',
                    'message' => Auth::user()->name . ' accepted your invitation to collaborate on "' . $travel->title . '"',
                    'data' => [
                        'travel_id' => $travelId,
                        'accepted_user_id' => Auth::id(),
                    ],
                ]);
            }

            DB::commit();

            return redirect()->route('travels.show', $travel)
                ->with('success', 'You have successfully joined the travel!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to accept invitation: ' . $e->getMessage());
        }
    }

    public function rejectInvitation(Notification $notification)
    {
        // Ensure the notification belongs to the authenticated user
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Ensure it's a travel invitation
        if ($notification->type !== 'travel_invitation') {
            abort(400, 'Invalid notification type');
        }

        DB::beginTransaction();
        try {
            $travelId = $notification->data['travel_id'];
            $travel = Travel::findOrFail($travelId);

            // Remove the user from the travel
            $travel->users()->detach(Auth::id());

            // Mark notification as read
            $notification->markAsRead();

            // Create notification for the inviter
            $inviter = \App\Models\User::find($notification->data['inviter_id']);
            if ($inviter) {
                $inviter->notifications()->create([
                    'type' => 'travel_rejected',
                    'title' => 'Invitation Rejected',
                    'message' => Auth::user()->name . ' declined your invitation to collaborate on "' . $travel->title . '"',
                    'data' => [
                        'travel_id' => $travelId,
                        'rejected_user_id' => Auth::id(),
                    ],
                ]);
            }

            DB::commit();

            return redirect()->route('notifications.index')
                ->with('success', 'You have declined the invitation.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to reject invitation: ' . $e->getMessage());
        }
    }

    public function destroy(Notification $notification)
    {
        // Ensure the notification belongs to the authenticated user
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $notification->delete();

        return response()->json(['success' => true]);
    }
}
