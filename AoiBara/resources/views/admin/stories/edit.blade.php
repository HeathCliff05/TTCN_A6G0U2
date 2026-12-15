<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa truyện - AoiBara</title>
</head>
<body>

    <h1>Chỉnh sửa truyện</h1>

    <form method="POST"
          action="{{ route('admin.stories.update', $story) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Tên truyện --}}
        <div>
            <label for="title">Tên truyện</label><br>

            <input type="text"
                   id="title"
                   name="title"
                   value="{{ old('title', $story->title) }}"
                   maxlength="255"
                   required>

            @error('title')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Tên tác giả --}}
        <div>
            <label for="author_name">Tác giả</label><br>

            <input type="text"
                   id="author_name"
                   name="author_name"
                   value="{{ old('author_name', $story->author_name) }}"
                   maxlength="255">

            @error('author_name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Mô tả truyện --}}
        <div>
            <label for="description">Mô tả</label><br>

            <textarea id="description"
                      name="description"
                      rows="6"
                      cols="60"
                      required>{{ old('description', $story->description) }}</textarea>

            @error('description')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Hiển thị ảnh bìa hiện tại --}}
        <div>
            <label>Ảnh bìa hiện tại</label><br>

            <img
                src="{{ str_starts_with($story->cover_image, 'demo/')
                    ? asset($story->cover_image)
                    : asset('storage/' . $story->cover_image) }}"
                alt="{{ $story->title }}"
                width="120"
                height="160"
                style="object-fit: cover;">
        </div>

        <br>

        {{-- Thay đổi ảnh bìa nếu cần --}}
        <div>
            <label for="cover_image">Thay ảnh bìa</label><br>

            <input type="file"
                   id="cover_image"
                   name="cover_image"
                   accept="image/jpeg,image/png,image/webp">

            <p>Để trống nếu muốn giữ ảnh bìa hiện tại.</p>

            @error('cover_image')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Danh sách thể loại đang hoạt động --}}
        <div>
            <label>Thể loại</label><br>

            @forelse ($genres as $genre)
                <label>
                    <input type="checkbox"
                           name="genres[]"
                           value="{{ $genre->id }}"
                           @checked(in_array(
                               $genre->id,
                               (array) old('genres', $selectedGenres)
                           ))>

                    {{ $genre->name }}
                </label>
                <br>
            @empty
                <p>Chưa có thể loại đang hoạt động.</p>
            @endforelse

            @error('genres')
                <p style="color: red;">{{ $message }}</p>
            @enderror

            @error('genres.*')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Hiển thị các thể loại cũ đã ngừng hoạt động --}}
        @if ($story->genres->where('status', 'inactive')->isNotEmpty())
            <div>
                <p>Thể loại đã ngừng hoạt động đang liên kết với truyện:</p>

                @foreach ($story->genres->where('status', 'inactive') as $genre)
                    <span>{{ $genre->name }}</span><br>
                @endforeach

                <small>Các liên kết này sẽ được giữ nguyên.</small>
            </div>

            <br>
        @endif

        {{-- Trạng thái hiển thị --}}
        <div>
            <label for="visibility_status">
                Trạng thái hiển thị
            </label><br>

            <select id="visibility_status"
                    name="visibility_status"
                    required>

                <option value="visible"
                    @selected(old('visibility_status', $story->visibility_status) === 'visible')>
                    Hiển thị
                </option>

                <option value="hidden"
                    @selected(old('visibility_status', $story->visibility_status) === 'hidden')>
                    Ẩn
                </option>

            </select>

            @error('visibility_status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Tình trạng phát hành --}}
        <div>
            <label for="publication_status">
                Tình trạng phát hành
            </label><br>

            <select id="publication_status"
                    name="publication_status"
                    required>

                <option value="ongoing"
                    @selected(old('publication_status', $story->publication_status) === 'ongoing')>
                    Đang phát hành
                </option>

                <option value="completed"
                    @selected(old('publication_status', $story->publication_status) === 'completed')>
                    Hoàn thành
                </option>

                <option value="paused"
                    @selected(old('publication_status', $story->publication_status) === 'paused')>
                    Tạm ngừng
                </option>

                <option value="discontinued"
                    @selected(old('publication_status', $story->publication_status) === 'discontinued')>
                    Ngừng phát hành
                </option>

            </select>

            @error('publication_status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Nút thao tác --}}
        <button type="submit">Lưu thay đổi</button>

        <a href="{{ route('admin.stories.index') }}">
            Quay lại
        </a>

    </form>

</body>
</html>
