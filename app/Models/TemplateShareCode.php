<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TemplateShareCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'share_code',
        'is_active',
        'max_uses',
        'used_count',
        'expires_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the template that owns this share code.
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(TravelTemplate::class);
    }

    /**
     * Generate a unique share code.
     */
    public static function generateShareCode(): string
    {
        do {
            $code = strtoupper(Str::random(12));
        } while (self::where('share_code', $code)->exists());

        return $code;
    }

    /**
     * Check if the share code is valid for use.
     */
    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    /**
     * Increment the used count.
     */
    public function incrementUsedCount(): void
    {
        $this->increment('used_count');
    }

    /**
     * Create a share code for a template.
     */
    public static function createForTemplate(TravelTemplate $template, array $options = []): self
    {
        return self::create([
            'template_id' => $template->id,
            'share_code' => self::generateShareCode(),
            'is_active' => $options['is_active'] ?? true,
            'max_uses' => $options['max_uses'] ?? null,
            'expires_at' => $options['expires_at'] ?? null,
        ]);
    }
}
