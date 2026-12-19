@extends('layouts.public', ['title' => $story->title . ' — AoiBara'])
@section('content')
<div class="page-wrap story-detail-page">
    <nav class="breadcrumbs"><a href="{{ route('stories.index') }}">Khám phá</a><span>/</span><span>{{ $story->title }}</span></nav>
    @if(session('error')) <div class="ui-alert" role="alert">{{ session('error') }}</div> @endif
    <section class="story-detail-card">
        @include('components.stories.model-cover', ['modifier' => 'story-detail-cover', 'eager' => true])
        <div class="story-detail-copy">
            @include('components.stories.status', ['status' => $story->publication_status])
            @if($isAdmin && $story->visibility_status === 'hidden') <span class="chapter-label chapter-label--hidden">Đang ẩn</span> @endif
            <h1>{{ $story->title }}</h1>
            <p class="story-credit">Tác giả · {{ $story->author_name ?: 'Chưa cập nhật' }}</p>
            <div class="genre-list">@foreach($story->genres as $genre)<a class="genre-chip" href="{{ route('stories.index', ['genre' => $genre->id]) }}">{{ $genre->name }}</a>@endforeach</div>
            <p class="story-summary">{{ $story->description }}</p>
            <div class="story-detail-stats"><span>{{ $chapters->count() }} chương</span><span>{{ number_format($chapters->sum('views_count')) }} lượt xem</span></div>
            <div class="hero-actions">
                @if($chapters->isNotEmpty()) <a class="ab-button" href="{{ route('reading.show', [$story, $chapters->first()]) }}">Đọc từ đầu →</a> @endif
                @if($lastReadChapter) <a class="ab-button ab-button--quiet" href="{{ route('reading.show', [$story, $lastReadChapter]) }}">Đọc tiếp chương {{ $lastReadChapter->chapter_number }}</a> @endif
                @if($isAdmin) <a class="ab-button ab-button--quiet" href="{{ route('admin.stories.chapters.index', $story) }}">Quản lý chương</a> @endif
            </div>
        </div>
    </section>
    <section class="section-block">
        <div class="section-heading"><h2>Danh sách chương</h2></div>
        <div class="chapter-list">
            @forelse($chapters as $chapter)
                <a class="chapter-row" href="{{ route($chapter->is_vip && !($chapter->is_unlocked ?? false) && auth()->check() && auth()->user()->role === 'reader' ? 'chapter-unlocks.create' : 'reading.show', [$story, $chapter]) }}">
                    <span><strong>Chương {{ $chapter->chapter_number }}</strong><small>{{ $chapter->title }}</small></span>
                    <span class="chapter-label">{{ $chapter->is_vip ? (($chapter->is_unlocked ?? false) ? 'VIP · Đã mở khóa' : 'VIP · ' . $chapter->coin_price . ' xu') : 'Miễn phí' }}</span>
                </a>
            @empty
                <div class="empty-state">Chưa có chương được đăng.</div>
            @endforelse
        </div>
    </section>

</div>
@endsection
