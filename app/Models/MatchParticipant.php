<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchParticipant extends Model
{
    protected $fillable = [
        'match_id',
        'user_id',
        'corner',
        'participant_number',
        'name',
        'is_owner',
    ];

    protected function casts(): array
    {
        return [
            'is_owner' => 'boolean',
            'participant_number' => 'integer',
        ];
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(
            MartialArtsMatch::class,
            'match_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
