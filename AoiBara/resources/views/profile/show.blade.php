<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Thông tin cá nhân - AoiBara</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #111827;
            color: #f3f4f6;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .card {
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 25px;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #60a5fa;
        }

        .default-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 48px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 10px;
            border-bottom: 1px solid #374151;
            text-align: left;
            overflow-wrap: anywhere;
        }

        th {
            width: 35%;
            color: #9ca3af;
        }

        .active {
            color: #4ade80;
        }

        .coin {
            color: #facc15;
            font-weight: bold;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            text-decoration: none;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #475569;
        }

        .success {
            background: #14532d;
            color: #bbf7d0;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #7f1d1d;
            color: #fecaca;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Thông tin cá nhân</h1>

        {{-- Thông báo thành công --}}
        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Thông báo lỗi --}}
        @if (session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">

            {{-- Ảnh đại diện và tên người dùng --}}
            <div class="profile-header">

                @if ($user->avatar)

                    <img
                        src="{{ asset('storage/' . $user->avatar) }}"
                        alt="Ảnh đại diện của {{ $user->name }}"
                        class="avatar"
                    >

                @else

                    {{-- Hiển thị chữ cái đầu tiên nếu chưa có ảnh --}}
                    <div class="default-avatar">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>

                @endif

                <h2>{{ $user->name }}</h2>

            </div>

            {{-- Thông tin tài khoản --}}
            <table>

                <tr>
                    <th>Tên người dùng</th>
                    <td>{{ $user->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>

                <tr>
                    <th>Vai trò</th>
                    <td>Người đọc</td>
                </tr>

                <tr>
                    <th>Trạng thái</th>
                    <td>
                        @if ($user->status === 'active')
                            <span class="active">
                                Đang hoạt động
                            </span>
                        @else
                            Đã khóa
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Số dư xu</th>

                    <td class="coin">
                        {{ number_format(
                            $user->coin_balance,
                            0,
                            ',',
                            '.'
                        ) }} xu
                    </td>
                </tr>

                <tr>
                    <th>Ngày tham gia</th>
                    <td>
                        {{ $user->created_at?->format('d/m/Y H:i') ?? 'Chưa cập nhật' }}
                    </td>
                </tr>

            </table>

            {{-- Các chức năng liên quan --}}
            <div class="actions">

                <a href="{{ route('profile.edit') }}"
                   class="btn">
                    Chỉnh sửa thông tin
                </a>

                {{-- Thay đổi mật khẩu --}}
                <a href="{{ route('profile.password.edit') }}"
                class="btn">
                    Đổi mật khẩu
                </a>

                <a href="{{ route('wallet.index') }}"
                   class="btn">
                    Ví xu
                </a>

                <a href="{{ route('reading-history.index') }}"
                   class="btn">
                    Lịch sử đọc
                </a>

                <a href="{{ route('stories.index') }}"
                   class="btn btn-secondary">
                    Danh sách truyện
                </a>

            </div>

        </div>

    </div>

</body>

</html>
