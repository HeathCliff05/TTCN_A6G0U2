<?php

$catalog = require __DIR__ . '/stories.php';
$reader = require __DIR__ . '/reader.php';
$chapters = [];

foreach (array_slice($catalog['stories'], 0, 3) as $story) {
    for ($number = 1; $number <= min(8, $story['chapter_count_sample']); $number++) {
        $chapters[] = [
            'id' => count($chapters) + 1,
            'story_slug' => $story['slug'],
            'story_title' => $story['title'],
            'number' => $number,
            'title' => $reader['chapter_titles'][$number] ?? 'Những điều chưa kể',
            'access_sample' => $number > 6 ? 'VIP · mẫu' : 'Miễn phí · mẫu',
            'price_sample' => $number > 6 ? 'Chưa có giá mẫu' : '—',
            'visibility_sample' => 'Đang hiển thị · mẫu',
        ];
    }
}

return [
    'stories' => $catalog['stories'],
    'genres' => $catalog['genres'],
    'chapters' => $chapters,
];
