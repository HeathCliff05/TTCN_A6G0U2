@extends('layouts.public', ['title' => $story->title . ' · Chương ' . $chapter->chapter_number])
@section('content')
<div class="page-wrap reader-page" data-reader-page>
    <div class="reader-toolbar">
        <a class="reader-back" href="{{ route('stories.show', $story) }}">← {{ $story->title }}<small>Chương {{ $chapter->chapter_number }}</small></a>
        <div class="reader-tools" aria-label="Tùy chỉnh đọc">
            <button class="ab-button ab-button--quiet" type="button" data-reader-font="down" aria-label="Giảm cỡ chữ">A−</button>
            <button class="ab-button ab-button--quiet" type="button" data-reader-font="up" aria-label="Tăng cỡ chữ">A+</button>
            <button class="ab-button ab-button--quiet" type="button" data-reader-theme aria-pressed="false">Nền sáng</button>
        </div>
    </div>
    <article class="reader-article" data-reader-article>
        <span class="eyebrow">{{ $story->title }}</span>
        <h1>Chương {{ $chapter->chapter_number }} · {{ $chapter->title }}</h1>
        <p class="reader-byline">{{ $chapter->is_vip ? 'VIP · ' . $chapter->coin_price . ' xu' : 'Miễn phí' }} @if($isAdmin) · Xem với quyền quản trị @endif</p>
        <div class="reader-copy" data-reader-copy style="white-space:pre-wrap">{{ $chapter->content }}</div>
        <nav class="reader-pagination" aria-label="Điều hướng chương">
            @if($previousChapter) <a class="ab-button ab-button--quiet" href="{{ route('reading.show', [$story, $previousChapter]) }}">← Chương trước</a>
            @else <span class="ab-button ab-button--quiet is-disabled" aria-disabled="true">← Chương trước</span> @endif
            @if($nextChapter) <a class="ab-button" href="{{ route('reading.show', [$story, $nextChapter]) }}">Chương tiếp →</a>
            @else <span class="ab-button is-disabled" aria-disabled="true">Chương tiếp →</span> @endif
        </nav>
    </article>
</div>
@endsection
@push('scripts')
@if ($viewUrl)
    {{-- Chỉ cộng thời gian khi trang đọc đang hiển thị. --}}
    <script>
        (() => {
            const url = @json($viewUrl);
            let remaining = 10000;
            let started = 0;
            let timer = null;
            let sent = false;

            function pause() {
                if (timer === null) return;
                clearTimeout(timer);
                timer = null;
                remaining = Math.max(0, remaining - (performance.now() - started));
            }

            function resume() {
                if (sent || timer !== null || document.hidden) return;
                started = performance.now();
                timer = setTimeout(async () => {
                    pause();
                    if (document.hidden || remaining > 0) return resume();
                    sent = true;
                    try {
                        const result = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': @json(csrf_token()),
                                'Accept': 'application/json'
                            },
                            keepalive: true
                        });
                        if (result.status === 425) {
                            sent = false;
                            remaining = 500;
                            resume();
                        }
                    } catch {
                        // Không làm gián đoạn việc đọc nếu mất kết nối.
                    }
                }, Math.ceil(remaining));
            }

            document.addEventListener('visibilitychange', () => document.hidden ? pause() : resume());
            window.addEventListener('pagehide', pause);
            window.addEventListener('pageshow', resume);
            resume();
        })();
    </script>
@endif
@endpush
