<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'AoiBara' }}</title>
    <link rel="stylesheet" href="{{ asset('aoibara-ui.css') . '?v=' . filemtime(public_path('aoibara-ui.css')) }}">
    <script src="{{ asset('aoibara-ui.js') }}" defer></script>
</head>
<body @class(['aoibara-ui', 'reader-scene', 'page-discovery' => request()->routeIs('stories.index'), 'page-home' => request()->is('/')])>
    @include('components.site.header')
    <main id="main-content">@yield('content')</main>
    @include('components.site.footer')
    @stack('scripts')
</body>
</html>
