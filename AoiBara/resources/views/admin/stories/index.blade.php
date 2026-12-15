<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý truyện - AoiBara</title>
</head>
<body>

    <h1>Quản lý truyện</h1>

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

{{-- Chuyển đến form thêm truyện --}}
    <a href="{{ route('admin.stories.create') }}">
        + Thêm truyện
    </a>

    <p>Tổng số truyện: {{ $stories->count() }}</p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>STT</th>
                <th>ID</th>
                <th>Ảnh bìa</th>
                <th>Tên truyện</th>
                <th>Tác giả</th>
                <th>Thể loại</th>
                <th>Số chương</th>
                <th>Hiển thị</th>
                <th>Xuất bản</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($stories as $story)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $story->id }}</td>

{{-- Hiển thị ảnh bìa từ Seeder hoặc ảnh Admin upload --}}
                    <td>
                        <img
                            src="{{ str_starts_with($story->cover_image, 'demo/')
                                ? asset($story->cover_image)
                                : asset('storage/' . $story->cover_image) }}"
                            alt="{{ $story->title }}"
                            width="80"
                            height="110"
                            style="object-fit: cover;">
                    </td>

                    <td>{{ $story->title }}</td>

                    <td>{{ $story->author_name ?? 'Chưa cập nhật' }}</td>

{{-- Lấy tên các thể loại của truyện --}}
                    <td>
                        {{ $story->genres->pluck('name')->implode(', ') }}
                    </td>

{{-- Số chương được đếm từ Controller --}}
                    <td>{{ $story->chapters_count }}</td>

{{-- Trạng thái hiển thị --}}
                    <td>
                        @switch($story->visibility_status)
                            @case('visible')
                                <span style="color: green;">Hiển thị</span>
                                @break

                            @case('hidden')
                                <span style="color: red;">Ẩn</span>
                                @break

                            @default
                                <span>Không xác định</span>
                        @endswitch
                    </td>

                    {{-- Tình trạng phát hành --}}
                    <td>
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
                                <span>Không xác định</span>
                        @endswitch
                    </td>

                    <td>
{{-- Chỉnh sửa thông tin truyện --}}
                        <a href="{{ route('admin.stories.edit', $story) }}">
                            Sửa
                        </a>
                         |

{{-- Quản lý chương của truyện hiện tại --}}
                        <a href="{{ route('admin.stories.chapters.index', $story) }}">
                            Quản lý chương
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">
                        Chưa có truyện nào.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
