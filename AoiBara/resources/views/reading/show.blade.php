<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Chương {{ $chapter->chapter_number }} – {{ $story->title }} | AoiBara</title>

    {{-- CSS tạm thời phục vụ kiểm thử giao diện đọc --}}
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #14161c;
            color: #e5e7ef;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 820px;
            margin: auto;
            padding: 24px 16px 48px;
        }

        a {
            color: #afc6ff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        header {
            text-align: center;
            margin: 36px 0 24px;
        }

        h1 {
            font-size: clamp(22px, 4vw, 30px);
            overflow-wrap: anywhere;
        }

        .notice {
            color: #ffca80;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        nav a,
        nav span,
        select {
            padding: 12px;
            background: #252b39;
            color: #e5e7ef;
            border: 1px solid #414b60;
            border-radius: 8px;
            font-size: 16px;
        }

        nav span {
            opacity: .55;
        }

        select {
            min-width: 0;
            flex: 1;
        }

        article {
            margin: 24px 0;
            padding: clamp(16px, 4vw, 32px);
            background: #1d2029;
            border-radius: 12px;
            font: 20px/1.9 Georgia, serif;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        @media (max-width: 600px) {
            select {
                order: -1;
                flex-basis: 100%;
            }

            article {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

<main>

    {{-- Quay lại trang chi tiết truyện đang đọc --}}
    <a href="{{ route('stories.show', $story) }}">
        ← {{ $story->title }}
    </a>

    {{-- Thông tin truyện và chương đang đọc --}}
    <header>

        <a href="{{ route('stories.show', $story) }}">
            {{ $story->title }}
        </a>

        <h1>
            Chương {{ $chapter->chapter_number }}:
            {{ $chapter->title }}
        </h1>

        {{-- Hiển thị thông tin chương VIP --}}
        @if ($chapter->is_vip)
            <p class="notice">
                Chương VIP · {{ $chapter->coin_price }} xu
            </p>
        @endif

        {{-- Thông tin dành riêng cho Admin --}}
        @if ($isAdmin)

            <p class="notice">
                Quản trị viên

                @if ($story->visibility_status === 'hidden')
                    · Truyện ẩn
                @endif

                @if ($chapter->status === 'hidden')
                    · Chương ẩn
                @endif
            </p>

            <a href="{{ route('admin.stories.chapters.index', $story) }}">
                Quản lý chương
            </a>

        @endif

    </header>

    {{-- Sử dụng cùng một thanh điều hướng ở đầu và cuối chương --}}
    @foreach (['đầu', 'cuối'] as $position)

        <nav aria-label="Điều hướng {{ $position }} chương">

            {{-- Nút chuyển về chương trước --}}
            @if ($previousChapter)

                <a href="{{ route('reading.show', [$story, $previousChapter]) }}">
                    ← Chương trước
                </a>

            @else

                <span aria-disabled="true">
                    ← Chương trước
                </span>

            @endif

            {{-- Danh sách chọn chương nhanh --}}
            <select aria-label="Chọn chương"
                    onchange="window.location.assign(this.value)">

                @foreach ($chapters as $item)

                    <option
                        value="{{ route('reading.show', [$story, $item]) }}"
                        @selected($item->id === $chapter->id)>

                        Chương {{ $item->chapter_number }}:
                        {{ $item->title }}

                        @if ($item->is_vip)
                            [VIP]
                        @endif

                        @if ($isAdmin && $item->status === 'hidden')
                            [Ẩn]
                        @endif

                    </option>

                @endforeach

            </select>

            {{-- Nút chuyển sang chương tiếp theo --}}
            @if ($nextChapter)

                <a href="{{ route('reading.show', [$story, $nextChapter]) }}">
                    Chương sau →
                </a>

            @else

                <span aria-disabled="true">
                    Chương sau →
                </span>

            @endif

        </nav>

        {{-- Chỉ hiển thị nội dung một lần giữa hai thanh điều hướng --}}
        @if ($loop->first)

            <article>{{ $chapter->content }}</article>

        @endif

    @endforeach

</main>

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
</body>
</html>
