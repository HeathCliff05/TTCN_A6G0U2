<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lịch sử đọc - AoiBara</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: #14161c;
            color: #eeeeee;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1000px;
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

        .history-item {
            display: flex;
            align-items: center;
            gap: 24px;
            background-color: #20232d;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 16px;
        }

        .story-cover {
            width: 110px;
            height: 155px;
            object-fit: cover;
            border-radius: 8px;
        }

        .history-info {
            flex: 1;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .history-info h2 {
            margin-top: 0;
            font-size: 21px;
        }

        .history-info p {
            color: #cccccc;
            margin: 10px 0;
        }

        .reading-time {
            color: #aaaaaa;
            font-size: 14px;
        }

        .continue-button {
            display: inline-block;
            background-color: #526ed3;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .continue-button:hover {
            background-color: #6683ec;
        }

        .vip {
            color: #ffbb55;
            font-weight: bold;
        }

        .empty-message {
            text-align: center;
            padding: 60px 20px;
            background-color: #20232d;
            border-radius: 12px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-top: 30px;
        }

        @media (max-width: 650px) {
            .history-item {
                flex-wrap: wrap;
                gap: 15px;
            }

            .story-cover {
                width: 85px;
                height: 120px;
            }

            .history-info h2 {
                font-size: 17px;
            }

            .continue-button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- Quay lại danh sách truyện --}}
    <a href="{{ route('stories.index') }}">
        ← Danh sách truyện
    </a>

    <h1>Lịch sử đọc</h1>

    {{-- Thông tin tài khoản hiện tại --}}
    <p>
        Người đọc:
        <strong>{{ auth()->user()->name }}</strong>
    </p>

    <p>
        Số truyện trong lịch sử:
        <strong>{{ $histories->total() }}</strong>
    </p>

    {{-- Danh sách lịch sử đọc --}}
    @forelse ($histories as $history)

        <div class="history-item">

            {{-- Ảnh bìa truyện --}}
            <a href="{{ route('stories.show', $history->story) }}">

                <img
                    class="story-cover"
                    src="{{ str_starts_with($history->story->cover_image, 'demo/')
                        ? asset($history->story->cover_image)
                        : asset('storage/' . $history->story->cover_image) }}"
                    alt="{{ $history->story->title }}">

            </a>

            <div class="history-info">

                {{-- Tên truyện --}}
                <h2>
                    <a href="{{ route('stories.show', $history->story) }}">
                        {{ $history->story->title }}
                    </a>
                </h2>

                {{-- Tác giả --}}
                <p>
                    Tác giả:
                    {{ $history->story->author_name ?? 'Chưa cập nhật' }}
                </p>

                {{-- Chương gần nhất đã đọc --}}
                <p>
                    Đang đọc:
                    <strong>
                        Chương {{ $history->chapter->chapter_number }}:
                        {{ $history->chapter->title }}
                    </strong>

                    @if ($history->chapter->is_vip)
                        <span class="vip">[VIP]</span>
                    @endif
                </p>

                {{-- Thời gian đọc gần nhất theo giờ Việt Nam --}}
                <div class="reading-time">

                    Đọc gần nhất:

                    {{ $history->last_read_at
                        ->copy()
                        ->timezone('Asia/Ho_Chi_Minh')
                        ->format('d/m/Y H:i') }}

                </div>

            </div>

            {{-- Đọc tiếp chương đã lưu --}}
            <a href="{{ route('reading.show', [
                    $history->story,
                    $history->chapter
                ]) }}"
               class="continue-button">

                Đọc tiếp →

            </a>

        </div>

    @empty

        {{-- Trường hợp chưa có lịch sử đọc --}}
        <div class="empty-message">

            <h2>Chưa có lịch sử đọc</h2>

            <p>Hãy khám phá những câu chuyện trên AoiBara.</p>

            <a href="{{ route('stories.index') }}">
                Khám phá truyện
            </a>

        </div>

    @endforelse

    {{-- Phân trang --}}
    @if ($histories->hasPages())

        <div class="pagination">

            @if (!$histories->onFirstPage())
                <a href="{{ $histories->previousPageUrl() }}">
                    ← Trang trước
                </a>
            @endif

            <span>
                Trang {{ $histories->currentPage() }}
                /
                {{ $histories->lastPage() }}
            </span>

            @if ($histories->hasMorePages())
                <a href="{{ $histories->nextPageUrl() }}">
                    Trang sau →
                </a>
            @endif

        </div>

    @endif

</div>

</body>
</html>
