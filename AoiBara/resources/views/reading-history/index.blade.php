@extends('layouts.public', ['title' => 'Lịch sử đọc — AoiBara'])
@section('content')
<div class="page-wrap">
    <header class="discovery-heading"><span class="eyebrow">Người đọc</span><h1>Lịch sử đọc</h1><p>Tiếp tục từ chương bạn đã đọc gần nhất.</p></header>
    <div class="reader-story-list">
        @forelse($histories as $history)
            @if($history->story && $history->chapter)
                <article class="reader-story-row">
                    @include('components.stories.model-cover', ['story' => $history->story, 'modifier' => 'reader-list-cover'])
                    <div><h3><a href="{{ route('stories.show', $history->story) }}">{{ $history->story->title }}</a></h3><p>Chương {{ $history->chapter->chapter_number }} · {{ $history->chapter->title }}</p></div>
                    <a class="ab-button ab-button--quiet" href="{{ route('reading.show', [$history->story, $history->chapter]) }}">Đọc tiếp</a>
                </article>
            @endif
        @empty
            <div class="empty-state">Chưa có lịch sử đọc. <a class="text-link" href="{{ route('stories.index') }}">Khám phá truyện</a></div>
        @endforelse
    </div>
    @if($histories->hasPages()) <nav class="discovery-pagination">
        @unless($histories->onFirstPage()) <a class="ab-button ab-button--quiet" href="{{ $histories->previousPageUrl() }}">← Trước</a> @endunless
        <span>Trang {{ $histories->currentPage() }} / {{ $histories->lastPage() }}</span>
        @if($histories->hasMorePages()) <a class="ab-button ab-button--quiet" href="{{ $histories->nextPageUrl() }}">Tiếp →</a> @endif
    </nav> @endif
</div>
@endsection
