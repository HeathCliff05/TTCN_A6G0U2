<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý chương - AoiBara</title>
</head>
<body>

    <h1>Quản lý chương</h1>

    {{-- Thông tin truyện đang quản lý --}}
    <div style="display: flex; gap: 25px; flex-wrap: wrap;">

        {{-- Ảnh bìa truyện --}}
        <div>
            <img
                src="{{ str_starts_with($story->cover_image, 'demo/')
                    ? asset($story->cover_image)
                    : asset('storage/' . $story->cover_image) }}"
                alt="{{ $story->title }}"
                width="180"
                height="250"
                style="object-fit: cover;">
        </div>

        {{-- Thông tin chi tiết truyện --}}
        <div>
            <h2>{{ $story->title }}</h2>

            <p>
                <strong>Mã truyện:</strong>
                {{ $story->id }}
            </p>

            <p>
                <strong>Tác giả:</strong>
                {{ $story->author_name ?? 'Chưa cập nhật' }}
            </p>

            <p>
                <strong>Thể loại:</strong>
                {{ $story->genres->pluck('name')->implode(', ') }}
            </p>

            {{-- Trạng thái hiển thị --}}
            <p>
                <strong>Hiển thị:</strong>

                @switch($story->visibility_status)
                    @case('visible')
                        <span style="color: green;">Hiển thị</span>
                        @break

                    @case('hidden')
                        <span style="color: red;">Ẩn</span>
                        @break

                    @default
                        Không xác định
                @endswitch
            </p>

            {{-- Tình trạng phát hành --}}
            <p>
                <strong>Phát hành:</strong>

                @switch($story->publication_status)
                    @case('ongoing')
                        <span style="color: blue;">Đang phát hành</span>
                        @break

                    @case('completed')
                        <span style="color: green;">Hoàn thành</span>
                        @break

                    @case('paused')
                        <span style="color: orange;">Tạm ngừng</span>
                        @break

                    @case('discontinued')
                        <span style="color: red;">Ngừng phát hành</span>
                        @break

                    @default
                        Không xác định
                @endswitch
            </p>

            <p>
                <strong>Tổng số chương:</strong>
                {{ $chapters->count() }}
            </p>

            <p>
                <strong>Người tạo:</strong>
                {{ $story->creator?->name ?? 'Không xác định' }}
            </p>

            <p>
                <strong>Ngày tạo:</strong>
                {{ $story->created_at?->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>Cập nhật lần cuối:</strong>
                {{ $story->updated_at?->format('d/m/Y H:i') }}
            </p>
        </div>
    </div>

    {{-- Mô tả truyện --}}
    <div>
        <h3>Mô tả truyện</h3>

        <p style="white-space: pre-line;">{{ $story->description }}</p>
    </div>

    <hr>

    {{-- Thông báo thành công --}}
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Thông báo lỗi --}}
    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    {{-- Các chức năng quản lý --}}
    <a href="{{ route('admin.stories.index') }}">
        ← Quay lại quản lý truyện
    </a>

    |

    <a href="{{ route('admin.stories.edit', $story) }}">
        Sửa thông tin truyện
    </a>

    |

    <a href="{{ route('admin.stories.chapters.create', $story) }}">
        + Thêm chương
    </a>

    <hr>

    <h2>Danh sách chương</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>STT</th>
                <th>ID</th>
                <th>Số chương</th>
                <th>Tiêu đề</th>
                <th>Loại chương</th>
                <th>Giá xu</th>
                <th>Lượt xem</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($chapters as $chapter)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $chapter->id }}</td>

                    <td>{{ $chapter->chapter_number }}</td>

                    <td>{{ $chapter->title }}</td>

                    {{-- Loại chương --}}
                    <td>
                        @if ($chapter->is_vip)
                            <span style="color: orange;">VIP</span>
                        @else
                            <span style="color: green;">Miễn phí</span>
                        @endif
                    </td>

                    <td>{{ $chapter->coin_price }}</td>

                    <td>{{ $chapter->views_count }}</td>

                    {{-- Trạng thái chương --}}
                    <td>
                        @switch($chapter->status)
                            @case('published')
                                <span style="color: green;">Đã đăng</span>
                                @break

                            @case('hidden')
                                <span style="color: red;">Đã ẩn</span>
                                @break

                            @default
                                Không xác định
                        @endswitch
                    </td>

                    <td>
{{-- Chỉnh sửa chương thuộc truyện hiện tại --}}
                        <a href="{{ route('admin.stories.chapters.edit', [$story, $chapter]) }}">
                            Sửa
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">
                        Truyện này chưa có chương nào.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
