<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'title',
        'chapter_number',
        'content',
        'pending_content',
        'is_vip',
        'coin_price',
        'views_count',
        'approval_status',
        'edit_status',
    ];

    protected function casts(): array
    {
        return [
            'is_vip' => 'boolean',
            'chapter_number' => 'integer',
            'coin_price' => 'integer',
            'views_count' => 'integer',
        ];
    }
}
