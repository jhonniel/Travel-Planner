<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'rating',
        'comment',
        'is_approved',
        'is_featured',
        'can_review_again',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
        'can_review_again' => 'boolean',
    ];

    /**
     * Get the user who wrote the review
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for approved reviews
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Scope for featured reviews
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Get the star rating as HTML
     */
    public function getStarRatingAttribute(): string
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->rating) {
                $stars .= '<i class="fas fa-star text-yellow-400"></i>';
            } else {
                $stars .= '<i class="far fa-star text-gray-300"></i>';
            }
        }
        return $stars;
    }

    /**
     * Get the star rating as array
     */
    public function getStarRatingArrayAttribute(): array
    {
        $stars = [];
        for ($i = 1; $i <= 5; $i++) {
            $stars[] = $i <= $this->rating;
        }
        return $stars;
    }

    /**
     * Check if user can review
     */
    public static function canUserReview($userId): bool
    {
        $existingReview = self::where('user_id', $userId)->first();

        if (!$existingReview) {
            return true; // User hasn't reviewed yet
        }

        return $existingReview->can_review_again; // Admin has allowed them to review again
    }

    /**
     * Get average rating
     */
    public static function getAverageRating(): float
    {
        return self::approved()->avg('rating') ?? 0;
    }

    /**
     * Get total review count
     */
    public static function getTotalReviews(): int
    {
        return self::approved()->count();
    }

    /**
     * Get rating distribution
     */
    public static function getRatingDistribution(): array
    {
        $distribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $distribution[$i] = self::approved()->where('rating', $i)->count();
        }
        return $distribution;
    }
}
