<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ReviewMedia extends Model
{
    protected $fillable = [
        'review_id', 'type', 'path', 'thumbnail_path', 'mime_type',
        'file_size_bytes', 'duration_seconds', 'sort_order',
    ];

    protected $casts = ['file_size_bytes' => 'integer', 'duration_seconds' => 'integer', 'sort_order' => 'integer'];

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk(config('reviews.media_disk'))->url($this->path);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->thumbnail_path !== null) {
            return Storage::disk(config('reviews.media_disk'))->url($this->thumbnail_path);
        }

        return $this->type === 'video' ? asset('img/customer-review-video-placeholder.svg') : null;
    }
}
