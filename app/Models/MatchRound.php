<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\MatchVideo;

class MatchRound extends Model
{
    protected $fillable = [
        'match_id',
        'round_number',
        'name',
        'status',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(
            MartialArtsMatch::class,
            'match_id'
        );
    }

    public function videos(): HasMany
    {
        return $this->hasMany(
            MatchVideo::class,
            'match_round_id'
        )->orderBy('video_order');
    }
}
