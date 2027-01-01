<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MartialArt extends Model
{
    protected $table = 'martial_arts';

    protected $fillable = [
        'code',
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
