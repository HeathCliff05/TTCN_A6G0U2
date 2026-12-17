<?php

$catalog = require __DIR__ . '/stories.php';

return array_map(static function (array $story, int $index): array {
    return [
        'story' => $story,
        'chapter' => 20 - $index,
        'is_new_sample' => $index < 2,
        'received_ago' => ($index + 1) . ' giờ trước',
    ];
}, array_slice($catalog['stories'], 0, 5), array_keys(array_slice($catalog['stories'], 0, 5)));
