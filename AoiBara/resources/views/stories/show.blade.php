<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $story->title }} - AoiBara</title>

    {{-- CSS tạm thời phục vụ kiểm thử Backend --}}
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: #121212;
            color: #eeeeee;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 24px;
        }

        a {
            color: #8da9ff;
            text-decoration: none;
        }

        a:hover {
            color: #ffffff;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #8da9ff;
        }

        .navigation {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .logout-button {
            border: none;
            background: none;
            color: #ff8080;
            cursor: pointer;
            font-size: 15px;
        }

        .story-detail {
            display: flex;
            gap: 32px;
            padding: 25px;
            margin-top: 25px;
            background-color: #202020;
            border-radius: 12px;
        }

        .story-cover {
            width: 240px;
            height: 340px;
            max-width: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        .story-info {
            flex: 1;
            min-width: 0;
        }

        .story-info h1 {
            margin-top: 0;
            overflow-wrap: anywhere;
        }

        .story-info p {
            color: #cccccc;
            line-height: 1.7;
        }

        .genre-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .genre-tag {
            background-color: #30384f;
            color: #bbccff;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 14px;
        }

        .ongoing {
            color: #70b7ff;
        }

        .completed {
            color: #59d995;
        }

        .paused {
            color: #ffbb55;
        }

        .discontinued {
            color: #ff7474;
        }

        .hidden-status {
            color: #ff8080;
            font-weight: bold;
        }

        .section {
            margin-top: 25px;
            padding: 25px;
            background-color: #202020;
            border-radius: 12px;
        }

        .section h2 {
            margin-top: 0;
        }

        .description {
            color: #dddddd;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .chapter-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 16px 0;
            border-bottom: 1px solid #393939;
        }

        .chapter-title {
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .chapter-info {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 14px;
            color: #aaaaaa;
        }

        .vip {
            color: #ffbb55;
            font-weight: bold;
        }

        .free {
            color: #59d995;
        }

        .notice {
            padding: 15px;
            margin-bottom: 15px;
            background-color: #29334b;
            border-radius: 8px;
        }

        .empty-message {
            text-align: center;
            color: #aaaaaa;
            padding: 30px;
        }

        @media (max-width: 700px) {
            .container {
                padding: 14px;
            }

            .story-detail {
                flex-direction: column;
                align-items: center;
                padding: 16px;
            }

            .story-cover {
                width: 180px;
                height: 250px;
            }

            .story-info {
                width: 100%;
            }

            .story-info h1 {
                font-size: 24px;
            }

            .section {
                padding: 16px;
            }

            .chapter-item {
                flex-direction: column;
                align-items: flex-start;
            }
        }
        /* Nút đọc truyện */
.read-button {
    display: inline-block;
    background-color: #526ed3;
    color: #ffffff;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    margin-top: 12px;
    transition: background-color 0.2s;
}

.read-button:hover {
    background-color: #6683ec;
    color: #ffffff;
}

/* Liên kết đọc từng chương */
.chapter-link {
    color: #eeeeee;
    font-size: 16px;
    transition: color 0.2s;
}

.chapter-link:hover {
    color: #8da9ff;
}
/* Nút đọc tiếp */
.continue-button {
    display: inline-block;
    background-color: #21865c;
    color: #ffffff;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    margin-top: 12px;
    margin-left: 8px;
    transition: background-color 0.2s;
}

.continue-button:hover {
    background-color: #2da574;
    color: #ffffff;
}

/* Chương VIP đã mở khóa */
.unlocked {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    background-color: rgba(59, 130, 246, 0.15);
    color: #60a5fa;
    font-size: 13px;
    font-weight: 600;
}


    </style>
</head>

<body>

<div class="container">

{{-- Thông báo khi chưa có quyền đọc chương VIP --}}
    @if (session('error'))
        <div style="
            background-color: #502525;
            color: #ffaaaa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        ">
            {{ session('error') }}
        </div>
    @endif

{{-- Thanh điều hướng --}}
    <header class="header">

        <a href="{{ route('stories.index') }}" class="logo">
            AoiBara
        </a>

        <nav class="navigation">

            @guest
                <a href="{{ route('login') }}">
                    Đăng nhập
                </a>

                <a href="{{ route('register') }}">
                    Đăng ký
                </a>
            @endguest

            @auth
                <span>
                    Xin chào, {{ auth()->user()->name }}
                </span>

                @if ($isAdmin)
                    <a href="{{ route('admin.stories.chapters.index', $story) }}">
                        Quản lý chương
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="logout-button">
                        Đăng xuất
                    </button>
                </form>
            @endauth

        </nav>
    </header>

    {{-- Quay lại danh sách truyện --}}
    <a href="{{ route('stories.index') }}">
        ← Danh sách truyện
    </a>

    {{-- Thông tin chi tiết truyện --}}
    <section class="story-detail">

        {{-- Ảnh bìa --}}
        <div>
            <img
                class="story-cover"
                src="{{ str_starts_with($story->cover_image, 'demo/')
                    ? asset($story->cover_image)
                    : asset('storage/' . $story->cover_image) }}"
                alt="{{ $story->title }}">
        </div>

        <div class="story-info">

            {{-- Tên truyện --}}
            <h1>{{ $story->title }}</h1>

            {{-- Trạng thái ẩn chỉ hiển thị cho Admin --}}
            @if ($isAdmin && $story->visibility_status === 'hidden')
                <div class="hidden-status">
                    Truyện đang bị ẩn
                </div>
            @endif

            {{-- Tên tác giả --}}
            <p>
                <strong>Tác giả:</strong>
                {{ $story->author_name ?? 'Chưa cập nhật' }}
            </p>

            {{-- Danh sách thể loại --}}
            <p><strong>Thể loại:</strong></p>

            <div class="genre-list">

                @forelse ($story->genres as $genre)
                    <span class="genre-tag">
                        {{ $genre->name }}
                    </span>
                @empty
                    <span>Chưa cập nhật</span>
                @endforelse

            </div>

            {{-- Tình trạng phát hành --}}
            <p>
                <strong>Tình trạng:</strong>

                @switch($story->publication_status)
                    @case('ongoing')
                        <span class="ongoing">
                            Đang phát hành
                        </span>
                        @break

                    @case('completed')
                        <span class="completed">
                            Hoàn thành
                        </span>
                        @break

                    @case('paused')
                        <span class="paused">
                            Tạm ngừng
                        </span>
                        @break

                    @case('discontinued')
                        <span class="discontinued">
                            Ngừng phát hành
                        </span>
                        @break

                    @default
                        Chưa xác định
                @endswitch
            </p>

            {{-- Tổng số chương đã đăng --}}
            <p>
                <strong>Số chương:</strong>
                {{ $chapters->count() }}
            </p>

            {{-- Tổng lượt xem của các chương đã đăng --}}
            <p>
                <strong>Tổng lượt xem:</strong>
                {{ number_format($chapters->sum('views_count')) }}
            </p>

            {{-- Ngày tạo truyện --}}
            <p>
                <strong>Ngày đăng:</strong>
                {{ $story->created_at?->format('d/m/Y') }}
            </p>

{{-- UC-05: Đọc từ chương đầu tiên đã đăng --}}
            @if ($chapters->isNotEmpty())

                <a href="{{ route('reading.show', [$story, $chapters->first()]) }}"
                class="read-button">

                    Đọc từ đầu

                </a>

            @else

                <p class="empty-message">
                    Truyện chưa có chương để đọc.
                </p>

            @endif

        {{-- UC-09: Đọc tiếp chương gần nhất đã lưu --}}
            @if ($lastReadChapter)

                <a href="{{ route('reading.show', [$story, $lastReadChapter]) }}"
                class="continue-button">

                    Đọc tiếp chương {{ $lastReadChapter->chapter_number }}

                </a>

            @endif


        </div>

    </section>

    {{-- Mô tả truyện --}}
    <section class="section">

        <h2>Giới thiệu truyện</h2>

        <div class="description">{{ $story->description }}</div>

    </section>

    {{-- Danh sách chương --}}
    <section class="section">

        <h2>
            Danh sách chương ({{ $chapters->count() }})
        </h2>

        {{-- Thông báo dành cho khách --}}
        @guest
            <div class="notice">
                Vui lòng
                <a href="{{ route('login') }}">đăng nhập</a>
                để đọc truyện.
            </div>
        @endguest

        @forelse ($chapters as $chapter)

            <div class="chapter-item">

                {{-- Số chương và tiêu đề --}}
                <div class="chapter-title">

                    {{-- UC-05: Chuyển đến trang đọc chương --}}
                <a href="{{ route('reading.show', [$story, $chapter]) }}"
                class="chapter-link">

                    Chương {{ $chapter->chapter_number }}:
                    {{ $chapter->title }}

                </a>

                </div>

                <div class="chapter-info">

                    {{-- UC-06: Hiển thị trạng thái mở khóa chương --}}
                    @if (!$chapter->is_vip)

                        {{-- Chương miễn phí --}}
                        <span class="free">
                            Miễn phí
                        </span>

                    @elseif ($chapter->is_unlocked ?? false)

                        {{-- Chương VIP người đọc đã mua --}}
                        <span class="unlocked">
                            ✓ Đã mở khóa
                        </span>

                    @else

                        {{-- Chương VIP chưa mở khóa --}}
                        <span class="vip">
                            VIP -
                            {{ number_format($chapter->coin_price, 0, ',', '.') }}
                            xu
                        </span>

                    @endif

                    {{-- Lượt xem chương --}}
                    <span>
                        {{ number_format($chapter->views_count) }}
                        lượt xem
                    </span>

                    {{-- Ngày tạo chương --}}
                    <span>
                        {{ $chapter->created_at?->format('d/m/Y') }}
                    </span>

                </div>

            </div>

        @empty

            <div class="empty-message">
                Truyện hiện chưa có chương nào được đăng.
            </div>

        @endforelse

    </section>

</div>

</body>
</html>
