<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Quản lý tài khoản - AoiBara</title>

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
            max-width: 1400px;
            margin: auto;
        }

        .card {
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        h1 {
            margin-top: 0;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 15px;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            background: #111827;
            border: 1px solid #4b5563;
            border-radius: 6px;
            color: white;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #60a5fa;
        }

        .btn {
            display: inline-block;
            padding: 12px 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;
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

        .btn-danger {
            background: #dc2626;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .btn-success {
            background: #16a34a;
        }

        .btn-success:hover {
            background: #15803d;
        }

        .btn-small {
            padding: 8px 12px;
            font-size: 13px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th,
        td {
            padding: 15px 10px;
            border-bottom: 1px solid #374151;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #111827;
            color: #d1d5db;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #293548;
        }

        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }

        .default-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        .active {
            display: inline-block;
            background: #14532d;
            color: #86efac;
            padding: 6px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .locked {
            display: inline-block;
            background: #7f1d1d;
            color: #fca5a5;
            padding: 6px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .coin {
            color: #facc15;
            font-weight: bold;
            white-space: nowrap;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .actions form {
            margin: 0;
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

        .empty {
            text-align: center;
            color: #9ca3af;
            padding: 35px;
        }

        .summary {
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Quản lý tài khoản người dùng</h1>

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

        {{-- Lỗi kiểm tra dữ liệu --}}
        @if ($errors->any())

            <div class="error">

                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

        @endif

        {{-- Tìm kiếm và lọc tài khoản --}}
        <div class="card">

            <form action="{{ route('admin.users.index') }}"
                  method="GET"
                  class="filter-form">

                {{-- Từ khóa tìm kiếm --}}
                <div class="form-group">

                    <label for="keyword">
                        Tìm kiếm tài khoản
                    </label>

                    <input
                        type="text"
                        id="keyword"
                        name="keyword"
                        value="{{ $keyword }}"
                        placeholder="Nhập tên hoặc email..."
                        maxlength="255"
                    >

                </div>

                {{-- Lọc trạng thái --}}
                <div class="form-group">

                    <label for="status">
                        Trạng thái
                    </label>

                    <select name="status" id="status">

                        <option value="">
                            Tất cả trạng thái
                        </option>

                        <option
                            value="active"
                            @selected($status === 'active')>
                            Đang hoạt động
                        </option>

                        <option
                            value="locked"
                            @selected($status === 'locked')>
                            Đã khóa
                        </option>

                    </select>

                </div>

                <button type="submit" class="btn">
                    Tìm kiếm
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-secondary">
                    Đặt lại
                </a>

            </form>

        </div>

        {{-- Danh sách tài khoản --}}
        <div class="card">

            <div class="summary">

                Tổng số tài khoản phù hợp:

                <strong>{{ $users->total() }}</strong>

            </div>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Ảnh đại diện</th>
                            <th>Tên người dùng</th>
                            <th>Email</th>
                            <th>Số dư xu</th>
                            <th>Trạng thái</th>
                            <th>Ngày đăng ký</th>
                            <th>Thao tác</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($users as $user)

                            <tr>

                                {{-- Mã tài khoản --}}
                                <td>{{ $user->id }}</td>

                                {{-- Ảnh đại diện --}}
                                <td>

                                    @if ($user->avatar)

                                        <img
                                            src="{{ asset('storage/' . $user->avatar) }}"
                                            alt="{{ $user->name }}"
                                            class="avatar"
                                        >

                                    @else

                                        <div class="default-avatar">

                                            {{ mb_strtoupper(
                                                mb_substr($user->name, 0, 1)
                                            ) }}

                                        </div>

                                    @endif

                                </td>

                                {{-- Tên người dùng --}}
                                <td>
                                    {{ $user->name }}
                                </td>

                                {{-- Email --}}
                                <td>
                                    {{ $user->email }}
                                </td>

                                {{-- Số dư xu --}}
                                <td class="coin">

                                    {{ number_format(
                                        $user->coin_balance,
                                        0,
                                        ',',
                                        '.'
                                    ) }} xu

                                </td>

                                {{-- Trạng thái --}}
                                <td>

                                    @if ($user->status === 'active')

                                        <span class="active">
                                            Đang hoạt động
                                        </span>

                                    @elseif ($user->status === 'locked')

                                        <span class="locked">
                                            Đã khóa
                                        </span>

                                    @else

                                        Không xác định

                                    @endif

                                </td>

                                {{-- Ngày đăng ký --}}
                                <td>

                                    {{ $user->created_at?->format('d/m/Y H:i')
                                        ?? 'Chưa cập nhật' }}

                                </td>

                                {{-- Các thao tác quản lý --}}
                                <td>

                                    <div class="actions">

                                        {{-- Xem chi tiết --}}
                                        <a href="{{ route(
                                            'admin.users.show',
                                            [
                                                'user' => $user,
                                                'keyword' => $keyword,
                                                'status' => $status,
                                                'page' => $users->currentPage(),
                                            ]
                                        ) }}"
                                           class="btn btn-small">

                                            Chi tiết

                                        </a>

                                        {{-- Khóa tài khoản --}}
                                        @if ($user->status === 'active')

                                            <form
                                                action="{{ route(
                                                    'admin.users.lock',
                                                    $user
                                                ) }}"
                                                method="POST"
                                                data-name="{{ $user->name }}"
                                                onsubmit="return confirm(
                                                    'Bạn có chắc muốn khóa tài khoản '
                                                    + this.dataset.name + '?'
                                                )">

                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="btn btn-danger btn-small">

                                                    Khóa

                                                </button>

                                            </form>

                                        {{-- Mở khóa tài khoản --}}
                                        @elseif ($user->status === 'locked')

                                            <form
                                                action="{{ route(
                                                    'admin.users.unlock',
                                                    $user
                                                ) }}"
                                                method="POST"
                                                data-name="{{ $user->name }}"
                                                onsubmit="return confirm(
                                                    'Bạn có chắc muốn mở khóa tài khoản '
                                                    + this.dataset.name + '?'
                                                )">

                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="btn btn-success btn-small">

                                                    Mở khóa

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="empty">

                                    Không tìm thấy tài khoản phù hợp.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Phân trang --}}
            @if ($users->hasPages())

                <div class="pagination">

                    @if (!$users->onFirstPage())

                        <a href="{{ $users->previousPageUrl() }}"
                           class="btn btn-secondary">

                            Trang trước

                        </a>

                    @endif

                    <span>

                        Trang {{ $users->currentPage() }}
                        / {{ $users->lastPage() }}

                    </span>

                    @if ($users->hasMorePages())

                        <a href="{{ $users->nextPageUrl() }}"
                           class="btn btn-secondary">

                            Trang sau

                        </a>

                    @endif

                </div>

            @endif

        </div>

    </div>

</body>

</html>
