<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Review extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tour_id',
        'customer_id',
        'rating',
        'comment',
        'is_approved',
        'customer_review_link_id',
        'publication_consent_at',
        'admin_seen_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
        'created_at' => 'datetime',
        'publication_consent_at' => 'datetime',
        'admin_seen_at' => 'datetime',
    ];

    // ============================================================
    // Relationships
    // ============================================================

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function customerReviewLink(): BelongsTo
    {
        return $this->belongsTo(CustomerReviewLink::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(ReviewMedia::class)->orderBy('sort_order')->orderBy('id');
    }

    public function helpfulVotes(): HasMany
    {
        return $this->hasMany(ReviewHelpfulVote::class);
    }

    // ============================================================
    // Scopes
    // ============================================================

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }
}
