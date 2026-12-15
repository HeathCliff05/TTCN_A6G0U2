<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Danh sách truyện - AoiBara</title>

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
            max-width: 1200px;
            margin: auto;
            padding: 24px;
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

        a {
            color: #8da9ff;
            text-decoration: none;
        }

        a:hover {
            color: #ffffff;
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

        .story-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
            margin-top: 24px;
        }

        .story-card {
            background-color: #202020;
            border: 1px solid #303030;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s;
        }

        .story-card:hover {
            transform: translateY(-4px);
        }

        .story-cover {
            width: 100%;
            aspect-ratio: 3 / 4;
            object-fit: cover;
            display: block;
        }

        .story-info {
            padding: 16px;
        }

        .story-title {
            font-size: 19px;
            margin: 0 0 12px;
            overflow-wrap: anywhere;
        }

        .story-title a {
            color: #ffffff;
        }

        .story-title a:hover {
            color: #8da9ff;
        }

        .story-info p {
            font-size: 14px;
            color: #cccccc;
            line-height: 1.5;
            margin: 8px 0;
        }

        .genre-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: 12px 0;
        }

        .genre-tag {
            background-color: #30384f;
            color: #bbccff;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12px;
        }

        .status {
            display: inline-block;
            font-size: 13px;
            font-weight: bold;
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
            display: inline-block;
            background-color: #652828;
            color: #ffaaaa;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin: 35px 0;
        }

        .pagination a {
            padding: 10px 16px;
            background-color: #292929;
            border-radius: 6px;
        }

        .pagination a:hover {
            background-color: #39496e;
        }

        .empty-message {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 0;
            color: #aaaaaa;
        }

        @media (max-width: 900px) {
            .story-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .story-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .container {
                padding: 14px;
            }

            .story-info {
                padding: 12px;
            }

            .story-title {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- Thanh điều hướng --}}
    <header class="header">

        <a href="{{ route('stories.index') }}" class="logo">
            AoiBara
        </a>

        <nav class="navigation">

            {{-- Người dùng chưa đăng nhập --}}
            @guest
                <a href="{{ route('login') }}">
                    Đăng nhập
                </a>

                <a href="{{ route('register') }}">
                    Đăng ký
                </a>
            @endguest

            {{-- Người dùng đã đăng nhập --}}
            @auth
                <span>
                    Xin chào, {{ auth()->user()->name }}
                </span>

                {{-- Chỉ hiển thị chức năng quản trị cho Admin --}}
                @if ($isAdmin)
                    <a href="{{ route('admin.stories.index') }}">
                        Quản lý truyện
                    </a>

                    <a href="{{ route('admin.genres.index') }}">
                        Quản lý thể loại
                    </a>
                @endif

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit" class="logout-button">
                        Đăng xuất
                    </button>
                </form>
            @endauth

        </nav>
    </header>

    <hr>

    {{-- Tiêu đề danh sách --}}
    <h1>Danh sách truyện</h1>

    <p>
        Tổng số truyện:
        <strong>{{ $stories->total() }}</strong>
    </p>

    {{-- Thông báo quyền quản trị --}}
    @if ($isAdmin)
        <p style="color: #ffbb55;">
            Chế độ quản trị viên — Hiển thị cả truyện đang bị ẩn.
        </p>
    @endif

    {{-- UC-02: Bổ sung form tìm kiếm và bộ lọc tại đây --}}

    {{-- Danh sách truyện --}}
    <div class="story-grid">

        @forelse ($stories as $story)

            <article class="story-card">

                {{-- Ảnh bìa --}}
                <a href="{{ route('stories.show', $story) }}">

                    <img
                        class="story-cover"
                        src="{{ str_starts_with($story->cover_image, 'demo/')
                            ? asset($story->cover_image)
                            : asset('storage/' . $story->cover_image) }}"
                        alt="{{ $story->title }}"
                        loading="lazy">

                </a>

                <div class="story-info">

                    {{-- Đánh dấu truyện bị ẩn cho Admin --}}
                    @if ($isAdmin && $story->visibility_status === 'hidden')
                        <span class="hidden-status">
                            Đang ẩn
                        </span>
                    @endif

                    {{-- Tên truyện --}}
                    <h2 class="story-title">
                        <a href="{{ route('stories.show', $story) }}">
                            {{ $story->title }}
                        </a>
                    </h2>

                    {{-- Tác giả --}}
                    <p>
                        Tác giả:
                        {{ $story->author_name ?? 'Chưa cập nhật' }}
                    </p>

                    {{-- Danh sách thể loại --}}
                    <div class="genre-list">

                        @forelse ($story->genres as $genre)

                            <span class="genre-tag">
                                {{ $genre->name }}
                            </span>

                        @empty

                            <span>Chưa cập nhật thể loại</span>

                        @endforelse

                    </div>

                    {{-- Chỉ đếm chương đã đăng --}}
                    <p>
                        Số chương:
                        <strong>{{ $story->chapters_count }}</strong>
                    </p>

                    {{-- Tình trạng phát hành --}}
                    @switch($story->publication_status)

                        @case('ongoing')
                            <span class="status ongoing">
                                Đang phát hành
                            </span>
                            @break

                        @case('completed')
                            <span class="status completed">
                                Hoàn thành
                            </span>
                            @break

                        @case('paused')
                            <span class="status paused">
                                Tạm ngừng
                            </span>
                            @break

                        @case('discontinued')
                            <span class="status discontinued">
                                Ngừng phát hành
                            </span>
                            @break

                        @default
                            <span class="status">
                                Chưa xác định
                            </span>

                    @endswitch

                </div>

            </article>

        @empty

            <div class="empty-message">
                <h3>Không tìm thấy truyện phù hợp.</h3>
                <p>Vui lòng thử lại sau.</p>
            </div>

        @endforelse

    </div>

    {{-- Điều hướng phân trang --}}
    @if ($stories->hasPages())

        <div class="pagination">

            @if (!$stories->onFirstPage())
                <a href="{{ $stories->previousPageUrl() }}">
                    ← Trang trước
                </a>
            @endif

            <span>
                Trang {{ $stories->currentPage() }}
                /
                {{ $stories->lastPage() }}
            </span>

            @if ($stories->hasMorePages())
                <a href="{{ $stories->nextPageUrl() }}">
                    Trang sau →
                </a>
            @endif

        </div>

    @endif

</div>

</body>
</html>
