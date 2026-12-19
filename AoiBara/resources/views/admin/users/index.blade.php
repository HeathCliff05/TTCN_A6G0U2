@extends('layouts.admin', ['title' => 'Người đọc — AoiBara'])
@section('content')
<div class="users-management">
    <h1>Quản lý tài khoản người đọc</h1>
    @if (session('success')) <div class="success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="error">{{ session('error') }}</div> @endif
    @if ($errors->any())
        <div class="error">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
    @endif
    <section class="users-panel">
        <form action="{{ route('admin.users.index') }}" method="GET" class="users-filter">
            <div><label for="keyword">Tìm kiếm tài khoản</label>
                <input type="search" id="keyword" name="keyword" value="{{ $keyword }}" placeholder="Nhập tên hoặc email..." maxlength="255">
            </div>
            <div><label for="status">Trạng thái</label>
                <select name="status" id="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" @selected($status === 'active')>Đang hoạt động</option>
                    <option value="locked" @selected($status === 'locked')>Đã khóa</option>
                </select>
            </div>
            <div class="users-filter-actions">
                <button type="submit" class="users-btn users-btn--primary">Tìm kiếm</button>
                <a class="users-btn users-btn--ghost" href="{{ route('admin.users.index') }}">Đặt lại</a>
            </div>
        </form>
    </section>
    <section class="users-panel">
        <p class="users-summary">Tổng số tài khoản phù hợp <strong>{{ $users->total() }}</strong></p>
        <div class="users-table-wrap">
            <table class="users-table">
                <thead><tr><th>ID</th><th>Ảnh</th><th>Tên người dùng</th><th>Email</th><th>Số dư xu</th><th>Trạng thái</th><th>Ngày đăng ký</th><th>Thao tác</th></tr></thead>
                <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td data-label="ID">{{ $user->id }}</td>
                        <td data-label="Ảnh" class="users-avatar-cell">
                            @if ($user->avatar)
                                <img class="users-avatar" src="{{ asset('storage/' . $user->avatar) }}" alt="">
                            @else
                                <span class="users-avatar users-avatar--fallback" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                            @endif
                        </td>
                        <td data-label="Tên" class="users-name">{{ $user->name }}</td>
                        <td data-label="Email" class="users-email">{{ $user->email }}</td>
                        <td data-label="Số dư xu" class="users-balance">{{ number_format($user->coin_balance, 0, ',', '.') }} xu</td>
                        <td data-label="Trạng thái">
                            @if ($user->status === 'active') <span class="users-status users-status--active">Đang hoạt động</span>
                            @elseif ($user->status === 'locked') <span class="users-status users-status--locked">Đã khóa</span>
                            @else Không xác định @endif
                        </td>
                        <td data-label="Ngày đăng ký">{{ $user->created_at?->format('d/m/Y H:i') ?? 'Chưa cập nhật' }}</td>
                        <td data-label="Thao tác">
                            <div class="users-row-actions">
                                <a class="users-btn users-btn--secondary" href="{{ route('admin.users.show', ['user' => $user, 'keyword' => $keyword, 'status' => $status, 'page' => $users->currentPage()]) }}">Chi tiết</a>
                                @if (in_array($user->status, ['active', 'locked'], true))
                                    <form method="POST" action="{{ $user->status === 'active' ? route('admin.users.lock', $user) : route('admin.users.unlock', $user) }}" data-name="{{ $user->name }}" data-action="{{ $user->status === 'active' ? 'khóa' : 'mở khóa' }}" onsubmit="return confirm('Bạn có chắc muốn ' + this.dataset.action + ' tài khoản ' + this.dataset.name + '?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="users-btn {{ $user->status === 'active' ? 'users-btn--danger' : 'users-btn--success' }}">{{ $user->status === 'active' ? 'Khóa' : 'Mở khóa' }}</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="users-empty">Không tìm thấy tài khoản phù hợp.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="users-pagination">
                @if (!$users->onFirstPage()) <a class="users-btn users-btn--ghost" href="{{ $users->previousPageUrl() }}">Trang trước</a> @endif
                <span>Trang {{ $users->currentPage() }} / {{ $users->lastPage() }}</span>
                @if ($users->hasMorePages()) <a class="users-btn users-btn--ghost" href="{{ $users->nextPageUrl() }}">Trang sau</a> @endif
            </div>
        @endif
    </section>
</div>
@endsection
