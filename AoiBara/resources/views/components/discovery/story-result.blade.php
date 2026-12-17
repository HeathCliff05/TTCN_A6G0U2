@props(['story', 'mode' => 'guest'])

@php($storyParams = array_merge(['story' => $story['slug']], $mode === 'reader' ? ['preview' => 'reader'] : []))

<a class="discovery-result" href="{{ route('story.show', $storyParams) }}">
    @if (!empty($story['cover']))
        <span class="story-cover discovery-result__cover" style="--cover-a:{{ $story['cover'][0] }};--cover-b:{{ $story['cover'][1] }}" aria-hidden="true">
            <span class="story-cover__title">{{ $story['title'] }}</span>
        </span>
    @else
        <span class="story-cover story-cover--fallback discovery-result__cover" aria-hidden="true">
            <span class="story-cover__title">Bìa đang cập nhật</span>
        </span>
    @endif

    <span class="discovery-result__body">
        <span class="discovery-result__title">{{ $story['title'] }}</span>
        <span class="discovery-result__credit">{{ $story['credit_name'] }} <span aria-hidden="true">·</span> {{ $story['genre'] }}</span>
        <span class="discovery-result__badge">{{ $story['status_label'] }}@if ($story['has_vip_sample']) <span aria-hidden="true">·</span> Có chương VIP @endif</span>
        <span class="discovery-result__summary">{{ $story['summary'] }}</span>
        <span class="discovery-result__metadata">◉ {{ $story['reads_label'] }} lượt đọc mẫu <span aria-hidden="true">·</span> {{ $story['chapter_count_sample'] }} chương mẫu</span>
    </span>
    <span class="discovery-result__arrow" aria-hidden="true">→</span>
</a>
