<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MatchAnalysis extends Model
{
    protected $fillable = [
        'match_id',
        'user_id',
        'title',
        'martial_art_id',
        'weight_class_id',
        'athlete_weight',
        'opponent_weight',
        'match_date',
        'selected_participant_ids',
        'selected_video_ids',
        'round_markers',
        'skill_level',
        'analysis_mode',
        'status',
        'result_data',
    ];

    protected function casts(): array
    {
        return [
            'selected_participant_ids' => 'array',
            'selected_video_ids' => 'array',
            'round_markers' => 'array',
            'result_data' => 'array',
            'match_date' => 'date',
            'athlete_weight' => 'decimal:2',
            'opponent_weight' => 'decimal:2',
        ];
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(MartialArtsMatch::class, 'match_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function martialArt(): BelongsTo
    {
        return $this->belongsTo(MartialArt::class, 'martial_art_id');
    }

    public function weightClass(): BelongsTo
    {
        return $this->belongsTo(WeightClass::class, 'weight_class_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(AnalysisComment::class, 'match_analysis_id')->latest();
    }
}
