@extends('layouts.public', ['title' => 'Đăng ký — AoiBara'])
@section('content')
<div class="page-wrap auth-page">
    <h1>Đăng ký</h1>
    @if(session('success')) <div class="ui-alert ui-alert--success" role="status">{{ session('success') }}</div> @endif
    <div class="ui-form">
    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div>
            <label for="name">Tên người dùng</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" required>

            @error('name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>

            @error('email')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="password">Mật khẩu</label>
            <input type="password" id="password"
                   name="password" required>

            @error('password')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="password_confirmation">
                Xác nhận mật khẩu
            </label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation" required>
        </div>

        <br>

        <button type="submit">Đăng ký</button>
    </form>
    </div>
    <p class="auth-switch"><a href="{{ route('login') }}">Đăng nhập</a></p>
</div>

@endsection
