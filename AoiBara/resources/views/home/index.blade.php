@extends('layouts.public', ['title' => 'AoiBara — Thế giới truyện của bạn'])

@section('content')
    @php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
    <div class="page-wrap">
        <section class="hero" aria-labelledby="home-heading">
            <div class="hero-copy">
                <span class="eyebrow">Một góc nhỏ của riêng bạn</span>
                <h1 id="home-heading">Tìm câu chuyện khiến bạn muốn ở lại.</h1>
                <p>Khám phá những thế giới mới, gặp những nhân vật đáng nhớ và tìm câu chuyện hợp với nhịp đọc của bạn.</p>
                <div class="hero-actions">
                    <a class="ab-button" href="{{ route('discovery', $previewParams) }}">Khám phá truyện <span aria-hidden="true">→</span></a>
                    <a class="ab-button ab-button--quiet" href="#recent-stories">Xem truyện mới</a>
                </div>
            </div>
            <div class="hero-art" aria-label="Truyện nổi bật: {{ $featured['title'] }}">
                <a class="story-cover" href="{{ route('story.show', $featured['slug']) }}" style="--cover-a:{{ $featured['cover'][0] }};--cover-b:{{ $featured['cover'][1] }}">
                    <span class="story-cover__title">{{ $featured['title'] }}<small>{{ $featured['genre'] }}</small></span>
                </a>
                <span class="hero-note">Ảnh bìa minh họa</span>
            </div>
        </section>

        <section class="section-block" aria-labelledby="featured-heading">
            <div class="section-heading">
                <div><span class="eyebrow">Gợi ý dành cho bạn</span><h2 id="featured-heading">{{ $featured['label'] }}</h2></div>
                <a class="text-link" href="{{ route('story.show', array_merge(['story' => $featured['slug']], $previewParams)) }}">Xem chi tiết <span aria-hidden="true">→</span></a>
            </div>
            <article class="featured-card">
                <a class="story-cover" href="{{ route('story.show', array_merge(['story' => $featured['slug']], $previewParams)) }}" style="--cover-a:{{ $featured['cover'][0] }};--cover-b:{{ $featured['cover'][1] }}" aria-label="Xem {{ $featured['title'] }}">
                    <span class="story-cover__title">{{ $featured['title'] }}<small>{{ $featured['genre'] }}</small></span>
                </a>
                <div>
                    <span class="eyebrow">{{ $featured['genre'] }}</span>
                    <h3>{{ $featured['title'] }}</h3>
                    <p>{{ $featured['summary'] }}</p>
                    <a class="ab-button ab-button--quiet" href="{{ route('story.show', array_merge(['story' => $featured['slug']], $previewParams)) }}">Đọc giới thiệu</a>
                </div>
            </article>
        </section>

        @foreach ([['id' => 'recent-stories', 'title' => 'Mới cập nhật', 'description' => 'Những chương truyện vừa được thêm vào.', 'stories' => $recent], ['id' => 'popular-stories', 'title' => 'Được yêu thích', 'description' => 'Một vài lựa chọn để bạn bắt đầu hành trình mới.', 'stories' => $popular]] as $section)
            <section class="section-block" id="{{ $section['id'] }}" aria-labelledby="{{ $section['id'] }}-heading">
                <div class="section-heading">
                    <div><h2 id="{{ $section['id'] }}-heading">{{ $section['title'] }}</h2><p>{{ $section['description'] }}</p></div>
                    <a class="text-link" href="{{ route('discovery', $previewParams) }}">Xem tất cả <span aria-hidden="true">→</span></a>
                </div>
                @if (count($section['stories']))
                    <div class="story-grid">
                        @foreach ($section['stories'] as $story)
                            <article class="story-card">
                                @if (!empty($story['cover']))
                                    <a class="story-cover" href="{{ route('story.show', array_merge(['story' => $story['slug']], $previewParams)) }}" style="--cover-a:{{ $story['cover'][0] }};--cover-b:{{ $story['cover'][1] }}" aria-label="Xem {{ $story['title'] }}">
                                        <span class="story-cover__title">{{ $story['title'] }}<small>{{ $story['genre'] }}</small></span>
                                    </a>
                                @else
                                    <a class="story-cover story-cover--fallback" href="{{ route('story.show', array_merge(['story' => $story['slug']], $previewParams)) }}" aria-label="Xem {{ $story['title'] }}"><span class="story-cover__title">Bìa đang cập nhật</span></a>
                                @endif
                                <h3><a href="{{ route('story.show', array_merge(['story' => $story['slug']], $previewParams)) }}">{{ $story['title'] }}</a></h3>
                                <div class="story-meta"><span>{{ $story['genre'] }}</span><span aria-hidden="true">·</span><span>{{ $story['detail'] }}</span></div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">Chưa có truyện trong mục này.</div>
                @endif
            </section>
        @endforeach

        <section class="section-block" aria-labelledby="genres-heading">
            <div class="section-heading"><div><h2 id="genres-heading">Chọn theo thể loại</h2><p>Bắt đầu từ chủ đề bạn yêu thích.</p></div></div>
            <div class="genre-list">
                @foreach ($genres as $genre)
                    <a class="genre-chip" href="{{ route('discovery', array_merge(['genre' => $genre], $previewParams)) }}">{{ $genre }}</a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
