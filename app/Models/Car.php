<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Car extends Model
{
    protected $fillable = [
        'team_id',
        'make',
        'model',
        'year',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
