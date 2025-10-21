<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelCollaborator extends Model
{
    use HasFactory;

    protected $table = 'travel_collaborators';

    protected $fillable = [
        'travel_id',
        'user_id',
        'role',
        'is_accepted',
        'invited_at',
        'accepted_at',
    ];

    protected $casts = [
        'is_accepted' => 'boolean',
        'invited_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    // Relationships
    public function travel()
    {
        return $this->belongsTo(Travel::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isMember()
    {
        return $this->role === 'member';
    }
}
