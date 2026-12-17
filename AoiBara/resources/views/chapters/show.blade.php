@extends('layouts.public', ['title' => $story['title'] . ' · Chương ' . $chapter . ' — AoiBara'])

@section('content')
    @php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
    @php($readerLink = route('story.show', array_merge(['story' => $story['slug']], $previewParams)))
    @php($readerLocked = $vipSample && ! $unlockedSample)
    <div class="page-wrap reader-page" data-reader-page>
        <div class="reader-toolbar">
            <a class="reader-back" href="{{ $readerLink }}"><span aria-hidden="true">←</span> {{ $story['title'] }}<small>Chương {{ $chapter }}</small></a>
            <div class="reader-tools" aria-label="Tùy chỉnh giao diện đọc">
                <button class="ab-button ab-button--quiet" type="button" data-reader-font="down" aria-label="Giảm cỡ chữ">A−</button>
                <button class="ab-button ab-button--quiet" type="button" data-reader-font="up" aria-label="Tăng cỡ chữ">A+</button>
                <button class="ab-button ab-button--quiet" type="button" data-reader-theme aria-pressed="false">Nền sáng</button>
            </div>
        </div>
        <article class="reader-article" data-reader-article>
            <span class="eyebrow">{{ $story['title'] }}</span>
            <h1>Chương {{ $chapter }} · {{ $chapterTitle }}</h1>
            <p class="reader-byline">{{ $story['credit_name'] }} <span aria-hidden="true">·</span> {{ $readerLocked ? 'VIP · trạng thái mẫu khóa' : ($vipSample ? 'VIP · trạng thái mẫu đã mở' : 'Miễn phí · nhãn mẫu') }}</p>
            @if ($readerLocked)
                <section class="reader-lock" role="status">
                    <span class="chapter-label chapter-label--sample-locked">Chương VIP đang khóa · minh họa</span>
                    <h2>Đây là trạng thái mẫu trong prototype</h2>
                    <p>Trang demo không kiểm tra quyền đọc, trừ xu hoặc xử lý thanh toán.</p>
                    <a class="text-link" href="{{ $readerLink }}">Quay lại danh sách chương</a>
                </section>
            @else
                <div class="reader-copy" data-reader-copy>
                    @foreach ($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
                </div>
                <nav class="reader-pagination" aria-label="Điều hướng chương">

    @if ($chapter > 1)
        <a class="ab-button ab-button--quiet"
           href="{{ route('chapter.show', array_merge(['story' => $story['slug'], 'chapter' => $chapter - 1], $previewParams)) }}">
            ← Chương trước
        </a>
    @else
        <span class="ab-button ab-button--quiet is-disabled"
              aria-disabled="true">
            ← Chương trước
        </span>
    @endif

    <a class="ab-button ab-button--quiet"
       href="{{ $readerLink }}">
        ☰ Mục lục
    </a>

    @if ($chapter < $story['chapter_count_sample'])
        <a class="ab-button"
           href="{{ route('chapter.show', array_merge(['story' => $story['slug'], 'chapter' => $chapter + 1], $previewParams)) }}">
            Chương sau →
        </a>
    @else
        <span class="ab-button is-disabled"
              aria-disabled="true">
            Chương sau →
        </span>
    @endif

</nav>
            @endif
            <p class="demo-caption">Nội dung và trạng thái chương đều là mẫu; không kết nối nghiệp vụ đọc.</p>
        </article>
    </div>
@endsection
