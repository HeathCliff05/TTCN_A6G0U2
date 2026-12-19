@extends('layouts.admin', ['title' => 'Quản lý thể loại — AoiBara'])
@section('content')
<header class="admin-page-heading"><div><span class="eyebrow">Nội dung</span><h1>Quản lý thể loại</h1><p>{{ $genres->count() }} thể loại</p></div><a class="ab-button" href="{{ route('admin.genres.create') }}">Thêm thể loại</a></header>
@include('components.site.messages')
<div class="ui-table-wrap"><table class="ui-table"><thead><tr><th>Thể loại</th><th>Số truyện</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
@forelse($genres as $genre)
<tr><td>{{ $genre->name }}</td><td>{{ $genre->stories_count }}</td><td>{{ $genre->status === 'active' ? 'Hoạt động' : 'Ngừng hoạt động' }}</td>
<td><div class="table-actions"><a href="{{ route('admin.genres.edit', $genre) }}">Sửa</a>
<form method="POST" action="{{ route('admin.genres.destroy', $genre) }}" data-genre="{{ $genre->name }}" onsubmit="return confirm('Xóa thể loại ' + this.dataset.genre + '?')">
@csrf
@method('DELETE')
<button type="submit" @disabled($genre->stories_count > 0)>Xóa</button></form></div></td></tr>
@empty
<tr><td colspan="4">Chưa có thể loại.</td></tr>
@endforelse
</tbody></table></div>
@endsection
