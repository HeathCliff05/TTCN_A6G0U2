@extends('layouts.public', ['title' => 'Hồ sơ — AoiBara'])
@section('content')
<div class="page-wrap profile-read-page">
    <header class="discovery-heading"><span class="eyebrow">Người đọc</span><h1>Hồ sơ cá nhân</h1></header>
    <section class="profile-read-card">
        <div class="profile-read-head">
            @if($user->avatar)
                <img class="profile-read-avatar" src="{{ asset('storage/' . $user->avatar) }}" alt="Ảnh đại diện của {{ $user->name }}">
            @else
                <span class="profile-read-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            @endif
            <div><h2>{{ $user->name }}</h2><p>{{ $user->email }}</p></div>
        </div>
        <dl class="profile-read-fields">
            <dt>Vai trò</dt><dd>Người đọc</dd>
            <dt>Trạng thái</dt><dd>{{ $user->status === 'active' ? 'Đang hoạt động' : 'Đã khóa' }}</dd>
            <dt>Số dư xu</dt><dd>{{ number_format($user->coin_balance, 0, ',', '.') }} xu</dd>
            <dt>Ngày tham gia</dt><dd>{{ $user->created_at?->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y') ?? 'Chưa cập nhật' }}</dd>
        </dl>
        <div class="profile-read-actions">
            <a class="ab-button" href="{{ route('profile.edit') }}">Sửa hồ sơ</a>
            <a class="ab-button ab-button--quiet" href="{{ route('profile.password.edit') }}">Đổi mật khẩu</a>
            @if(\Illuminate\Support\Facades\Route::has('wallet.index'))
                <a class="ab-button" href="{{ route('wallet.index') }}">Ví xu</a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('reading-history.index'))
                <a class="ab-button ab-button--quiet" href="{{ route('reading-history.index') }}">Lịch sử đọc</a>
            @endif
            <a class="ab-button ab-button--quiet" href="{{ route('stories.index') }}">Khám phá truyện</a>
        </div>
    </section>
</div>
@endsection
