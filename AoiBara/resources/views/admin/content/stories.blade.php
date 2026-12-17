@extends('layouts.admin', ['title' => 'Quản lý truyện — AoiBara', 'active' => 'stories', 'sectionLabel' => 'Quản lý truyện'])

@extends('layouts.admin', [
    'title' => 'Quản lý truyện — AoiBara',
    'active' => 'stories',
    'sectionLabel' => 'Quản lý truyện'
])

@section('content')

<header class="admin-page-heading">
    <div>
        <span class="eyebrow">NỘI DUNG</span>
        <h1>Quản lý truyện</h1>
        <p>Danh sách truyện mẫu.</p>
    </div>

    <a class="ab-button" href="{{ route('admin.stories.create') }}">
        ＋ Thêm truyện
    </a>
</header>

<section class="admin-table-card">

    <form class="admin-story-filter"
          action="{{ route('admin.stories.index') }}"
          method="GET">

        <input
            type="search"
            name="q"
            placeholder="Tìm tên truyện hoặc người ghi công..."
            value="{{ $search ?? '' }}"
        >

        <select name="genre">
            <option value="">Tất cả thể loại</option>

            @foreach ($genres as $genre)
                <option value="{{ $genre }}"
                    @selected(($selectedGenre ?? '') === $genre)>
                    {{ $genre }}
                </option>
            @endforeach
        </select>

        <select name="status">
            <option value="">Tất cả trạng thái</option>
            <option value="Đang ra"
                @selected(($selectedStatus ?? '') === 'Đang ra')>
                Đang ra
            </option>
            <option value="Hoàn thành"
                @selected(($selectedStatus ?? '') === 'Hoàn thành')>
                Hoàn thành
            </option>
        </select>

        <button class="ab-button" type="submit">
            Lọc
        </button>

        <a class="ab-button ab-button--quiet"
           href="{{ route('admin.stories.index') }}">
            Xóa lọc
        </a>

    </form>

    <div class="admin-table-toolbar">
        <strong>{{ count($stories) }} truyện mẫu</strong>
        <span class="admin-demo-tag">Chỉ xem trước</span>
    </div>

    <div class="admin-table-scroll">
        <table class="admin-table">

            <thead>
                <tr>
                    <th>Truyện</th>
                    <th>Người ghi công</th>
                    <th>Thể loại</th>
                    <th>Trạng thái</th>
                    <th>Chương</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($stories as $story)

                    <tr>
                        <td>
                            <strong>{{ $story['title'] }}</strong>
                            <small>{{ $story['slug'] }}</small>
                        </td>

                        <td>{{ $story['credit_name'] }}</td>

                        <td>{{ $story['genre'] }}</td>

                        <td>
                            <span class="admin-state-pill">
                                {{ $story['status_label'] }}
                            </span>
                        </td>

                        <td>{{ $story['chapter_count_sample'] }}</td>

                        <td class="admin-actions">
                            <a href="{{ route('admin.stories.edit', $story['slug']) }}">
                                Sửa
                            </a>

                            <a href="{{ route('admin.chapters.index', ['story' => $story['slug']]) }}">
                                Quản lý chương
                            </a>

                            <button
                                type="button"
                                data-confirm-delete
                                data-item-name="{{ $story['title'] }}">
                                Xóa · mẫu
                            </button>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            <div class="admin-empty-inline">
                                Không tìm thấy truyện phù hợp.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>
</section>
<p class="admin-disclaimer">
    Danh sách sử dụng dữ liệu mẫu, chưa kết nối Database.
</p>

@endsection
