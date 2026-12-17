@extends('layouts.admin', ['title' => ($story ? 'Sửa truyện' : 'Thêm truyện') . ' — AoiBara', 'active' => 'stories', 'sectionLabel' => 'Quản lý truyện'])

@section('content')
    <header class="admin-page-heading"><div><span class="eyebrow">NỘI DUNG / TRUYỆN</span><h1>{{ $story ? 'Sửa truyện mẫu' : 'Thêm truyện' }}</h1><p>Biểu mẫu minh họa, chưa lưu vào hệ thống.</p></div><a class="ab-button ab-button--quiet" href="{{ route('admin.stories.index') }}">← Danh sách truyện</a></header>
    <form class="admin-form-card" data-demo-form="admin">
        <div class="admin-form-grid"><label>Tên truyện<input name="title" value="{{ $story['title'] ?? '' }}" placeholder="Nhập tên truyện"></label><label>Tên hiển thị ghi công<input name="credit_name" value="{{ $story['credit_name'] ?? '' }}" placeholder="Tên hiển thị trong truyện"></label>
            <label class="admin-form-wide">Ảnh bìa truyện<input type="file" id="story-cover-input" accept="image/*"><span class="admin-cover-preview"><img id="story-cover-preview"src="{{ !empty($story['cover']) ? asset($story['cover']) : '' }}"alt="Xem trước ảnh bìa"@if (empty($story['cover'])) hidden @endif><span id="story-cover-placeholder"@if (!empty($story['cover'])) hidden @endif>Chưa chọn ảnh bìa</span></span></label>
            <label>Thể loại<select name="genre"><option value="">Chọn thể loại mẫu</option>@foreach ($genres as $genre)<option value="{{ $genre }}" @selected(($story['genre'] ?? '') === $genre)>{{ $genre }}</option>@endforeach</select></label>
            <label>Nhãn nội dung mẫu<select name="status"><option>Đang ra · mẫu</option><option>Hoàn thành · mẫu</option></select></label>
            <label class="admin-form-wide">Giới thiệu<textarea name="summary" rows="5" placeholder="Nội dung mô tả mẫu">{{ $story['summary'] ?? '' }}</textarea></label>
            <fieldset class="admin-form-wide"><legend>Hiển thị nội dung · mẫu</legend><label class="admin-radio"><input type="radio" name="visibility" value="visible" checked> Đang hiển thị</label><label class="admin-radio"><input type="radio" name="visibility" value="hidden"> Ẩn</label><small>Ẩn truyện không xóa dữ liệu và không cho mở khóa mới.</small></fieldset>
        </div>
        <div class="admin-form-actions"><a class="ab-button ab-button--quiet" href="{{ route('admin.stories.index') }}">Hủy</a><button class="ab-button" type="submit">{{ $story ? 'Lưu thay đổi' : 'Tạo truyện' }} · demo</button></div>
        <p class="admin-disclaimer">Các trường và lựa chọn là minh họa UI; tên field, trạng thái và validation chính thức chờ Backend.</p>
    </form>
@endsection
