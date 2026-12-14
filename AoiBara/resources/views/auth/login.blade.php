<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - AoiBara</title>
</head>
<body>

    <h2>Đăng nhập</h2>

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

    <p>
        Chưa có tài khoản?
        <a href="{{ route('register') }}">Đăng ký</a>
    </p>

</body>
</html>
