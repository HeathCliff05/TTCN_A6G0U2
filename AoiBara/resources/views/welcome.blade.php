<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>AoiBara</title>
</head>
<body>

    <h1>AoiBara</h1>

    @auth
        <h2>Đăng nhập thành công!</h2>

        <p>Tên: {{ auth()->user()->name }}</p>
        <p>Email: {{ auth()->user()->email }}</p>
        <p>Vai trò: {{ auth()->user()->role }}</p>
        <p>Số dư xu: {{ auth()->user()->coin_balance }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit">Đăng xuất</button>
        </form>
    @else
        <p>Bạn chưa đăng nhập.</p>

        <a href="{{ route('login') }}">Đăng nhập</a>
        <a href="{{ route('register') }}">Đăng ký</a>
    @endauth

</body>
</html>
