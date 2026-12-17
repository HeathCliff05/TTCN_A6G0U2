<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0D0B12">
    <title>{{ $title ?? 'Quản trị — AoiBara' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-app">
        <aside class="admin-sidebar" data-admin-sidebar>
            <div class="admin-brand-row">
                <a class="admin-brand" href="{{ route('admin.dashboard') }}" aria-label="AoiBara Admin — Dashboard"><img src="{{ asset('images/aoibara-logo.png') }}" alt="AoiBara"></a>
                <span class="admin-badge">ADMIN DEMO</span>
            </div>
            <div class="admin-account"><span class="admin-avatar">AD</span><span><strong>Quản trị viên</strong><small>Trạng thái minh họa</small></span></div>
            <nav class="admin-nav" aria-label="Điều hướng quản trị">
                <span class="admin-nav-label">TỔNG QUAN</span>
                <a @class(['is-active' => ($active ?? '') === 'dashboard']) href="{{ route('admin.dashboard') }}"><span aria-hidden="true">▦</span> Dashboard</a>
                <span class="admin-nav-label">NỘI DUNG</span>
                <a @class(['is-active' => ($active ?? '') === 'stories']) href="{{ route('admin.stories.index') }}"><span aria-hidden="true">▤</span> Truyện</a>
                <a @class(['is-active' => ($active ?? '') === 'chapters']) href="{{ route('admin.chapters.index') }}"><span aria-hidden="true">☷</span> Chương</a>
                <a @class(['is-active' => ($active ?? '') === 'genres']) href="{{ route('admin.genres.index') }}"><span aria-hidden="true">◇</span> Thể loại</a>
                <span class="admin-nav-label">HỆ THỐNG</span>
                <a @class(['is-active' => ($active ?? '') === 'users']) href="{{ route('admin.module-placeholder', 'users') }}"><span aria-hidden="true">♙</span> Tài khoản</a>
                <a @class(['is-active' => ($active ?? '') === 'coins']) href="{{ route('admin.module-placeholder', 'coins') }}"><span aria-hidden="true">✦</span> Xu &amp; giao dịch</a>
                <a @class(['is-active' => ($active ?? '') === 'comments']) href="{{ route('admin.module-placeholder', 'comments') }}"><span aria-hidden="true">▤</span> Bình luận</a>
                <a @class(['is-active' => ($active ?? '') === 'statistics']) href="{{ route('admin.module-placeholder', 'statistics') }}"><span aria-hidden="true">▥</span> Thống kê</a>
            </nav>
            <div class="admin-sidebar-bottom"><a href="{{ route('home') }}">← Về trang public</a><a href="{{ route('login') }}">Đăng xuất demo</a></div>
        </aside>

        <div class="admin-main-column">
            <header class="admin-topbar">
                <button type="button" class="admin-menu-toggle" aria-label="Mở menu quản trị" aria-expanded="false" data-admin-menu-toggle>☰</button>
                <span class="admin-topbar-title">{{ $sectionLabel ?? 'Quản trị hệ thống' }}</span>
                <span class="admin-topbar-note">Bản xem trước · Chưa xác thực</span>
            </header>
            <main class="admin-main">@yield('content')</main>
        </div>
    </div>
    <div class="demo-toast" role="status" aria-live="polite" data-demo-toast hidden></div>
</body>
</html>
