<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    /**
     * Show the review form
     */
    public function create()
    {
        // Check if user can review
        if (!Review::canUserReview(Auth::id())) {
            return redirect()->route('dashboard')->with('error', 'You have already reviewed the system. Contact admin if you want to review again.');
        }

        return view('reviews.create');
    }

    /**
     * Store a new review
     */
    public function store(Request $request)
    {
        // Check if user can review
        if (!Review::canUserReview(Auth::id())) {
            return redirect()->route('dashboard')->with('error', 'You have already reviewed the system. Contact admin if you want to review again.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Check if user already has a review
        $existingReview = Review::where('user_id', Auth::id())->first();

        if ($existingReview) {
            // Update existing review
            $existingReview->update([
                'rating' => $request->rating,
                'comment' => $request->comment,
                'can_review_again' => false, // Reset the flag
            ]);

            $message = 'Your review has been updated successfully! The "Reviews" link has been hidden from your navigation.';
        } else {
            // Create new review
            Review::create([
                'user_id' => Auth::id(),
                'rating' => $request->rating,
                'comment' => $request->comment,
                'can_review_again' => false, // Set to false after first review
            ]);

            $message = 'Thank you for your review! The "Reviews" link has been hidden from your navigation. You can view your review from the dashboard.';
        }

        return redirect()->route('dashboard')->with('success', $message);
    }

    /**
     * Show user's current review
     */
    public function show()
    {
        $review = Review::where('user_id', Auth::id())->first();

        if (!$review) {
            return redirect()->route('reviews.create');
        }

        return view('reviews.show', compact('review'));
    }

    /**
     * Show the edit form for user's review
     */
    public function edit()
    {
        $review = Review::where('user_id', Auth::id())->first();

        if (!$review) {
            return redirect()->route('reviews.create');
        }

        if (!$review->can_review_again) {
            return redirect()->route('reviews.show')->with('error', 'You cannot edit your review. Contact admin if you want to review again.');
        }

        return view('reviews.edit', compact('review'));
    }

    /**
     * Update user's review
     */
    public function update(Request $request)
    {
        $review = Review::where('user_id', Auth::id())->first();

        if (!$review) {
            return redirect()->route('reviews.create');
        }

        if (!$review->can_review_again) {
            return redirect()->route('reviews.show')->with('error', 'You cannot edit your review. Contact admin if you want to review again.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
            'can_review_again' => false, // Reset the flag
        ]);

        return redirect()->route('reviews.show')->with('success', 'Your review has been updated successfully!');
    }

    /**
     * Get reviews for display (public) - shows all reviews
     */
    public function publicIndex()
    {
        // If user is authenticated and can review, redirect them to the create form
        if (Auth::check() && Review::canUserReview(Auth::id())) {
            return redirect()->route('reviews.create');
        }

        // If user is authenticated and has already reviewed, show them their review
        if (Auth::check()) {
            $userReview = Review::where('user_id', Auth::id())->first();
            if ($userReview) {
                return redirect()->route('reviews.show');
            }
        }

        // Show all reviews for public users or users who can't review
        $reviews = Review::with('user')
            ->approved()
            ->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $averageRating = Review::getAverageRating();
        $totalReviews = Review::getTotalReviews();
        $ratingDistribution = Review::getRatingDistribution();

        return view('reviews.index', compact('reviews', 'averageRating', 'totalReviews', 'ratingDistribution'));
    }

    /**
     * Get reviews for display (authenticated users)
     */
    public function index()
    {
        // If user can review, redirect them to the create form
        if (Review::canUserReview(Auth::id())) {
            return redirect()->route('reviews.create');
        }

        // If user has already reviewed, show them their review
        $userReview = Review::where('user_id', Auth::id())->first();
        if ($userReview) {
            return redirect()->route('reviews.show');
        }

        // Fallback to public reviews
        return $this->publicIndex();
    }
}
