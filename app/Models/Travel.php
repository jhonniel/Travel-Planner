<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Travel extends Model
{
    use HasFactory;

    protected $table = 'travels';

    protected $fillable = [
        'title',
        'description',
        'destination',
        'start_date',
        'end_date',
        'budget',
        'status',
        'created_by',
        'is_public',
        'cover_image',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'is_public' => 'boolean',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Removed collaborators() method as we're using travel_user pivot table

    public function users()
    {
        return $this->belongsToMany(User::class, 'travel_user')
                    ->withPivot(['role', 'accepted', 'joined_at'])
                    ->withTimestamps();
    }

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class)->orderBy('date')->orderBy('start_time');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    // Helper methods
    public function getTotalExpensesAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    public function getRemainingBudgetAttribute()
    {
        return $this->budget ? $this->budget - $this->total_expenses : 0;
    }

    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function isOwner($userId)
    {
        return $this->created_by === $userId;
    }

    public function isCollaborator($userId)
    {
        return $this->users()->where('user_id', $userId)->where('accepted', true)->exists();
    }

    public function canUserAccess($userId)
    {
        return $this->isOwner($userId) || $this->isCollaborator($userId) || $this->is_public;
    }

    public function canUserEdit($userId)
    {
        // Owner can always edit
        if ($this->isOwner($userId)) {
            return true;
        }

        // Check if user is an editor
        return $this->users()->where('user_id', $userId)
            ->where('accepted', true)
            ->where('travel_user.role', 'editor')
            ->exists();
    }

    public function canUserAdd($userId)
    {
        // Owner can always add
        if ($this->isOwner($userId)) {
            return true;
        }

        // Editors can add (itinerary items, expenses, etc.)
        return $this->users()->where('user_id', $userId)
            ->where('accepted', true)
            ->where('travel_user.role', 'editor')
            ->exists();
    }

    public function getUserRole($userId)
    {
        if ($this->isOwner($userId)) {
            return 'owner';
        }

        $collaboration = $this->users()->where('user_id', $userId)
            ->where('accepted', true)
            ->first();

        return $collaboration ? $collaboration->pivot->role : null;
    }

    public function isViewer($userId)
    {
        return $this->users()->where('user_id', $userId)
            ->where('accepted', true)
            ->where('travel_user.role', 'viewer')
            ->exists();
    }

    public function isEditor($userId)
    {
        return $this->users()->where('user_id', $userId)
            ->where('accepted', true)
            ->where('travel_user.role', 'editor')
            ->exists();
    }
}
