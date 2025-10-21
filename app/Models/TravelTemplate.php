<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TravelTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'destination',
        'start_date',
        'end_date',
        'estimated_budget',
        'currency',
        'itinerary_data',
        'expenses_data',
        'is_public',
        'is_featured',
        'image_path',
        'copy_count',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'estimated_budget' => 'decimal:2',
        'itinerary_data' => 'array',
        'expenses_data' => 'array',
        'is_public' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Get the user who created this template
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all copies of this template
     */
    public function copies()
    {
        return $this->hasMany(CopiedTemplate::class, 'template_id');
    }

    /**
     * Get all share codes for this template
     */
    public function shareCodes()
    {
        return $this->hasMany(TemplateShareCode::class, 'template_id');
    }


    /**
     * Scope for public templates
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope for featured templates
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Get the duration in days
     */
    public function getDurationAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Get formatted budget
     */
    public function getFormattedBudgetAttribute(): string
    {
        if (!$this->estimated_budget) {
            return 'Not specified';
        }

        return $this->currency . ' ' . number_format($this->estimated_budget, 2);
    }

    /**
     * Increment copy count
     */
    public function incrementCopyCount(): void
    {
        $this->increment('copy_count');
    }
}
