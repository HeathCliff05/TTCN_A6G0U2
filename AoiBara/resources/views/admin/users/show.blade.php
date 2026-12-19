@extends('layouts.admin', ['title' => 'Chi tiết người đọc — AoiBara'])
@section('content')
<div class="page-wrap integrated-view">


    <div class="container">

        {{-- Tiêu đề trang --}}
        <div class="page-header">

            <h1>Chi tiết tài khoản</h1>

            <a href="{{ route('admin.users.index', $filters) }}"
               class="btn btn-secondary">

                ← Quay lại danh sách

            </a>

        </div>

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

        {{-- Thông tin tài khoản --}}
        <div class="card">

            <div class="profile">

                {{-- Ảnh đại diện --}}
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

                {{-- Tên và trạng thái --}}
                <div class="profile-info">

                    <h2>{{ $user->name }}</h2>

                    <p>{{ $user->email }}</p>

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

                </div>

            </div>

            {{-- Thông tin chi tiết --}}
            <div class="information">

                <div class="info-item">

                    <div class="info-label">
                        Mã tài khoản
                    </div>

                    <div class="info-value">
                        #{{ $user->id }}
                    </div>

                </div>

                <div class="info-item">

                    <div class="info-label">
                        Vai trò
                    </div>

                    <div class="info-value">
                        Người đọc
                    </div>

                </div>

                <div class="info-item">

                    <div class="info-label">
                        Ngày đăng ký
                    </div>

                    <div class="info-value">

                        {{ $user->created_at?->format('d/m/Y H:i:s')
                            ?? 'Chưa cập nhật' }}

                    </div>

                </div>

                <div class="info-item">

                    <div class="info-label">
                        Cập nhật tài khoản gần nhất
                    </div>

                    <div class="info-value">

                        {{ $user->updated_at?->format('d/m/Y H:i:s')
                            ?? 'Chưa cập nhật' }}

                    </div>

                </div>

            </div>

            {{-- Thao tác quản lý tài khoản --}}
            <div class="actions">

                @if ($user->status === 'active')

                    {{-- Khóa tài khoản --}}
                    <form
                        action="{{ route('admin.users.lock', $user) }}"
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
                            class="btn btn-danger">

                            Khóa tài khoản

                        </button>

                    </form>

                @elseif ($user->status === 'locked')

                    {{-- Mở khóa tài khoản --}}
                    <form
                        action="{{ route('admin.users.unlock', $user) }}"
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
                            class="btn btn-success">

                            Mở khóa tài khoản

                        </button>

                    </form>

                @endif

            </div>

            <div class="note">

                Việc khóa tài khoản sẽ ngăn người dùng đăng nhập
                và sử dụng các chức năng yêu cầu xác thực.
                Dữ liệu, số dư xu và quyền mở khóa chương VIP
                của tài khoản vẫn được giữ nguyên.

            </div>

        </div>

        {{-- Thông tin hoạt động --}}
        <div class="card">

            <h2>Thông tin hoạt động</h2>

            <div class="statistics">

                {{-- Số dư xu hiện tại --}}
                <div class="stat-card">

                    <div class="stat-title">
                        Số dư hiện tại
                    </div>

                    <div class="stat-value coin">

                        {{ number_format(
                            $user->coin_balance,
                            0,
                            ',',
                            '.'
                        ) }} xu

                    </div>

                </div>

                {{-- Số truyện có lịch sử đọc --}}
                <div class="stat-card">

                    <div class="stat-title">
                        Truyện trong lịch sử đọc
                    </div>

                    <div class="stat-value blue">

                        {{ number_format(
                            $user->reading_histories_count,
                            0,
                            ',',
                            '.'
                        ) }}

                    </div>

                </div>

                {{-- Số chương đã mở khóa --}}
                <div class="stat-card">

                    <div class="stat-title">
                        Chương VIP đã mở khóa
                    </div>

                    <div class="stat-value purple">

                        {{ number_format(
                            $user->chapter_unlocks_count,
                            0,
                            ',',
                            '.'
                        ) }}

                    </div>

                </div>

                {{-- Số đơn nạp thành công --}}
                <div class="stat-card">

                    <div class="stat-title">
                        Đơn nạp thành công
                    </div>

                    <div class="stat-value green">

                        {{ number_format(
                            $user->paid_orders_count,
                            0,
                            ',',
                            '.'
                        ) }}

                    </div>

                </div>

                {{-- Tổng số tiền đã nạp --}}
                <div class="stat-card">

                    <div class="stat-title">
                        Tổng tiền đã nạp
                    </div>

                    <div class="stat-value green">

                        {{ number_format(
                            $user->paid_total ?? 0,
                            0,
                            ',',
                            '.'
                        ) }} đ

                    </div>

                </div>

            </div>

        </div>

        {{-- Lịch sử giao dịch gần nhất --}}
        <div class="card">

            <h2>5 giao dịch xu gần nhất</h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Loại giao dịch</th>
                            <th>Số dư trước</th>
                            <th>Biến động</th>
                            <th>Số dư sau</th>
                            <th>Nội dung</th>
                            <th>Thời gian</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($transactions as $transaction)

                            <tr>

                                {{-- Mã giao dịch --}}
                                <td>
                                    #{{ $transaction->id }}
                                </td>

                                {{-- Loại giao dịch --}}
                                <td>

                                    @switch($transaction->type)

                                        @case('topup')

                                            <span class="green">
                                                Nạp xu
                                            </span>

                                            @break

                                        @case('admin_credit')

                                            <span class="blue">
                                                Admin cộng xu
                                            </span>

                                            @break

                                        @case('chapter_unlock')

                                            <span class="purple">
                                                Mở khóa chương VIP
                                            </span>

                                            @break

                                        @default

                                            {{ $transaction->type }}

                                    @endswitch

                                </td>

                                {{-- Số dư trước giao dịch --}}
                                <td class="amount">

                                    {{ number_format(
                                        $transaction->balance_before,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                {{-- Số xu biến động --}}
                                <td class="amount">

                                    @if (
                                        $transaction->balance_after
                                        > $transaction->balance_before
                                    )

                                        <span class="green">

                                            +{{ number_format(
                                                $transaction->amount,
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </span>

                                    @elseif (
                                        $transaction->balance_after
                                        < $transaction->balance_before
                                    )

                                        <span class="red">

                                            -{{ number_format(
                                                $transaction->amount,
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </span>

                                    @else

                                        0

                                    @endif

                                </td>

                                {{-- Số dư sau giao dịch --}}
                                <td class="amount coin">

                                    {{ number_format(
                                        $transaction->balance_after,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                {{-- Nội dung giao dịch --}}
                                <td>

                                    {{ $transaction->description
                                        ?? 'Không có nội dung' }}

                                </td>

                                {{-- Thời gian giao dịch --}}
                                <td>

                                    {{ $transaction->created_at?->format(
                                        'd/m/Y H:i:s'
                                    ) ?? 'Chưa cập nhật' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="empty">

                                    Tài khoản chưa phát sinh giao dịch xu.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Quay lại danh sách và giữ bộ lọc --}}
        <a href="{{ route('admin.users.index', $filters) }}"
           class="btn btn-secondary">

            ← Quay lại danh sách

        </a>

    </div>


</div>
@endsection
