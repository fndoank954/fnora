<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingProgram extends Model
{
    protected $fillable = [
        'owner_id',
        'type',
        'title',
        'notes',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function athletes(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'training_program_athletes',
            'training_program_id',
            'athlete_id'
        )->withTimestamps();
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(TrainingSession::class, 'training_program_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
