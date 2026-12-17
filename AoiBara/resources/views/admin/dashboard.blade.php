@extends('layouts.admin', ['title' => 'Dashboard Admin — AoiBara', 'active' => 'dashboard', 'sectionLabel' => 'Tổng quan'])

@section('content')
    <header class="admin-page-heading"><div><span class="eyebrow">KHÔNG GIAN QUẢN TRỊ</span><h1>Dashboard</h1><p>Chào mừng trở lại. Đây là bản tổng quan dữ liệu minh họa.</p></div><span class="admin-date-chip">Dữ liệu demo</span></header>

    <section class="admin-metric-grid" aria-label="Tổng quan hệ thống">
        @foreach ($metrics as $metric)
            <article class="admin-metric-card"><div class="admin-metric-top"><span>{{ $metric['label'] }}</span><span class="admin-metric-icon" aria-hidden="true">{{ $metric['icon'] }}</span></div><strong>{{ $metric['value'] }}</strong><small>{{ $metric['note'] }}</small></article>
        @endforeach
    </section>
    <p class="admin-disclaimer">Các thẻ chỉ hiển thị số mẫu. Công thức và báo cáo chi tiết thuộc Feature 14.</p>

    <section class="admin-section-block" aria-labelledby="admin-shortcuts-heading">
        <div class="admin-section-heading"><div><h2 id="admin-shortcuts-heading">Truy cập nhanh</h2><p>Mở các khu vực quản lý của hệ thống.</p></div></div>
        <div class="admin-shortcut-grid">
            @foreach ($shortcuts as $shortcut)
                <a class="admin-shortcut-card" href="{{ $shortcut['url'] }}"><span class="admin-shortcut-icon" aria-hidden="true">{{ $shortcut['icon'] }}</span><span><strong>{{ $shortcut['title'] }}</strong><small>{{ $shortcut['description'] }}</small></span><span class="admin-shortcut-arrow" aria-hidden="true">→</span></a>
            @endforeach
        </div>
    </section>

    <section class="admin-note-card"><span class="admin-note-icon" aria-hidden="true">i</span><div><strong>Luồng đăng nhập theo vai trò</strong><p>Sau khi xác thực thật: Admin vào Dashboard, Người đọc vào Trang chủ Reader. Bản demo chưa xác thực hoặc phân quyền tài khoản.</p></div></section>
@endsection
