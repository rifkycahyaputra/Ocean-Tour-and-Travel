<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tour extends Model
{
    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'destination',
        'short_description',
        'short_description_en',
        'description',
        'description_en',
        'image_url',
        'duration',
        'duration_en',
        'price',
        'original_price',
        'max_pax',
        'badge',
        'badge_en',
        'includes',
        'includes_en',
        'excludes',
        'excludes_en',
        'rating',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_active' => 'boolean',
        'max_pax' => 'integer',
    ];

    // ============================================================
    // Accessors
    // ============================================================

    /** Kembalikan includes sebagai array */
    public function getIncludesArrayAttribute(): array
    {
        return array_map('trim', explode(',', $this->includes ?? ''));
    }

    /** Cek apakah ada diskon */
    public function getHasDiscountAttribute(): bool
    {
        return ! empty($this->original_price) && $this->original_price > $this->price;
    }

    /** Persentase diskon */
    public function getDiscountPercentAttribute(): int
    {
        if (! $this->has_discount) {
            return 0;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }

    /** Format harga Rupiah */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function getFormattedOriginalPriceAttribute(): string
    {
        return 'Rp '.number_format($this->original_price, 0, ',', '.');
    }

    // ============================================================
    // Relationships
    // ============================================================

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function customerReviewLinks(): HasMany
    {
        return $this->hasMany(CustomerReviewLink::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(TourPrice::class);
    }

    public function wniPrice(): HasOne
    {
        return $this->hasOne(TourPrice::class)->where('category', TourPrice::CATEGORY_WNI);
    }

    public function wnaPrice(): HasOne
    {
        return $this->hasOne(TourPrice::class)->where('category', TourPrice::CATEGORY_WNA);
    }

    public function getActivePriceAttribute(): ?TourPrice
    {
        $locale = request()->route('locale');
        if (! is_string($locale) || ! in_array($locale, ['id', 'en'], true)) {
            return null;
        }

        $category = TourPrice::categoryForLocale($locale);

        if (! $this->relationLoaded('prices')) {
            return null;
        }

        $price = $this->prices->firstWhere('category', $category);

        return $price?->amountForLocale($locale) !== null ? $price : null;
    }

    public function getLocalizedNameAttribute(): string
    {
        return $this->localizedValue($this->name_en, $this->name);
    }

    public function getLocalizedShortDescriptionAttribute(): string
    {
        return $this->localizedValue($this->short_description_en, $this->short_description);
    }

    public function getLocalizedDescriptionAttribute(): ?string
    {
        if (app()->getLocale() === 'en') {
            return filled($this->description_en) ? $this->description_en : __('tour_detail.english_content_coming_soon');
        }

        return $this->description;
    }

    public function getLocalizedDurationAttribute(): string
    {
        return $this->localizedValue($this->duration_en, $this->duration);
    }

    public function getLocalizedBadgeAttribute(): ?string
    {
        return $this->localizedNullableValue($this->badge_en, $this->badge);
    }

    public function getLocalizedIncludesAttribute(): string
    {
        return $this->localizedValue($this->includes_en, $this->includes);
    }

    public function getLocalizedExcludesAttribute(): ?string
    {
        return $this->localizedNullableValue($this->excludes_en, $this->excludes);
    }

    private function localizedValue(?string $englishValue, ?string $indonesianValue): string
    {
        if (app()->getLocale() === 'en') {
            return filled($englishValue) ? $englishValue : __('tour_detail.english_content_coming_soon');
        }

        return $indonesianValue ?? '';
    }

    private function localizedNullableValue(?string $englishValue, ?string $indonesianValue): ?string
    {
        if (app()->getLocale() === 'en') {
            if (filled($englishValue)) {
                return $englishValue;
            }

            return filled($indonesianValue) ? __('tour_detail.english_content_coming_soon') : null;
        }

        return $indonesianValue;
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(TourItinerary::class)->orderBy('day_number')->orderBy('id');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(TourGallery::class)->orderBy('sort_order')->orderBy('id');
    }

    // ============================================================
    // Scopes
    // ============================================================

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeDestination(Builder $query, string $destination): Builder
    {
        return $query->where('destination', strtolower($destination));
    }

    public function scopeSearch(Builder $query, string $keyword): Builder
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
                ->orWhere('short_description', 'like', "%{$keyword}%")
                ->orWhere('destination', 'like', "%{$keyword}%");
        });
    }

    // ============================================================
    // Route model binding — pakai slug
    // ============================================================

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
