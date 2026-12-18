<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Đổi mật khẩu - AoiBara</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #111827;
            color: #f3f4f6;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 600px;
            margin: auto;
        }

        .card {
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .password-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        input {
            width: 100%;
            min-width: 0;
            padding: 12px;
            background: #111827;
            border: 1px solid #4b5563;
            border-radius: 6px;
            color: white;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #60a5fa;
        }

        .toggle-password {
            background: #374151;
            border: none;
            color: white;
            border-radius: 6px;
            padding: 12px;
            min-width: 65px;
            cursor: pointer;
        }

        .toggle-password:hover {
            background: #4b5563;
        }

        .hint {
            color: #9ca3af;
            font-size: 14px;
            margin-top: 8px;
            line-height: 1.5;
        }

        .validation-error {
            color: #f87171;
            font-size: 14px;
            margin-top: 8px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #475569;
        }

        .btn-secondary:hover {
            background: #64748b;
        }

        .required {
            color: #f87171;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Thay đổi mật khẩu</h1>

        <div class="card">

            <form action="{{ route('profile.password.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Mật khẩu hiện tại --}}
                <div class="form-group">

                    <label for="current_password">

                        Mật khẩu hiện tại

                        <span class="required">*</span>

                    </label>

                    <div class="password-group">

                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="current_password">
                            Hiện
                        </button>

                    </div>

                    @error('current_password')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Mật khẩu mới --}}
                <div class="form-group">

                    <label for="password">

                        Mật khẩu mới

                        <span class="required">*</span>

                    </label>

                    <div class="password-group">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            minlength="5"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password">
                            Hiện
                        </button>

                    </div>

                    <div class="hint">
                        Mật khẩu phải có ít nhất 5 ký tự,
                        tối đa 72 byte và khác mật khẩu hiện tại.
                    </div>

                    @error('password')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Xác nhận mật khẩu mới --}}
                <div class="form-group">

                    <label for="password_confirmation">

                        Xác nhận mật khẩu mới

                        <span class="required">*</span>

                    </label>

                    <div class="password-group">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password_confirmation">
                            Hiện
                        </button>

                    </div>

                    @error('password_confirmation')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Các nút chức năng --}}
                <div class="actions">

                    <button type="submit" class="btn">
                        Đổi mật khẩu
                    </button>

                    <a href="{{ route('profile.show') }}"
                       class="btn btn-secondary">
                        Hủy
                    </a>

                </div>

            </form>

        </div>

    </div>

    <script>
        // Xử lý hiện và ẩn mật khẩu
        document.querySelectorAll('.toggle-password')
            .forEach(function (button) {

                button.addEventListener('click', function () {

                    // Lấy ID ô mật khẩu tương ứng
                    const targetId = this.dataset.target;

                    const input = document.getElementById(targetId);

                    // Chuyển đổi trạng thái hiển thị
                    if (input.type === 'password') {

                        input.type = 'text';

                        this.textContent = 'Ẩn';

                    } else {

                        input.type = 'password';

                        this.textContent = 'Hiện';
                    }
                });
            });
    </script>

</body>

</html>
