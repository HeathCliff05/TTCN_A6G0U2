<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Chỉnh sửa thông tin - AoiBara</title>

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
            max-width: 650px;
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

        input {
            width: 100%;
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

        input[readonly] {
            background: #374151;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .avatar-section {
            text-align: center;
            margin-bottom: 25px;
        }

        .avatar {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #60a5fa;
        }

        .default-avatar {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 50px;
            font-weight: bold;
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

        .error {
            background: #7f1d1d;
            color: #fecaca;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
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

        [hidden] {
            display: none !important;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Chỉnh sửa thông tin cá nhân</h1>

        {{-- Thông báo lỗi hệ thống --}}
        @if (session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">

            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Hiển thị ảnh đại diện hiện tại --}}
                <div class="avatar-section">

                    <img
                        id="avatar-preview"
                        class="avatar"
                        alt="Ảnh đại diện"

                        @if ($user->avatar)
                            src="{{ asset('storage/' . $user->avatar) }}"
                        @else
                            hidden
                        @endif
                    >

                    @if (!$user->avatar)

                        <div class="default-avatar"
                             id="default-avatar">

                            {{ mb_strtoupper(
                                mb_substr($user->name, 0, 1)
                            ) }}

                        </div>

                    @endif

                    <p>Ảnh đại diện</p>

                </div>

                {{-- Tên người dùng --}}
                <div class="form-group">

                    <label for="name">
                        Tên người dùng
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        maxlength="100"
                        required
                    >

                    @error('name')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Email chỉ được xem --}}
                <div class="form-group">

                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        value="{{ $user->email }}"
                        readonly
                    >

                    <div class="hint">
                        Email đăng ký không thể thay đổi.
                    </div>

                </div>

                {{-- Tải ảnh đại diện mới --}}
                <div class="form-group">

                    <label for="avatar">
                        Thay đổi ảnh đại diện
                    </label>

                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <div class="hint">
                        Hỗ trợ JPG, JPEG, PNG và WEBP.
                        Dung lượng tối đa 4 MB.
                        <br>
                        Để trống nếu muốn giữ ảnh hiện tại.
                    </div>

                    @error('avatar')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Nút chức năng --}}
                <div class="actions">

                    <button type="submit" class="btn">
                        Lưu thay đổi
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
        // Lấy các thành phần trên giao diện
        const avatarInput = document.getElementById('avatar');

        const avatarPreview = document.getElementById('avatar-preview');

        const defaultAvatar = document.getElementById('default-avatar');

        // Lưu đường dẫn ảnh ban đầu
        const originalAvatar = avatarPreview.getAttribute('src');

        let previewUrl = null;

        // Xử lý khi người dùng chọn ảnh mới
        avatarInput.addEventListener('change', function () {

            const file = this.files[0];

            // Giải phóng đường dẫn xem trước cũ
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            // Khôi phục ảnh ban đầu
            function restoreAvatar() {

                if (originalAvatar) {
                    avatarPreview.src = originalAvatar;
                    avatarPreview.hidden = false;
                } else {
                    avatarPreview.removeAttribute('src');
                    avatarPreview.hidden = true;
                }

                if (defaultAvatar) {
                    defaultAvatar.hidden = false;
                }
            }

            // Không chọn ảnh
            if (!file) {
                restoreAvatar();
                return;
            }

            // Các định dạng ảnh được hỗ trợ
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            // Kiểm tra định dạng
            if (!allowedTypes.includes(file.type)) {

                alert('Vui lòng chọn ảnh JPG, JPEG, PNG hoặc WEBP.');

                this.value = '';

                restoreAvatar();

                return;
            }

            // Kiểm tra dung lượng 4 MB
            if (file.size > 4 * 1024 * 1024) {

                alert('Dung lượng ảnh không được vượt quá 4 MB.');

                this.value = '';

                restoreAvatar();

                return;
            }

            // Tạo đường dẫn tạm để xem trước ảnh
            previewUrl = URL.createObjectURL(file);

            avatarPreview.src = previewUrl;

            avatarPreview.hidden = false;

            // Ẩn avatar mặc định
            if (defaultAvatar) {
                defaultAvatar.hidden = true;
            }
        });
    </script>

</body>

</html>
