@extends('layouts.public', ['title' => 'Đăng ký — AoiBara'])

@section('content')
    <div class="page-wrap auth-page">
        <div class="auth-intro"><span class="eyebrow">Tài khoản AoiBara</span><h1>Tạo tài khoản</h1><p>Bắt đầu lưu lại những câu chuyện bạn yêu thích.</p></div>
        <div class="auth-tabs" role="tablist" aria-label="Tài khoản"><a href="{{ route('login') }}">Đăng nhập</a><a class="is-active" aria-current="page" href="{{ route('register') }}">Đăng ký</a></div>
        <form class="auth-card" data-demo-form="auth" autocomplete="off">
            <label for="register-name">Tên hiển thị</label><input id="register-name" name="name" type="text" placeholder="Tên của bạn" autocomplete="off" required>
            <label for="register-email">Email</label><input id="register-email" name="email" type="email" placeholder="ban@email.com" autocomplete="off" required>
            <label for="register-password">Mật khẩu</label><input id="register-password" name="password" type="password" placeholder="••••••••" autocomplete="new-password" required>
            <label for="register-confirm">Xác nhận mật khẩu</label><input id="register-confirm" name="password_confirmation" type="password" placeholder="Nhập lại mật khẩu" autocomplete="new-password" required>
            <button class="ab-button" type="submit">Tạo tài khoản</button>
            <p class="demo-caption">Biểu mẫu demo không tạo tài khoản, không gửi và không lưu dữ liệu.</p>
        </form>
        <p class="auth-switch">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
        <a class="text-link" href="{{ route('home') }}">← Về trang chủ</a>
    </div>
@endsection
