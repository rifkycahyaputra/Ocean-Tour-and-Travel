<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourGallery extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tour_id',
        'image_url',
        'caption',
        'caption_en',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    // ============================================================
    // Relationships
    // ============================================================

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function getLocalizedCaptionAttribute(): ?string
    {
        if (app()->getLocale() === 'en') {
            if (filled($this->caption_en)) {
                return $this->caption_en;
            }

            return filled($this->caption)
                ? __('tour_detail.english_content_coming_soon')
                : null;
        }

        return $this->caption;
    }
}
