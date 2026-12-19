@php
    $cover = $story->cover_image;
    $coverUrl = $cover ? (str_starts_with($cover, 'demo/') ? asset($cover) : asset('storage/' . $cover)) : null;
@endphp
@if($coverUrl)
    <img class="model-cover {{ $modifier ?? '' }}" src="{{ $coverUrl }}" alt="{{ $story->title }}" loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
@endif
<span class="model-cover model-cover--empty {{ $modifier ?? '' }}" @if($coverUrl) hidden @endif>Bìa đang cập nhật</span>
