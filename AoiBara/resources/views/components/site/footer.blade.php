@php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-about">
            <a class="brand" href="{{ route('home', $previewParams) }}">
                <img class="brand-image" src="{{ asset('images/aoibara-logo.png') }}" alt="AoiBara">
            </a>
            <p>Góc nhỏ dành cho những câu chuyện đáng nhớ.</p>
        </div>

        <nav class="footer-nav" aria-label="Liên kết cuối trang">
            <a href="{{ route('home', $previewParams) }}">Trang chủ</a>
            <a href="{{ route('discovery', $previewParams) }}">Khám phá</a>
            <a href="{{ route('notifications', $previewParams) }}">Thông báo</a>
            <a href="{{ route('profile', $previewParams) }}">Tài khoản</a>
        </nav>

        <div class="footer-meta">
            <span>© {{ date('Y') }} AoiBara</span>
            <span>Giao diện demo · Dữ liệu minh họa</span>
        </div>
    </div>
</footer>
