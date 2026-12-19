@extends('layouts.admin', ['title' => 'Quản lý truyện — AoiBara'])
@section('content')
<header class="admin-page-heading"><div><span class="eyebrow">Nội dung</span><h1>Quản lý truyện</h1><p>{{ $stories->count() }} truyện</p></div><a class="admin-action primary" href="{{ route('admin.stories.create') }}">Thêm truyện</a></header>
@include('components.site.messages')
<div class="ui-table-wrap"><table class="ui-table">
<thead><tr><th>Truyện</th><th>Tác giả</th><th>Thể loại</th><th>Chương</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
<tbody>
@forelse($stories as $story)
<tr><td><div class="table-story">@include('components.stories.model-cover', ['modifier' => 'table-cover'])<strong>{{ $story->title }}</strong></div></td>
<td>{{ $story->author_name ?: 'Chưa cập nhật' }}</td><td>{{ $story->genres->pluck('name')->implode(', ') }}</td><td>{{ $story->chapters_count }}</td>
<td>@include('components.stories.status', ['status' => $story->publication_status])<small>{{ $story->visibility_status === 'visible' ? 'Hiển thị' : 'Ẩn' }}</small></td>
<td><div class="table-actions"><a class="admin-action" href="{{ route('admin.stories.edit', $story) }}">Sửa</a><a class="admin-action" href="{{ route('admin.stories.chapters.index', $story) }}">Quản lý chương</a></div></td></tr>
@empty
<tr><td colspan="6">Chưa có truyện.</td></tr>
@endforelse
</tbody></table></div>
@endsection
