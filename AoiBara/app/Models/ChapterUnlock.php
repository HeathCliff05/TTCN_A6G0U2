<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChapterUnlock extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'chapter_id',
        'coin_price',
    ];

    protected function casts(): array
    {
        return [
            'coin_price' => 'integer',
        ];
    }
}
