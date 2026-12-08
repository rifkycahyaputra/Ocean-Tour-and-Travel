<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewHelpfulVote extends Model
{
    public $timestamps = false;

    protected $fillable = ['review_id', 'voter_hash'];

    protected $hidden = ['voter_hash'];

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }
}
