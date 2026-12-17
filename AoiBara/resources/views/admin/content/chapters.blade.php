@extends('layouts.admin', ['title' => 'Quản lý chương — AoiBara', 'active' => 'chapters', 'sectionLabel' => 'Quản lý chương'])

@section('content')
    <header class="admin-page-heading"><div><span class="eyebrow">NỘI DUNG</span><h1>Quản lý chương</h1><p>Danh sách chương dùng dữ liệu mẫu, có thể lọc theo truyện.</p></div><a class="ab-button"href="{{ route('admin.chapters.create', $selectedStory ? ['story' => $selectedStory] : []) }}">＋ Thêm chương</a></header>
    <section class="admin-table-card"><div class="admin-table-toolbar"><strong>{{ count($chapters) }} chương mẫu</strong><form action="{{ route('admin.chapters.index') }}" method="get"><label for="admin-story-filter">Truyện</label><select id="admin-story-filter" name="story" onchange="this.form.submit()"><option value="">Tất cả</option>@foreach ($stories as $story)<option value="{{ $story['slug'] }}" @selected($selectedStory === $story['slug'])>{{ $story['title'] }}</option>@endforeach</select></form></div><div class="admin-table-scroll"><table class="admin-table"><thead><tr><th>Chương</th><th>Truyện</th><th>Quyền đọc · mẫu</th><th>Giá xu · mẫu</th><th>Hiển thị · mẫu</th><th>Thao tác</th></tr></thead><tbody>
        @forelse ($chapters as $chapter)
            <tr><td><strong>Chương {{ $chapter['number'] }}</strong><small>{{ $chapter['title'] }}</small></td><td>{{ $chapter['story_title'] }}</td><td><span class="admin-state-pill">{{ $chapter['access_sample'] }}</span></td><td>{{ $chapter['price_sample'] }}</td><td>{{ $chapter['visibility_sample'] }}</td><td class="admin-actions"><a href="{{ route('admin.chapters.edit', $chapter['id']) }}">Sửa</a><button type="button" data-admin-demo-action="hide">Ẩn · mẫu</button></td></tr>
        @empty
            <tr><td colspan="6"><div class="admin-empty-inline">Không có chương mẫu cho truyện này.</div></td></tr>
        @endforelse
    </tbody></table></div></section>
    <p class="admin-disclaimer">Ẩn chương không xóa lịch sử; quyền VIP đã mở trước đó vẫn được giữ theo nghiệp vụ đã chốt.</p>
@endsection
