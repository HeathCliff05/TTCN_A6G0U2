<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Quản trị — AoiBara' }}</title>
    <link rel="stylesheet" href="{{ asset('aoibara-ui.css') . '?v=' . filemtime(public_path('aoibara-ui.css')) }}">
    <script src="{{ asset('aoibara-ui.js') }}" defer></script>
</head>
<body class="aoibara-ui admin-body">
<div class="admin-app">
    <aside class="admin-sidebar" data-admin-sidebar id="admin-sidebar">
            <button type="button" class="admin-menu-close" data-admin-menu-close>Đóng menu</button>
        <div class="admin-brand-row"><a class="admin-brand" href="{{ route('admin.stories.index') }}"><img src="{{ asset('images/aoibara-logo.png') }}" alt="AoiBara"></a><span class="admin-badge">ADMIN</span></div>
        <div class="admin-account"><span class="admin-avatar">A</span><div><strong>{{ auth()->user()->name }}</strong><small>Quản trị viên</small></div></div>
        <nav class="admin-nav" aria-label="Điều hướng quản trị">
            @if(\Illuminate\Support\Facades\Route::has('admin.dashboard'))
            <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) class="is-active" aria-current="page" @endif>Tổng quan</a>
            @endif
            <span class="admin-nav-label">Nội dung truyện</span>
            <a href="{{ route('admin.stories.index') }}" @if(request()->routeIs('admin.stories.index','admin.stories.create','admin.stories.edit','admin.stories.chapters.*')) class="is-active" aria-current="page" @endif>Truyện</a>
            <a href="{{ route('admin.genres.index') }}" @if(request()->routeIs('admin.genres.*')) class="is-active" aria-current="page" @endif>Thể loại</a>
            <span class="admin-nav-label">Xu &amp; giao dịch</span>
            <a href="{{ route('admin.coin-packages.index') }}" @if(request()->routeIs('admin.coin-packages.*')) class="is-active" aria-current="page" @endif>Gói xu</a>
            <a href="{{ route('admin.payment-orders.index') }}" @if(request()->routeIs('admin.payment-orders.*')) class="is-active" aria-current="page" @endif>Đơn nạp</a>
            @if(\Illuminate\Support\Facades\Route::has('admin.coin-transactions.index'))
            <a href="{{ route('admin.coin-transactions.index') }}" @if(request()->routeIs('admin.coin-transactions.*')) class="is-active" aria-current="page" @endif>Lịch sử giao dịch xu</a>
            @endif
            <span class="admin-nav-label">Tài khoản</span>
            <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) class="is-active" aria-current="page" @endif>Người đọc</a>
        </nav>
        <div class="admin-sidebar-bottom"><a href="{{ route('stories.index') }}">Về trang truyện</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="ab-button ab-button--quiet" type="submit">Đăng xuất</button></form>
        </div>
    </aside>
    <div class="admin-main-column">
        <header class="admin-topbar"><button class="admin-menu-toggle" data-admin-menu-toggle aria-controls="admin-sidebar" type="button" aria-expanded="false" aria-label="Mở menu quản trị">☰</button><span class="admin-topbar-title">Quản trị AoiBara</span></header>
        <main class="admin-main">@yield('content')</main>
    </div>
</div>
@stack('scripts')
</body>
</html>
