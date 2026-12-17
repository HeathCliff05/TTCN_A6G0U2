<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0D0B12">
    <title>{{ $title ?? 'AoiBara — Thế giới truyện của bạn' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['page-discovery' => request()->routeIs('discovery')])>
    <div class="demo-bar">
        <span>BẢN DEMO · Nội dung và trạng thái người dùng chỉ mang tính minh họa</span>
        <nav class="demo-switch" aria-label="Chọn trạng thái xem trước">
            <a href="{{ route('home') }}" @class(['active' => ($mode ?? 'guest') === 'guest'])>Khách</a>
            <a href="{{ route('home', ['preview' => 'reader']) }}" @class(['active' => ($mode ?? 'guest') === 'reader'])>Người đọc</a>
        </nav>
    </div>

    @include('components.site.header', ['mode' => $mode ?? 'guest'])

    <main id="main-content">
        @yield('content')
    </main>

    @include('components.site.footer')
    <div class="demo-toast" role="status" aria-live="polite" data-demo-toast hidden></div>
</body>
</html>
