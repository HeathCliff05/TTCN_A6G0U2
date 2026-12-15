<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa chương - AoiBara</title>
</head>
<body>

    <h1>Chỉnh sửa chương</h1>

    {{-- Thông tin truyện sở hữu chương --}}
    <h2>Truyện: {{ $story->title }}</h2>

    <p>Mã truyện: {{ $story->id }}</p>
    <p>Mã chương: {{ $chapter->id }}</p>
    <p>Lượt xem: {{ $chapter->views_count }}</p>

    <form method="POST"
          action="{{ route('admin.stories.chapters.update', [$story, $chapter]) }}">

        @csrf
        @method('PUT')

        {{-- Số chương --}}
        <div>
            <label for="chapter_number">Số chương</label><br>

            <input type="number"
                   id="chapter_number"
                   name="chapter_number"
                   min="1"
                   step="1"
                   value="{{ old('chapter_number', $chapter->chapter_number) }}"
                   required>

            @error('chapter_number')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Tiêu đề chương --}}
        <div>
            <label for="title">Tiêu đề chương</label><br>

            <input type="text"
                   id="title"
                   name="title"
                   maxlength="255"
                   value="{{ old('title', $chapter->title) }}"
                   required>

            @error('title')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Nội dung chương --}}
        <div>
            <label for="content">Nội dung chương</label><br>

            <textarea id="content"
                      name="content"
                      rows="20"
                      cols="100"
                      required>{{ old('content', $chapter->content) }}</textarea>

            @error('content')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Loại chương --}}
        <div>
            <label for="is_vip">Loại chương</label><br>

            <select id="is_vip" name="is_vip" required>

                <option value="0"
                    @selected(old('is_vip', $chapter->is_vip) == 0)>
                    Miễn phí
                </option>

                <option value="1"
                    @selected(old('is_vip', $chapter->is_vip) == 1)>
                    VIP
                </option>

            </select>

            @error('is_vip')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Giá mở khóa --}}
        <div>
            <label for="coin_price">Giá xu</label><br>

            <input type="number"
                   id="coin_price"
                   name="coin_price"
                   min="0"
                   step="1"
                   value="{{ old('coin_price', $chapter->coin_price) }}">

            @error('coin_price')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Trạng thái chương --}}
        <div>
            <label for="status">Trạng thái</label><br>

            <select id="status" name="status" required>

                <option value="published"
                    @selected(old('status', $chapter->status) === 'published')>
                    Đã đăng
                </option>

                <option value="hidden"
                    @selected(old('status', $chapter->status) === 'hidden')>
                    Đã ẩn
                </option>

            </select>

            @error('status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Lưu thay đổi</button>

        <a href="{{ route('admin.stories.chapters.index', $story) }}">
            Quay lại
        </a>

    </form>

    {{-- Điều chỉnh giá xu theo loại chương --}}
    <script>
        const isVip = document.getElementById('is_vip');
        const coinPrice = document.getElementById('coin_price');

        function updateCoinPrice() {
            if (isVip.value === '0') {
                coinPrice.value = 0;
                coinPrice.readOnly = true;
                coinPrice.min = 0;
                coinPrice.required = false;
            } else {
                coinPrice.readOnly = false;
                coinPrice.min = 1;
                coinPrice.required = true;
            }
        }

        isVip.addEventListener('change', updateCoinPrice);

        updateCoinPrice();
    </script>

</body>
</html>
