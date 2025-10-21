<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Lent extends Model
{
    use HasFactory;

    protected $fillable = [
        'lender_id',
        'borrower_id',
        'amount',
        'currency',
        'description',
        'purpose',
        'loan_date',
        'due_date',
        'status',
        'paid_amount',
        'notes',
        'payment_history',
        'pending_payment_amount',
        'pending_payment_notes',
        'pending_payment_date',
        'has_pending_payment',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'pending_payment_amount' => 'decimal:2',
        'pending_payment_date' => 'datetime',
        'payment_history' => 'array',
    ];

    /**
     * Get the lender (user who lent the money)
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lender_id');
    }

    /**
     * Get the borrower (user who borrowed the money)
     */
    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    /**
     * Get the remaining amount to be paid
     */
    public function getRemainingAmountAttribute(): float
    {
        return $this->amount - $this->paid_amount;
    }

    /**
     * Get the progress percentage
     */
    public function getProgressPercentageAttribute(): float
    {
        if ($this->amount == 0) return 0;
        return ($this->paid_amount / $this->amount) * 100;
    }

    /**
     * Check if the lent amount is overdue
     */
    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date &&
               $this->due_date->isPast() &&
               $this->status === 'active' &&
               $this->remaining_amount > 0;
    }

    /**
     * Get formatted amount with currency
     */
    public function getFormattedAmountAttribute(): string
    {
        return \App\Helpers\CurrencyHelper::format($this->amount, $this->currency);
    }

    /**
     * Get formatted remaining amount with currency
     */
    public function getFormattedRemainingAmountAttribute(): string
    {
        return \App\Helpers\CurrencyHelper::format($this->remaining_amount, $this->currency);
    }

    /**
     * Get formatted paid amount with currency
     */
    public function getFormattedPaidAmountAttribute(): string
    {
        return \App\Helpers\CurrencyHelper::format($this->paid_amount, $this->currency);
    }

    /**
     * Scope for active lent amounts
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for overdue lent amounts
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'active')
                    ->where('due_date', '<', now())
                    ->whereRaw('amount > paid_amount');
    }

    /**
     * Scope for lent amounts where user is the lender
     */
    public function scopeWhereLender($query, $userId)
    {
        return $query->where('lender_id', $userId);
    }

    /**
     * Scope for lent amounts where user is the borrower
     */
    public function scopeWhereBorrower($query, $userId)
    {
        return $query->where('borrower_id', $userId);
    }

    /**
     * Add a payment to the lent amount
     */
    public function addPayment($amount, $notes = null)
    {
        $this->paid_amount += $amount;

        // Add to payment history
        $history = $this->payment_history ?? [];
        $history[] = [
            'amount' => $amount,
            'date' => now()->toDateString(),
            'notes' => $notes,
        ];
        $this->payment_history = $history;

        // Update status if fully paid
        if ($this->paid_amount >= $this->amount) {
            $this->status = 'paid';
        }

        $this->save();
    }

    /**
     * Record a pending payment (waiting for lender confirmation)
     */
    public function recordPendingPayment($amount, $notes = null)
    {
        $this->pending_payment_amount = $amount;
        $this->pending_payment_notes = $notes;
        $this->pending_payment_date = now();
        $this->has_pending_payment = true;
        $this->save();
    }

    /**
     * Confirm a pending payment (lender approves the payment)
     */
    public function confirmPendingPayment()
    {
        if (!$this->has_pending_payment) {
            return false;
        }

        // Add the pending payment to the actual paid amount
        $this->paid_amount += $this->pending_payment_amount;

        // Add to payment history
        $history = $this->payment_history ?? [];
        $history[] = [
            'amount' => $this->pending_payment_amount,
            'date' => $this->pending_payment_date->toDateString(),
            'notes' => $this->pending_payment_notes,
            'confirmed' => true,
            'confirmed_at' => now()->toDateString(),
        ];
        $this->payment_history = $history;

        // Clear pending payment
        $this->pending_payment_amount = 0;
        $this->pending_payment_notes = null;
        $this->pending_payment_date = null;
        $this->has_pending_payment = false;

        // Update status if fully paid
        if ($this->paid_amount >= $this->amount) {
            $this->status = 'paid';
        }

        $this->save();
        return true;
    }

    /**
     * Reject a pending payment (lender rejects the payment)
     */
    public function rejectPendingPayment()
    {
        if (!$this->has_pending_payment) {
            return false;
        }

        // Clear pending payment without adding to paid amount
        $this->pending_payment_amount = 0;
        $this->pending_payment_notes = null;
        $this->pending_payment_date = null;
        $this->has_pending_payment = false;

        $this->save();
        return true;
    }

    /**
     * Get formatted pending payment amount with currency
     */
    public function getFormattedPendingPaymentAmountAttribute(): string
    {
        return \App\Helpers\CurrencyHelper::format($this->pending_payment_amount, $this->currency);
    }

    /**
     * Get total amount lent by a user
     */
    public static function getTotalLentByUser($userId): float
    {
        return static::whereLender($userId)
                    ->where('status', 'active')
                    ->sum('amount');
    }

    /**
     * Get total amount borrowed by a user
     */
    public static function getTotalBorrowedByUser($userId): float
    {
        return static::whereBorrower($userId)
                    ->where('status', 'active')
                    ->sum('amount');
    }

    /**
     * Get total remaining debt for a user
     */
    public static function getTotalDebtForUser($userId): float
    {
        return static::whereBorrower($userId)
                    ->where('status', 'active')
                    ->sum(\DB::raw('amount - paid_amount'));
    }

    /**
     * Get total amount to be received by a user
     */
    public static function getTotalToReceiveForUser($userId): float
    {
        return static::whereLender($userId)
                    ->where('status', 'active')
                    ->sum(\DB::raw('amount - paid_amount'));
    }
}
