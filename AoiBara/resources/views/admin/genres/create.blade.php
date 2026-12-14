<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm thể loại - AoiBara</title>
</head>
<body>

    <h1>Thêm thể loại</h1>

    <form method="POST" action="{{ route('admin.genres.store') }}">
        @csrf

        <div>
            <label for="name">Tên thể loại</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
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
                    @selected(old('status', 'active') === 'active')>
                    Hoạt động
                </option>

                <option value="inactive"
                    @selected(old('status') === 'inactive')>
                    Ngừng hoạt động
                </option>

            </select>

            @error('status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Thêm thể loại</button>

        <a href="{{ route('admin.genres.index') }}">
            Quay lại
        </a>
    </form>

</body>
</html>
