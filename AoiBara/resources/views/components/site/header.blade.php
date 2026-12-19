<header class="site-header">
    <div class="header-inner">
        <button class="menu-toggle" type="button" data-menu-toggle aria-label="Mở menu" aria-expanded="false" aria-controls="primary-navigation">☰</button>
        <a class="brand" href="{{ url('/') }}"><img class="brand-image" src="{{ asset('images/aoibara-logo.png') }}" alt="AoiBara"></a>
        <nav class="main-nav" id="primary-navigation" data-main-nav aria-label="Điều hướng chính">
            <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Trang chủ</a>
            <a href="{{ route('stories.index') }}" @if(request()->routeIs('stories.index')) aria-current="page" @endif>Khám phá</a>
            @auth
                @if(auth()->user()->role === 'reader')
                    @if(\Illuminate\Support\Facades\Route::has('profile.show'))
                        <a href="{{ route('profile.show') }}" @if(request()->routeIs('profile.show')) aria-current="page" @endif>Hồ sơ</a>
                    @endif
                    <a href="{{ route('wallet.index') }}">Ví xu</a>
                    <a href="{{ route('reading-history.index') }}">Lịch sử đọc</a>
                @elseif(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.stories.index') }}">Quản trị</a>
                @endif
            @endauth
        </nav>
        <form class="header-search" action="{{ route('stories.index') }}" method="GET" role="search">
            <span aria-hidden="true">⌕</span>
            <input type="search" name="keyword" value="{{ request()->query('keyword') }}" maxlength="255" placeholder="Tìm tên truyện, tác giả..." aria-label="Tìm truyện">
            <button class="visually-hidden" type="submit">Tìm kiếm</button>
        </form>
        <div class="header-actions">
            @guest
                <a class="ab-button ab-button--quiet" href="{{ route('login') }}">Đăng nhập</a>
                <a class="ab-button" href="{{ route('register') }}">Đăng ký</a>
            @else
                @php($account = auth()->user())
                @if ($account->role === 'reader' && \Illuminate\Support\Facades\Route::has('profile.show'))
                    <a class="header-account" href="{{ route('profile.show') }}" title="{{ $account->name }}">
                @else
                    <div class="header-account" title="{{ $account->name }}">
                @endif
                    @if ($account->avatar)
                        <img class="header-account-avatar" src="{{ asset('storage/' . $account->avatar) }}" alt="">
                    @else
                        <span class="header-account-avatar header-account-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($account->name, 0, 1)) }}</span>
                    @endif
                    <span class="header-account-name">{{ $account->name }}</span>
                @if ($account->role === 'reader' && \Illuminate\Support\Facades\Route::has('profile.show'))
                    </a>
                @else
                    </div>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="header-logout" type="submit">Đăng xuất</button></form>
            @endguest
        </div>
    </div>
</header>
