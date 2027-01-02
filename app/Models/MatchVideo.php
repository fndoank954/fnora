<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\MatchRound;

class MatchVideo extends Model
{
    protected $fillable = [
        'match_round_id',
        'video_order',
        'source_type',
        'video_url',
        'original_filename',
        'file_path',
        'disk',
        'video_mime',
        'video_size',
        'duration_seconds',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'video_order' => 'integer',
            'video_size' => 'integer',
            'duration_seconds' => 'integer',
        ];
    }

    public function round(): BelongsTo
    {
        return $this->belongsTo(
            MatchRound::class,
            'match_round_id'
        );
    }
}
