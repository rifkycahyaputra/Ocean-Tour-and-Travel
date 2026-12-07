<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourItinerary extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tour_id',
        'day_number',
        'title',
        'title_en',
        'description',
        'description_en',
    ];

    protected $casts = [
        'day_number' => 'integer',
    ];

    // ============================================================
    // Relationships
    // ============================================================

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function getLocalizedTitleAttribute(): string
    {
        if (app()->getLocale() === 'en') {
            return filled($this->title_en) ? $this->title_en : __('tour_detail.english_content_coming_soon');
        }

        return $this->title;
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        if (app()->getLocale() === 'en') {
            return filled($this->description_en) ? $this->description_en : __('tour_detail.english_content_coming_soon');
        }

        return $this->description ?? '';
    }
}
