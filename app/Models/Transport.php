<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Transport extends Model
{
    use HasFactory;

    public const CATEGORIES = ['mpv', 'suv', 'van', 'luxury_van', 'minibus', 'bus', 'motorcycle'];

    protected $fillable = [
        'name', 'slug', 'category', 'seat_capacity', 'price_per_day', 'price_usd', 'image',
        'description', 'features', 'badge', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'seat_capacity' => 'integer',
            'price_per_day' => 'decimal:2',
            'price_usd' => 'decimal:2',
            'description' => 'array',
            'features' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): string
    {
        if (preg_match('#^https?://#i', $this->image) === 1) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'img/')) {
            return asset($this->image);
        }

        return Storage::disk('public')->url($this->image);
    }

    public function localizedDescription(): ?string
    {
        $description = $this->description ?? [];
        $locale = app()->getLocale();

        return $description[$locale] ?? $description['id'] ?? null;
    }

    public function formattedPrice(string $locale): string
    {
        if ($locale === 'en') {
            return $this->price_usd === null
                ? 'Price on Request'
                : '$'.number_format((float) $this->price_usd, 2, '.', ',');
        }

        return 'Rp '.number_format((float) $this->price_per_day, 0, ',', '.');
    }

    /** @return array<int, string> */
    public function localizedFeatures(): array
    {
        $features = $this->features ?? [];
        $locale = app()->getLocale();
        $localized = $features[$locale] ?? $features['id'] ?? [];

        return is_array($localized) ? array_values(array_filter($localized, 'is_string')) : [];
    }
}
