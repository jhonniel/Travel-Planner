<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    use HasFactory;

    protected $table = 'itineraries';

    protected $fillable = [
        'travel_id',
        'title',
        'description',
        'date',
        'start_time',
        'end_time',
        'location',
        'activity_type',
        'estimated_cost',
        'currency',
        'notes',
        'image',
        'order',
        'created_by',
        'imported_as_expense',
        'imported_expense_id',
        'status',
        'status_updated_at',
        'status_updated_by',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'estimated_cost' => 'decimal:2',
        'order' => 'integer',
        'imported_as_expense' => 'boolean',
        'status_updated_at' => 'datetime',
    ];

    // Relationships
    public function travel()
    {
        return $this->belongsTo(Travel::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function importedExpense()
    {
        return $this->belongsTo(Expense::class, 'imported_expense_id');
    }

    public function statusUpdater()
    {
        return $this->belongsTo(User::class, 'status_updated_by');
    }

    // Helper methods
    public function getDurationAttribute()
    {
        if ($this->start_time && $this->end_time) {
            return $this->start_time->diffInMinutes($this->end_time);
        }
        return null;
    }

    public function getFormattedDurationAttribute()
    {
        $duration = $this->duration;
        if ($duration) {
            $hours = floor($duration / 60);
            $minutes = $duration % 60;
            return $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
        }
        return null;
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    // Status helper methods
    public function isPlanned()
    {
        return $this->status === 'planned';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isSkipped()
    {
        return $this->status === 'skipped';
    }

    public function isMissed()
    {
        return $this->status === 'missed';
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'planned' => 'blue',
            'completed' => 'green',
            'skipped' => 'yellow',
            'missed' => 'red',
            default => 'gray'
        };
    }

    public function getStatusIconAttribute()
    {
        return match($this->status) {
            'planned' => 'fas fa-clock',
            'completed' => 'fas fa-check-circle',
            'skipped' => 'fas fa-forward',
            'missed' => 'fas fa-times-circle',
            default => 'fas fa-question-circle'
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'planned' => 'Planned',
            'completed' => 'Completed',
            'skipped' => 'Skipped',
            'missed' => 'Missed',
            default => 'Unknown'
        };
    }

    public function updateStatus($status, $userId = null)
    {
        $this->update([
            'status' => $status,
            'status_updated_at' => now(),
            'status_updated_by' => $userId ?? \Illuminate\Support\Facades\Auth::id(),
        ]);
    }
}
