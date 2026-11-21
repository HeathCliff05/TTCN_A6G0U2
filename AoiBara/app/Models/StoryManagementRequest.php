<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryManagementRequest extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'story_id',
        'author_id',
        'type',
        'reason',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }
}
