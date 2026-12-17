@extends('layouts.admin', ['title' => ($genre ? 'Sửa thể loại' : 'Thêm thể loại') . ' — AoiBara', 'active' => 'genres', 'sectionLabel' => 'Quản lý thể loại'])

@section('content')
    <header class="admin-page-heading"><div><span class="eyebrow">NỘI DUNG / THỂ LOẠI</span><h1>{{ $genre ? 'Sửa nhãn thể loại mẫu' : 'Thêm thể loại' }}</h1><p>Biểu mẫu minh họa, chưa cập nhật danh mục.</p></div><a class="ab-button ab-button--quiet" href="{{ route('admin.genres.index') }}">← Danh sách thể loại</a></header>
    <form class="admin-form-card admin-form-card--narrow" data-demo-form="admin"><div class="admin-form-grid"><label class="admin-form-wide">Tên thể loại<input name="name" value="{{ $genre ?? '' }}" placeholder="Nhập tên thể loại" required></label></div><div class="admin-form-actions"><a class="ab-button ab-button--quiet" href="{{ route('admin.genres.index') }}">Hủy</a><button class="ab-button" type="submit">{{ $genre ? 'Lưu thay đổi' : 'Thêm thể loại' }} · demo</button></div><p class="admin-disclaimer">Lưu ý: danh mục chuẩn và cách xử lý truyện đang dùng thể loại này chưa được chốt trong UI demo.</p></form>
@endsection
