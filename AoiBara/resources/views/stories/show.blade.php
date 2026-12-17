@extends('layouts.public', ['title' => $story['title'] . ' — AoiBara'])

@section('content')
    @php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
    <div class="page-wrap story-detail-page">
        <nav class="breadcrumbs" aria-label="Đường dẫn">
            <a href="{{ route('home', $previewParams) }}">Trang chủ</a><span aria-hidden="true">/</span>
            <a href="{{ route('discovery', $previewParams) }}">Khám phá</a><span aria-hidden="true">/</span>
            <span aria-current="page">{{ $story['title'] }}</span>
        </nav>

        <section class="story-detail-card" aria-labelledby="story-title">
            <x-stories.cover :story="$story" modifier="story-detail-cover" />
            <div class="story-detail-copy">
                <span class="story-status">{{ $story['status_label'] }} <small>· nhãn minh họa</small></span>
                <h1 id="story-title">{{ $story['title'] }}</h1>
                <p class="story-credit">Tác giả minh họa: {{ $story['credit_name'] }}</p>
                <div class="genre-list story-genres"><span class="genre-chip">{{ $story['genre'] }}</span><span class="genre-chip">Tình cảm · mẫu</span><span class="genre-chip">Đời sống · mẫu</span></div>
                <p class="story-summary">{{ $story['summary'] }}</p>
                <div class="story-detail-stats"><span>◉ {{ $story['reads_label'] }} lượt đọc mẫu</span><span>▤ {{ $story['chapter_count_sample'] }} chương mẫu</span><span>↻ {{ $story['update_label'] }}</span></div>
                <div class="hero-actions">
                    <a class="ab-button" href="{{ route('chapter.show', array_merge(['story' => $story['slug'], 'chapter' => 1], $previewParams)) }}">Đọc từ đầu <span aria-hidden="true">→</span></a>
                    @if (($mode ?? 'guest') === 'reader')
                        <button class="ab-button ab-button--quiet" type="button" data-library-toggle data-story-slug="{{ $story['slug'] }}" aria-pressed="false">＋ Lưu vào thư viện</button>
                    @else
                        <a class="ab-button ab-button--quiet" href="{{ route('login') }}">Đăng nhập để lưu truyện</a>
                    @endif
                </div>
                <p class="demo-caption">Thông tin truyện và số liệu trên trang chỉ là dữ liệu minh họa.</p>
            </div>
        </section>

        <section class="section-block" aria-labelledby="chapters-heading">
            <div class="section-heading"><div><span class="eyebrow">Bắt đầu hành trình</span><h2 id="chapters-heading">Danh sách chương</h2><p>{{ min(12, $story['chapter_count_sample']) }} chương đầu trong bộ dữ liệu mẫu.</p></div></div>
            <div class="chapter-list">
                @for ($number = 1; $number <= min(12, $story['chapter_count_sample']); $number++)
                    @php($vipSample = $number > 6)
                    @php($unlockedSample = $number === 9)
                    <a class="chapter-row" href="{{ route('chapter.show', array_merge(['story' => $story['slug'], 'chapter' => $number], $previewParams)) }}">
                        <span><strong>Chương {{ $number }}</strong><small>{{ $chapterTitles[$number] ?? 'Những điều chưa kể' }}</small></span>
                        <span class="chapter-label {{ $vipSample ? ($unlockedSample ? 'chapter-label--sample-open' : 'chapter-label--sample-locked') : '' }}">{{ $vipSample ? ($unlockedSample ? 'VIP · Mẫu đã mở' : 'VIP · Mẫu khóa') : 'Miễn phí · Mẫu' }}</span>
                    </a>
                @endfor
            </div>
            <p class="demo-caption">Các nhãn miễn phí/VIP chỉ mô phỏng trạng thái prototype, không quyết định quyền đọc thật.</p>
        </section>

        <section class="section-block" aria-labelledby="comments-heading">
            <div class="section-heading"><div><span class="eyebrow">Góc chia sẻ</span><h2 id="comments-heading">Bình luận</h2><p>Bình luận thuộc trang chi tiết truyện.</p></div></div>
            <div class="comment-composer">
                @if (($mode ?? 'guest') === 'reader')
                    <form data-demo-form="comment">
                        <label for="story-comment">Cảm nhận của bạn</label>
                        <textarea id="story-comment" name="comment" rows="3" placeholder="Viết cảm nhận..." required></textarea>
                        <button class="ab-button" type="submit">Gửi bình luận</button>
                        <small class="demo-caption">Bình luận demo không được gửi hoặc lưu.</small>
                    </form>
                @else
                    <p>Đăng nhập để chia sẻ cảm nhận về truyện.</p>
                    <a class="ab-button ab-button--quiet" href="{{ route('login') }}">Đăng nhập</a>
                @endif
            </div>
            <div class="comment-list">
                @forelse ($comments as $comment)
                    <article class="comment-card"><span class="comment-avatar" aria-hidden="true">{{ $comment['initial'] }}</span><div><strong>{{ $comment['name'] }}</strong><p>{{ $comment['body'] }}</p><small class="demo-caption">Bình luận minh họa</small></div></article>
                @empty
                    <div class="empty-state">Chưa có bình luận mẫu.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
