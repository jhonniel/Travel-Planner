<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'type',
        'status',
        'amount',
        'currency',
        'reference_number',
        'description',
        'admin_notes',
        'approved_by',
        'approved_at',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'metadata' => 'array',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Helper methods
    public function approve(User $admin, ?string $notes = null): void
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $admin->id,
            'approved_at' => now(),
            'admin_notes' => $notes,
        ]);

        // Add credits to wallet if it's a top-up
        if ($this->type === 'topup') {
            $this->wallet->balance += $this->amount;
            $this->wallet->last_activity_at = now();
            $this->wallet->save();
        }
    }

    public function reject(User $admin, ?string $notes = null): void
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $admin->id,
            'approved_at' => now(),
            'admin_notes' => $notes,
        ]);
    }

    public function getFormattedAmountAttribute(): string
    {
        return \App\Helpers\CurrencyHelper::format($this->amount, $this->currency);
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            'completed' => 'blue',
            'failed' => 'gray',
            default => 'gray'
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match($this->status) {
            'pending' => 'fas fa-clock',
            'approved' => 'fas fa-check-circle',
            'rejected' => 'fas fa-times-circle',
            'completed' => 'fas fa-check-double',
            'failed' => 'fas fa-exclamation-triangle',
            default => 'fas fa-question-circle'
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            'topup' => 'fas fa-plus-circle',
            'expense' => 'fas fa-minus-circle',
            'refund' => 'fas fa-undo',
            'bonus' => 'fas fa-gift',
            'penalty' => 'fas fa-exclamation-triangle',
            default => 'fas fa-exchange-alt'
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'topup' => 'green',
            'expense' => 'red',
            'refund' => 'blue',
            'bonus' => 'purple',
            'penalty' => 'orange',
            default => 'gray'
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'topup' => 'Credit Top-up',
            'expense' => 'Expense',
            'refund' => 'Refund',
            'bonus' => 'Bonus',
            'penalty' => 'Penalty',
            default => 'Transaction'
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'completed' => 'Completed',
            'failed' => 'Failed',
            default => 'Unknown'
        };
    }
}
