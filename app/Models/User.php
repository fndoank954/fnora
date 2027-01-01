<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'max_athletes',
        'theme',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'max_athletes' => 'integer',
        ];
    }

    public function getCodeAttribute(): string
    {
        $prefix = match ($this->role) {
            'pelatih' => 'CCH',
            'admin' => 'ADM',
            default => 'ATL',
        };

        return sprintf('%s-%03d', $prefix, $this->id);
    }

    public function coachingAsAthlete(): HasMany
    {
        return $this->hasMany(CoachingRelation::class, 'athlete_id');
    }

    public function coachingAsCoach(): HasMany
    {
        return $this->hasMany(CoachingRelation::class, 'coach_id');
    }

    public function analyses(): HasMany
    {
        return $this->hasMany(MatchAnalysis::class, 'user_id');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(MartialArtsMatch::class, 'owner_id');
    }
}
