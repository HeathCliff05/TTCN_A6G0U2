@props(['story', 'modifier' => ''])

@if (!empty($story['cover']))
    <span class="story-cover {{ $modifier }}" style="--cover-a:{{ $story['cover'][0] }};--cover-b:{{ $story['cover'][1] }}" aria-hidden="true">
        <span class="story-cover__title">{{ $story['title'] }}<small>{{ $story['genre'] }}</small></span>
    </span>
@else
    <span class="story-cover story-cover--fallback {{ $modifier }}" aria-hidden="true">
        <span class="story-cover__title">Bìa đang cập nhật</span>
    </span>
@endif
