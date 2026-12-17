@extends('layouts.admin', ['title' => 'Quản lý thể loại — AoiBara', 'active' => 'genres', 'sectionLabel' => 'Quản lý thể loại'])

@section('content')
    <header class="admin-page-heading"><div><span class="eyebrow">NỘI DUNG</span><h1>Quản lý thể loại</h1><p>Danh mục mẫu dùng để xem bố cục quản trị.</p></div><a class="ab-button" href="{{ route('admin.genres.create') }}">＋ Thêm thể loại</a></header>
    <section class="admin-table-card"><div class="admin-table-toolbar"><strong>{{ count($genres) }} thể loại mẫu</strong><span class="admin-demo-tag">Taxonomy minh họa</span></div><div class="admin-genre-grid">@foreach ($genres as $genre)<article class="admin-genre-card"><span class="admin-genre-symbol" aria-hidden="true">◇</span><strong>{{ $genre }}</strong><a href="{{ route('admin.genres.edit', \Illuminate\Support\Str::slug($genre)) }}">Sửa nhãn mẫu</a></article>@endforeach</div></section>
    <p class="admin-disclaimer">Danh sách trên không xác lập taxonomy chính thức; thay đổi chỉ là UI demo.</p>
@endsection
