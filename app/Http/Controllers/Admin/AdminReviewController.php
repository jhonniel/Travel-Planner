<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminReviewController extends Controller
{
    /**
     * Display all reviews for admin management
     */
    public function index()
    {
        $reviews = Review::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_reviews' => Review::count(),
            'approved_reviews' => Review::approved()->count(),
            'pending_reviews' => Review::where('is_approved', false)->count(),
            'featured_reviews' => Review::featured()->count(),
            'average_rating' => Review::getAverageRating(),
            'rating_distribution' => Review::getRatingDistribution(),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    /**
     * Show a specific review
     */
    public function show(Review $review)
    {
        $review->load('user');
        return view('admin.reviews.show', compact('review'));
    }

    /**
     * Approve a review
     */
    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review has been approved successfully!');
    }

    /**
     * Disapprove a review
     */
    public function disapprove(Review $review)
    {
        $review->update(['is_approved' => false]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review has been disapproved successfully!');
    }

    /**
     * Feature a review
     */
    public function feature(Review $review)
    {
        $review->update(['is_featured' => true]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review has been featured successfully!');
    }

    /**
     * Unfeature a review
     */
    public function unfeature(Review $review)
    {
        $review->update(['is_featured' => false]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review has been unfeatured successfully!');
    }

    /**
     * Allow user to review again
     */
    public function allowReviewAgain(Review $review)
    {
        $review->update(['can_review_again' => true]);

        // Create notification for the user
        $review->user->notifications()->create([
            'type' => 'review_allowed',
            'title' => 'Review Again Allowed',
            'message' => 'You can now review the system again. Your previous review has been reset.',
            'data' => [
                'review_id' => $review->id,
                'allowed_by' => Auth::id(),
            ],
        ]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'User has been allowed to review again!');
    }

    /**
     * Delete a review
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review has been deleted successfully!');
    }

    /**
     * Bulk actions on reviews
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,disapprove,feature,unfeature,delete',
            'review_ids' => 'required|array',
            'review_ids.*' => 'exists:reviews,id',
        ]);

        $reviewIds = $request->review_ids;
        $action = $request->action;

        switch ($action) {
            case 'approve':
                Review::whereIn('id', $reviewIds)->update(['is_approved' => true]);
                $message = 'Selected reviews have been approved!';
                break;
            case 'disapprove':
                Review::whereIn('id', $reviewIds)->update(['is_approved' => false]);
                $message = 'Selected reviews have been disapproved!';
                break;
            case 'feature':
                Review::whereIn('id', $reviewIds)->update(['is_featured' => true]);
                $message = 'Selected reviews have been featured!';
                break;
            case 'unfeature':
                Review::whereIn('id', $reviewIds)->update(['is_featured' => false]);
                $message = 'Selected reviews have been unfeatured!';
                break;
            case 'delete':
                Review::whereIn('id', $reviewIds)->delete();
                $message = 'Selected reviews have been deleted!';
                break;
        }

        return redirect()->route('admin.reviews.index')->with('success', $message);
    }
}
