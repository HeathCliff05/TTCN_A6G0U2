<?php

$catalog = require __DIR__ . '/stories.php';
$stories = $catalog['stories'];
$featured = $stories[1];
$featured['label'] = 'Truyện nổi bật';

$recent = array_map(static function (array $story): array {
    $story['detail'] = $story['update_label'];

    return $story;
}, array_slice($stories, 0, 6));

$popularStories = $stories;
usort($popularStories, static fn (array $first, array $second): int => $second['read_count_sample'] <=> $first['read_count_sample']);
$popular = array_map(static function (array $story): array {
    $story['detail'] = $story['status_label'];

    return $story;
}, array_slice($popularStories, 0, 6));

return [
    'featured' => $featured,
    'recent' => $recent,
    'popular' => $popular,
    'genres' => $catalog['genres'],
];
