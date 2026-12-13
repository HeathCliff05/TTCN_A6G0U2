<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genre extends Model
{
    protected $fillable = [
        'name',
        'status',
    ];

    public function stories(): BelongsToMany
    {
        return $this->belongsToMany(Story::class, 'story_genre');
    }
}
