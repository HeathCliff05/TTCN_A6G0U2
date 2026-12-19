@extends('layouts.admin', ['title' => 'Quản lý chương — AoiBara'])
@section('content')
<header class="admin-page-heading"><div><span class="eyebrow">Nội dung</span><h1>Quản lý chương</h1><p>{{ $story->title }}</p></div><a class="ab-button" href="{{ route('admin.stories.chapters.create', $story) }}">Thêm chương</a></header>
@include('components.site.messages')
<section class="story-detail-card">
@include('components.stories.model-cover', ['modifier' => 'story-detail-cover'])
<div class="story-detail-copy"><h2>{{ $story->title }}</h2><p>{{ $story->author_name ?: 'Chưa cập nhật tác giả' }}</p><p>{{ $story->genres->pluck('name')->implode(', ') }}</p>
@include('components.stories.status', ['status' => $story->publication_status])
<p>{{ $story->description }}</p>
<a class="text-link" href="{{ route('admin.stories.index') }}">← Danh sách truyện</a>
</div></section>
<div class="ui-table-wrap"><table class="ui-table"><thead><tr><th>Chương</th><th>Loại</th><th>Trạng thái</th><th>Lượt xem</th><th>Thao tác</th></tr></thead><tbody>
@forelse($chapters as $chapter)
<tr><td>{{ $chapter->chapter_number }} · {{ $chapter->title }}</td><td>{{ $chapter->is_vip ? 'VIP · ' . $chapter->coin_price . ' xu' : 'Miễn phí' }}</td>
<td>{{ $chapter->status === 'published' ? 'Đã đăng' : 'Ẩn' }}</td><td>{{ $chapter->views_count }}</td>
<td><a href="{{ route('admin.stories.chapters.edit', [$story, $chapter]) }}">Sửa</a></td></tr>
@empty
<tr><td colspan="5">Chưa có chương.</td></tr>
@endforelse
</tbody></table></div>
@endsection
