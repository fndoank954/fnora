<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalysisComment extends Model
{
    protected $fillable = [
        'match_analysis_id',
        'coach_id',
        'comment',
        'reference_seconds',
    ];

    protected function casts(): array
    {
        return [
            'reference_seconds' => 'decimal:2',
        ];
    }

    public function analysis(): BelongsTo
    {
        return $this->belongsTo(MatchAnalysis::class, 'match_analysis_id');
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }
}
