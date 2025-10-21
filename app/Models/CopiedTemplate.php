<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CopiedTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'template_id',
        'travel_id',
    ];

    /**
     * Get the user who copied this template
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the original template
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(TravelTemplate::class);
    }

    /**
     * Get the travel plan created from this template
     */
    public function travel(): BelongsTo
    {
        return $this->belongsTo(Travel::class);
    }
}
