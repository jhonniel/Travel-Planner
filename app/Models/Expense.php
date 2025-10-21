<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $table = 'expenses';

    protected $fillable = [
        'travel_id',
        'title',
        'description',
        'amount',
        'currency',
        'type',
        'category',
        'expense_date',
        'paid_by',
        'payer_id',
        'split_type',
        'split_meta',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
        'split_meta' => 'array',
    ];

    // Relationships
    public function travel()
    {
        return $this->belongsTo(Travel::class);
    }

    public function payer()
    {
        return $this->belongsTo(User::class, 'payer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function shares()
    {
        return $this->hasMany(ExpenseShare::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'expense_shares')
                    ->withPivot(['share_amount', 'paid_amount'])
                    ->withTimestamps();
    }

    public function importedFromItinerary()
    {
        return $this->hasOne(Itinerary::class, 'imported_expense_id');
    }

    // Helper methods
    public function getTotalOwedAttribute()
    {
        return $this->shares()->sum('share_amount');
    }

    public function getPaidAmountAttribute()
    {
        return $this->shares()->sum('paid_amount');
    }

    public function getRemainingAmountAttribute()
    {
        return $this->total_owed - $this->paid_amount;
    }

    public function isFullyPaid()
    {
        return $this->remaining_amount <= 0;
    }

    public function getFormattedAmountAttribute()
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }
}
