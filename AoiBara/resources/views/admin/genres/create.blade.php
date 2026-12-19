@extends('layouts.admin', ['title' => 'Thêm mới — AoiBara'])
@section('content')
<div class="page-wrap admin-form-page">
    <h1>Thêm mới</h1>
    <div class="ui-form">
    <form method="POST" action="{{ route('admin.genres.store') }}">
        @csrf

        <div>
            <label for="name">Tên thể loại</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   maxlength="100"
                   required>

            @error('name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="status">Trạng thái</label>

            <select name="status" id="status" required>

                <option value="active"
                    @selected(old('status', 'active') === 'active')>
                    Hoạt động
                </option>

                <option value="inactive"
                    @selected(old('status') === 'inactive')>
                    Ngừng hoạt động
                </option>

            </select>

            @error('status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Thêm thể loại</button>

        <a href="{{ route('admin.genres.index') }}">
            Quay lại
        </a>
    </form>
    </div>
</div>

@endsection
