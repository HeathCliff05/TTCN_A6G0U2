@extends('layouts.public', ['title' => 'Đăng nhập — AoiBara'])
@section('content')
<div class="page-wrap auth-page">
    <h1>Đăng nhập</h1>
    @if(session('success')) <div class="ui-alert ui-alert--success" role="status">{{ session('success') }}</div> @endif
    <div class="ui-form">
    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div>
            <label for="email">Email</label>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required>

            @error('email')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="password">Mật khẩu</label>

            <input type="password"
                   id="password"
                   name="password"
                   required>

            @error('password')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Đăng nhập</button>
    </form>
    </div>
    <p class="auth-switch"><a href="{{ route('register') }}">Đăng ký</a></p>
</div>

@endsection
