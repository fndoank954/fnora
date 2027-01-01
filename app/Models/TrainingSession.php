<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingSession extends Model
{
    protected $fillable = [
        'training_program_id',
        'day_name',
        'time_slot',
        'exercise_name',
        'instructions',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }

    public function completions(): HasMany
    {
        return $this->hasMany(TrainingCompletion::class, 'training_session_id');
    }

    public function isCompletedBy(int $athleteId): bool
    {
        return $this->completions
            ->firstWhere('athlete_id', $athleteId)
            ?->is_completed ?? false;
    }
}
