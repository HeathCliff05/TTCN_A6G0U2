@php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
<header class="site-header">
    <div class="header-inner">
        <button class="menu-toggle" type="button" aria-label="Mở menu điều hướng" aria-expanded="false" aria-controls="primary-navigation" data-menu-toggle>
            <span aria-hidden="true">☰</span>
        </button>

        <a class="brand" href="{{ route('home', $previewParams) }}" aria-label="AoiBara — Trang chủ">
            <img class="brand-image" src="{{ asset('images/aoibara-logo.png') }}" alt="AoiBara">
        </a>

        <nav class="main-nav" id="primary-navigation" aria-label="Điều hướng chính" data-main-nav>
            <a href="{{ route('home', $previewParams) }}" aria-current="page">Trang chủ</a>
            <a href="{{ route('discovery', $previewParams) }}">Khám phá</a>
        </nav>

        <form class="header-search" action="{{ route('discovery', $previewParams) }}" method="get" role="search">
            @if ($previewParams)
                <input type="hidden" name="preview" value="reader">
            @endif
            <span aria-hidden="true">⌕</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm tên truyện..." aria-label="Tìm truyện">
            <button class="visually-hidden" type="submit">Tìm kiếm</button>
        </form>

        @if (($mode ?? 'guest') === 'reader')
            <div class="header-actions reader-actions" aria-label="Tài khoản người đọc minh họa">
                <a class="coin-balance" href="{{ route('wallet', $previewParams) }}" title="Xem ví xu minh họa">✦ 1.250 xu <small>(mẫu)</small></a>
                <a class="icon-link" href="{{ route('notifications', $previewParams) }}" aria-label="Thông báo">
                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <a class="user-avatar" href="{{ route('profile', $previewParams) }}" aria-label="Trang cá nhân người đọc">A</a>
            </div>
        @else
            <div class="header-actions guest-actions">
                <a class="ab-button ab-button--quiet" href="{{ route('login') }}">Đăng nhập</a>
                <a class="ab-button" href="{{ route('register') }}">Đăng ký</a>
            </div>
        @endif
    </div>
</header>
