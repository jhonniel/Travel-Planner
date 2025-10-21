<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'currency',
        'is_active',
        'last_activity_at',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'is_active' => 'boolean',
        'last_activity_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(CreditTransaction::class);
    }

    // Helper methods
    public function canAfford(float $amount): bool
    {
        return $this->balance >= $amount;
    }

    public function addCredits(float $amount, ?string $description = null): CreditTransaction
    {
        $this->balance += $amount;
        $this->last_activity_at = now();
        $this->save();

        return $this->transactions()->create([
            'user_id' => $this->user_id,
            'type' => 'topup',
            'status' => 'completed',
            'amount' => $amount,
            'currency' => $this->currency,
            'reference_number' => $this->generateReferenceNumber(),
            'description' => $description ?? 'Credit top-up',
        ]);
    }

    public function deductCredits(float $amount, ?string $description = null): CreditTransaction
    {
        if (!$this->canAfford($amount)) {
            throw new \Exception('Insufficient wallet balance');
        }

        $this->balance -= $amount;
        $this->last_activity_at = now();
        $this->save();

        return $this->transactions()->create([
            'user_id' => $this->user_id,
            'type' => 'expense',
            'status' => 'completed',
            'amount' => -$amount, // Negative amount for deduction
            'currency' => $this->currency,
            'reference_number' => $this->generateReferenceNumber(),
            'description' => $description ?? 'Credit deduction',
        ]);
    }

    public function requestTopUp(float $amount, ?string $description = null): CreditTransaction
    {
        return $this->transactions()->create([
            'user_id' => $this->user_id,
            'type' => 'topup',
            'status' => 'pending',
            'amount' => $amount,
            'currency' => $this->currency,
            'reference_number' => $this->generateReferenceNumber(),
            'description' => $description ?? 'Credit top-up request',
        ]);
    }

    private function generateReferenceNumber(): string
    {
        return 'TXN' . date('Ymd') . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
    }

    public function getFormattedBalanceAttribute(): string
    {
        return \App\Helpers\CurrencyHelper::format($this->balance, $this->currency);
    }
}
