<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - AoiBara</title>
</head>
<body>

    <h2>Đăng ký tài khoản</h2>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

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

        <a href="{{ route('login') }}">Đăng nhập</a>

</body>
</html>
