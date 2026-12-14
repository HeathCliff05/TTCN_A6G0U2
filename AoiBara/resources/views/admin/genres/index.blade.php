<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý thể loại - AoiBara</title>
</head>
<body>

    <h1>Quản lý thể loại</h1>

{{-- thông báo thành công --}}
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    <a href="{{ route('admin.genres.create') }}">
        + Thêm thể loại
    </a>

{{-- thông báo lỗi --}}
    @if (session('error'))
    <p style="color: red;">
        {{ session('error') }}
    </p>
    @endif

    <p>Tổng số thể loại: {{ $genres->count() }}</p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>STT</th>
                <th>ID</th>
                <th>Tên thể loại</th>
                <th>Số lượng truyện</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($genres as $genre)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $genre->id }}</td>

                    <td>{{ $genre->name }}</td>

                    <td>{{ $genre->stories_count }}</td>

                    <td>
                        @if ($genre->status === 'active')
                            <span style="color: green;">
                                Hoạt động
                            </span>
                        @else
                            <span style="color: red;">
                                Ngừng hoạt động
                            </span>
                        @endif
                    </td>
                    {{-- nút sửa --}}
                    <td>
                        <a href="{{ route('admin.genres.edit', $genre) }}">
                            Sửa
                        </a>

                        {{-- Form xác nhận xóa --}}
                        <form method="POST"
                            action="{{ route('admin.genres.destroy', $genre) }}"
                            style="display: inline;"
                            data-genre="{{ $genre->name }}"
                            onsubmit="return confirm('Bạn có chắc muốn xóa thể loại ' + this.dataset.genre + ' không?')">

                            @csrf
                            @method('DELETE')

                            {{-- disable nút khi dính khóa ngoại --}}
                            <button type="submit"
                                    @disabled($genre->stories_count > 0)>
                                Xóa
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Chưa có thể loại nào.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
