<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa thể loại - AoiBara</title>
</head>
<body>

    <h1>Chỉnh sửa thể loại</h1>

    <form method="POST"
          action="{{ route('admin.genres.update', $genre) }}">

        @csrf
        @method('PUT')

        <div>
            <label for="name">Tên thể loại</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $genre->name) }}"
                   maxlength="100"
                   required>

            @error('name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="status">Trạng thái</label>

            <select name="status" id="status" required>

                <option value="active"
                    @selected(old('status', $genre->status) === 'active')>
                    Hoạt động
                </option>

                <option value="inactive"
                    @selected(old('status', $genre->status) === 'inactive')>
                    Ngừng hoạt động
                </option>

            </select>

            @error('status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Lưu thay đổi</button>

        <a href="{{ route('admin.genres.index') }}">
            Quay lại
        </a>

    </form>

</body>
</html>
