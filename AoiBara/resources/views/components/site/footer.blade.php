<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-about"><a class="brand" href="{{ url('/') }}"><img class="brand-image" src="{{ asset('images/aoibara-logo.png') }}" alt="AoiBara"></a><p>Góc nhỏ dành cho những câu chuyện đáng nhớ.</p></div>
        <nav class="footer-nav" aria-label="Liên kết cuối trang"><a href="{{ url('/') }}">Trang chủ</a><a href="{{ route('stories.index') }}">Khám phá</a></nav>
        <div class="footer-meta">© {{ date('Y') }} AoiBara</div>
    </div>
</footer>
