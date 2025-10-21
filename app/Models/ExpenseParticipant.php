<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseParticipant extends Model
{
    use HasFactory;

    protected $table = 'expense_participants';

    protected $fillable = [
        'expense_id',
        'user_id',
        'amount_owed',
        'is_paid',
        'paid_at',
    ];

    protected $casts = [
        'amount_owed' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    // Relationships
    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function getFormattedAmountAttribute()
    {
        return $this->expense->currency . ' ' . number_format($this->amount_owed, 2);
    }
}
