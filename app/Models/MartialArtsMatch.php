<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\MatchRound;

class MartialArtsMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'owner_id',
        'title',
        'discipline',
        'match_date',
        'venue',
        'video_path',
        'original_filename',
        'video_mime',
        'video_size',
        'duration_seconds',
        'status',
        'selected_corner',
    ];

    protected function casts(): array
    {
        return [
            'match_date' => 'date',
            'video_size' => 'integer',
            'duration_seconds' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(MatchParticipant::class, 'match_id');
    }
    public function rounds(): HasMany
{
    return $this->hasMany(
        MatchRound::class,
        'match_id'
    )->orderBy('round_number');
}
}
