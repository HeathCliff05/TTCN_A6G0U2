<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    protected $fillable = [
        'story_id',
        'title',
        'chapter_number',
        'content',
        'is_vip',
        'coin_price',
        'views_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'chapter_number' => 'integer',
            'is_vip' => 'boolean',
            'coin_price' => 'integer',
            'views_count' => 'integer',
        ];
    }

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class);
    }

    public function chapterUnlocks(): HasMany
    {
        return $this->hasMany(ChapterUnlock::class);
    }

    public function coinTransactions(): HasMany
    {
        return $this->hasMany(CoinTransaction::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
