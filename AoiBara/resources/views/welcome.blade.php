@extends('layouts.public', ['title' => 'AoiBara — Thế giới truyện của bạn'])
@section('content')
@php
    $visibleStories = fn () => \App\Models\Story::query()->where('visibility_status', 'visible')->with('genres');
    $recent = $visibleStories()->orderByDesc('id')->limit(6)->get();
    $popular = $visibleStories()->withSum(['chapters as published_views' => fn ($q) => $q->where('status', 'published')], 'views_count')
        ->orderByDesc('published_views')->orderByDesc('id')->limit(6)->get();
    $featured = $popular->first() ?? $recent->first();
    $genres = \App\Models\Genre::where('status', 'active')->orderBy('name')->get();
@endphp
<div class="home-scene">
<div class="page-wrap home-page">
    <section class="hero" aria-labelledby="home-heading">
        <div class="hero-copy">
            <span class="eyebrow">Một góc nhỏ của riêng bạn</span>
            <h1 id="home-heading">Tìm câu chuyện khiến bạn muốn ở lại.</h1>
            <p>Khám phá những thế giới mới, gặp những nhân vật đáng nhớ và tìm câu chuyện hợp với nhịp đọc của bạn.</p>
            <div class="hero-actions">
                <a class="ab-button" href="{{ route('stories.index') }}">Khám phá truyện →</a>
                <a class="ab-button ab-button--quiet" href="#recent-stories">Xem truyện mới</a>
            </div>
        </div>
        @if($featured)
        <div class="hero-art">
            <a class="home-cover-link" href="{{ route('stories.show', $featured) }}" aria-label="Xem {{ $featured->title }}">
                @include('components.stories.model-cover', ['story' => $featured, 'eager' => true])
            </a>
        </div>
        @endif
    </section>
    <section class="section-block" aria-labelledby="featured-heading">
        <div class="section-heading"><div><span class="eyebrow">Gợi ý dành cho bạn</span><h2 id="featured-heading">Truyện nổi bật</h2></div>
            @if($featured)<a class="text-link" href="{{ route('stories.show', $featured) }}">Xem chi tiết →</a>@endif
        </div>
        @if($featured)
        <article class="featured-card">
            <a class="home-cover-link" href="{{ route('stories.show', $featured) }}">@include('components.stories.model-cover', ['story' => $featured])</a>
            <div><span class="eyebrow">{{ $featured->genres->pluck('name')->implode(', ') }}</span>
                <h3>{{ $featured->title }}</h3><p>{{ $featured->description }}</p>
                <a class="ab-button ab-button--quiet" href="{{ route('stories.show', $featured) }}">Xem giới thiệu</a>
            </div>
        </article>
        @else <div class="empty-state">Chưa có truyện công khai.</div> @endif
    </section>
    @foreach([['id'=>'recent-stories','title'=>'Mới cập nhật','stories'=>$recent],['id'=>'popular-stories','title'=>'Được yêu thích','stories'=>$popular]] as $section)
    <section class="section-block" id="{{ $section['id'] }}">
        <div class="section-heading"><h2>{{ $section['title'] }}</h2><a class="text-link" href="{{ route('stories.index') }}">Xem tất cả →</a></div>
        <div class="story-grid">
        @forelse($section['stories'] as $story)
            <article class="story-card">
                <a class="home-cover-link" href="{{ route('stories.show', $story) }}">@include('components.stories.model-cover', ['story' => $story])</a>
                <h3><a href="{{ route('stories.show', $story) }}">{{ $story->title }}</a></h3>
                <div class="story-meta">{{ $story->genres->pluck('name')->implode(', ') }}</div>
            </article>
        @empty <div class="empty-state">Chưa có truyện trong mục này.</div> @endforelse
        </div>
    </section>
    @endforeach
    <section class="section-block"><div class="section-heading"><h2>Chọn theo thể loại</h2></div>
        <div class="genre-list">@foreach($genres as $genre)<a class="genre-chip" href="{{ route('stories.index', ['genre' => $genre->id]) }}">{{ $genre->name }}</a>@endforeach</div>
    </section>
</div>
</div>
@endsection
