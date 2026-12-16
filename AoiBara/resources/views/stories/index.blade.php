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
        /* Bộ lọc tìm kiếm truyện */
.filter-form {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    background-color: #202020;
    padding: 24px;
    border: 1px solid #303030;
    border-radius: 12px;
    margin: 24px 0;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.filter-group label {
    font-size: 14px;
    color: #cccccc;
}

.filter-group input,
.filter-group select {
    width: 100%;
    padding: 12px;
    border-radius: 7px;
    border: 1px solid #444444;
    background-color: #151515;
    color: #ffffff;
    font-size: 14px;
}

.filter-group input:focus,
.filter-group select:focus {
    outline: none;
    border-color: #8da9ff;
}

.filter-actions {
    grid-column: 1 / -1;
    display: flex;
    gap: 12px;
}

.search-button {
    background-color: #526ed3;
    color: #ffffff;
    border: none;
    padding: 12px 28px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 15px;
}

.search-button:hover {
    background-color: #6683ec;
}

.reset-button {
    background-color: #383838;
    color: #ffffff;
    padding: 12px 24px;
    border-radius: 7px;
}

.reset-button:hover {
    background-color: #484848;
}

.filter-error {
    color: #ff8080;
}

@media (max-width: 800px) {
    .filter-form {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 500px) {
    .filter-form {
        grid-template-columns: 1fr;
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

            {{-- UC-09: Lịch sử đọc dành riêng cho Người đọc --}}
                @if (auth()->user()->role === 'reader')

                    <a href="{{ route('reading-history.index') }}">
                        Lịch sử đọc
                    </a>

                @endif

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

{{-- UC-02: Tìm kiếm và lọc truyện --}}
    <form method="GET"
        action="{{ route('stories.index') }}"
        class="filter-form">

        {{-- Tìm kiếm tên truyện hoặc tác giả --}}
        <div class="filter-group search-group">

            <label for="keyword">Tìm kiếm</label>

            <input type="text"
                id="keyword"
                name="keyword"
                placeholder="Nhập tên truyện hoặc tác giả..."
                maxlength="255"
                value="{{ old('keyword', request('keyword')) }}">

            @error('keyword')
                <small class="filter-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Lọc thể loại --}}
        <div class="filter-group">

            <label for="genre">Thể loại</label>

            <select name="genre" id="genre">

                <option value="">Tất cả thể loại</option>

                @foreach ($genres as $genre)

                    <option value="{{ $genre->id }}"
                        @selected(old('genre', request('genre')) == $genre->id)>

                        {{ $genre->name }}

                    </option>

                @endforeach

            </select>

            @error('genre')
                <small class="filter-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Lọc tình trạng phát hành --}}
        <div class="filter-group">

            <label for="publication_status">
                Tình trạng phát hành
            </label>

            <select name="publication_status" id="publication_status">

                <option value="">Tất cả trạng thái</option>

                <option value="ongoing"
                    @selected(request('publication_status') === 'ongoing')>
                    Đang phát hành
                </option>

                <option value="completed"
                    @selected(request('publication_status') === 'completed')>
                    Hoàn thành
                </option>

                <option value="paused"
                    @selected(request('publication_status') === 'paused')>
                    Tạm ngừng
                </option>

                <option value="discontinued"
                    @selected(request('publication_status') === 'discontinued')>
                    Ngừng phát hành
                </option>

            </select>

            @error('publication_status')
                <small class="filter-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Lọc thời gian phát hành --}}
        <div class="filter-group">

            <label for="release_time">
                Thời gian đăng truyện
            </label>

            <select name="release_time" id="release_time">

                <option value="">Tất cả thời gian</option>

                <option value="today"
                    @selected(request('release_time') === 'today')>
                    Hôm nay
                </option>

                <option value="7days"
                    @selected(request('release_time') === '7days')>
                    7 ngày gần nhất
                </option>

                <option value="30days"
                    @selected(request('release_time') === '30days')>
                    30 ngày gần nhất
                </option>

                <option value="1year"
                    @selected(request('release_time') === '1year')>
                    1 năm gần nhất
                </option>

            </select>

            @error('release_time')
                <small class="filter-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Số chương tối thiểu --}}
        <div class="filter-group">

            <label for="min_chapters">
                Số chương tối thiểu
            </label>

            <input type="number"
                id="min_chapters"
                name="min_chapters" inputmode="numeric" aria-describedby="chapter-range-note"
                min="0"
                step="1"
                placeholder="Từ"
                value="{{ old('min_chapters', request('min_chapters')) }}">

            @error('min_chapters')
                <small class="filter-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Số chương tối đa --}}
        <div class="filter-group">

            <label for="max_chapters">
                Số chương tối đa
            </label>

            <input type="number"
                id="max_chapters"
                name="max_chapters" inputmode="numeric" aria-describedby="chapter-range-note"
                min="0"
                step="1"
                placeholder="Đến"
                value="{{ old('max_chapters', request('max_chapters')) }}">

            @error('max_chapters')
                <small class="filter-error">{{ $message }}</small>
            @enderror
        </div>

        <small id="chapter-range-note" role="status" style="grid-column: 1 / -1; color: #bbccff;"></small>
        {{-- Nút thao tác --}}
        <div class="filter-actions">

            <button type="submit" class="search-button">
                Tìm kiếm
            </button>

            <a href="{{ route('stories.index') }}"
            class="reset-button">
                Đặt lại
            </a>

        </div>

    </form>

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

    <script>
        // Giữ mốc vừa nhập và điều chỉnh mốc còn lại nếu hai mốc vượt nhau.
        const minChapters = document.getElementById('min_chapters');
        const maxChapters = document.getElementById('max_chapters');
        const rangeNote = document.getElementById('chapter-range-note');

        function linkChapterBounds(input, other, isMinimum) {
            // Nhớ mốc đối diện khi gõ nhiều chữ số, ví dụ từ 10 đến 20.
            let original = null;
            input.addEventListener('blur', () => original = null);
            other.addEventListener('input', () => original = null);

            input.addEventListener('input', () => {
                if (original === null) original = other.value;
                const value = input.valueAsNumber;
                if (Number.isSafeInteger(value) && value >= 0) {
                    if (input.value !== String(value)) input.value = String(value);
                }

                const crossed = original !== '' && input.value !== '' &&
                    input.validity.valid && (isMinimum ? value > Number(original) : value < Number(original));

                other.value = crossed ? input.value : original;
                rangeNote.textContent = crossed
                    ? 'Đã điều chỉnh ' + (isMinimum ? 'mức tối đa' : 'mức tối thiểu') + ' thành ' + input.value + ' chương.'
                    : '';
            });
        }

        linkChapterBounds(minChapters, maxChapters, true);
        linkChapterBounds(maxChapters, minChapters, false);

        // Kiểm tra cả khi trình duyệt tự điền hoặc khôi phục bộ lọc.
        function checkRange() {
            if (minChapters.valueAsNumber > maxChapters.valueAsNumber) {
                maxChapters.value = minChapters.value;
                rangeNote.textContent = 'Đã tăng mức tối đa cho khớp với mức tối thiểu.';
            }
        }

        checkRange();
        window.addEventListener('pageshow', checkRange);
        minChapters.form.addEventListener('submit', checkRange);
    </script>
</body>
</html>
