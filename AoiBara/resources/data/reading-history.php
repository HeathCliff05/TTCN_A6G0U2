<?php

$catalog = require __DIR__ . '/stories.php';
$stories = array_slice($catalog['stories'], 0, 5);

return array_map(static function (array $story, int $index): array {
    return [
        'story' => $story,
        'chapter' => max(1, 12 - $index),
        'read_ago' => ($index + 1) . ' ngày trước',
        'progress_sample' => 28 + ($index * 12),
    ];
}, $stories, array_keys($stories));
