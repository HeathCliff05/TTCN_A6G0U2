@extends('layouts.public', ['title' => 'Đăng nhập — AoiBara'])

@section('content')
    <div class="page-wrap auth-page">
        <div class="auth-intro"><span class="eyebrow">Tài khoản AoiBara</span><h1>Chào mừng trở lại</h1><p>Đăng nhập để theo dõi truyện và tiếp tục hành trình đọc.</p></div>
        <div class="auth-tabs" role="tablist" aria-label="Tài khoản"><a class="is-active" aria-current="page" href="{{ route('login') }}">Đăng nhập</a><a href="{{ route('register') }}">Đăng ký</a></div>
        <form class="auth-card" data-demo-form="auth" autocomplete="off">
            <label for="login-email">Email</label><input id="login-email" name="email" type="email" placeholder="ban@email.com" autocomplete="off" required>
            <label for="login-password">Mật khẩu</label><input id="login-password" name="password" type="password" placeholder="••••••••" autocomplete="new-password" required>
            <button class="ab-button" type="submit">Đăng nhập</button>
            <p class="demo-caption">Biểu mẫu demo không gửi hoặc lưu thông tin đăng nhập.</p>
        </form>
        <p class="auth-switch">Bạn chưa có tài khoản? <a href="{{ route('register') }}">Tạo tài khoản mới</a></p>
        <a class="text-link" href="{{ route('home') }}">← Về trang chủ</a>
    </div>
@endsection
