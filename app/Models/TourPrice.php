<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourPrice extends Model
{
    public const CATEGORY_WNI = 'wni';

    public const CATEGORY_WNA = 'wna';

    public static function categoryForLocale(string $locale): string
    {
        return $locale === 'en' ? self::CATEGORY_WNA : self::CATEGORY_WNI;
    }

    protected $fillable = [
        'tour_id',
        'category',
        'amount',
        'original_amount',
        'amount_usd',
        'original_amount_usd',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'original_amount' => 'decimal:2',
        'amount_usd' => 'decimal:2',
        'original_amount_usd' => 'decimal:2',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function amountForLocale(string $locale): ?string
    {
        $amount = $locale === 'en' ? $this->amount_usd : $this->amount;

        return $amount === null ? null : (string) $amount;
    }

    public function originalAmountForLocale(string $locale): ?string
    {
        $amount = $locale === 'en' ? $this->original_amount_usd : $this->original_amount;

        return $amount === null ? null : (string) $amount;
    }

    public function formatAmountForLocale(float|string|null $amount, string $locale): ?string
    {
        if ($amount === null) {
            return null;
        }

        if ($locale === 'en') {
            return '$'.number_format((float) $amount, 2, '.', ',');
        }

        return 'Rp'.number_format((float) $amount, 0, ',', '.');
    }

    public function getActiveAmountAttribute(): ?string
    {
        return $this->amountForLocale(app()->getLocale());
    }

    public function getActiveOriginalAmountAttribute(): ?string
    {
        return $this->originalAmountForLocale(app()->getLocale());
    }

    public function getFormattedAmountAttribute(): string
    {
        return $this->formatAmountForLocale($this->active_amount, app()->getLocale()) ?? '';
    }

    public function getFormattedOriginalAmountAttribute(): string
    {
        return $this->formatAmountForLocale($this->active_original_amount, app()->getLocale()) ?? '';
    }

    public function getFormattedAmountForLocaleAttribute(): string
    {
        return $this->formatted_amount;
    }

    public function getFormattedOriginalAmountForLocaleAttribute(): string
    {
        return $this->formatted_original_amount;
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->active_original_amount !== null
            && $this->active_amount !== null
            && (float) $this->active_original_amount > (float) $this->active_amount;
    }
}
