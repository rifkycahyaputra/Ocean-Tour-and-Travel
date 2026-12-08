<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomerReviewLink extends Model
{
    protected $fillable = ['tour_id', 'token_hash', 'used_at'];

    protected $hidden = ['token_hash'];

    protected $casts = ['used_at' => 'datetime'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
