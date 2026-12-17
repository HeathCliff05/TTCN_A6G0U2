@extends('layouts.public', ['title' => 'Ví xu — AoiBara'])

@section('content')
    @php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
    <div class="page-wrap wallet-page">
        <header class="profile-heading"><span class="eyebrow">Ví Người đọc</span><h1>Ví xu</h1><p>Thông tin ví minh họa để duyệt giao diện.</p></header>
        @if (($mode ?? 'guest') !== 'reader')
            <section class="auth-required"><span class="profile-avatar" aria-hidden="true">✦</span><h2>Đăng nhập để xem ví xu</h2><p>Ví xu được trình bày trong trạng thái Reader demo.</p><a class="ab-button" href="{{ route('login') }}">Đăng nhập</a></section>
        @else
            <section class="wallet-balance-card">
                <div><span>Số dư minh họa</span><strong>✦ {{ number_format($wallet['balance_sample'], 0, ',', '.') }} xu</strong></div>
                <span class="wallet-sample-label">Số dư mẫu · Không thể chi tiêu</span>
            </section>

            <section class="section-block" aria-labelledby="wallet-packages-heading">
                <div class="section-heading"><div><span class="eyebrow">Tham khảo</span><h2 id="wallet-packages-heading">Gói xu cố định</h2><p>Gói và giá trị dưới đây lấy từ prototype để trình bày mẫu.</p></div></div>
                <div class="wallet-package-grid">
                    @foreach ($wallet['packages_sample'] as $package)
                        <article class="wallet-package-card"><strong>✦ {{ number_format($package['coins'], 0, ',', '.') }} xu</strong><span>{{ $package['price'] }} · mẫu</span><button class="ab-button ab-button--quiet" type="button" disabled>Nạp xu sẽ bổ sung sau</button></article>
                    @endforeach
                </div>
                <p class="demo-caption">Chưa có chức năng tạo đơn, nạp xu hoặc thanh toán.</p>
            </section>

            <section class="section-block" aria-labelledby="wallet-history-heading">
                <div class="section-heading"><div><span class="eyebrow">Dữ liệu minh họa</span><h2 id="wallet-history-heading">Lịch sử giao dịch mẫu</h2><p>Các trạng thái không đại diện cho giao dịch thật.</p></div></div>
                <div class="wallet-table-wrap">
                    <table class="wallet-table"><thead><tr><th>Thời gian</th><th>Đơn / giao dịch</th><th>Trạng thái</th><th>Xu</th></tr></thead><tbody>
                        @foreach ($wallet['transactions_sample'] as $transaction)
                            <tr><td>{{ $transaction['date'] }}</td><td>{{ $transaction['description'] }}</td><td><span class="wallet-status wallet-status--{{ $transaction['kind'] }}">{{ $transaction['status'] }}</span></td><td>{{ $transaction['coins'] }}</td></tr>
                        @endforeach
                    </tbody></table>
                </div>
            </section>
        @endif
    </div>
@endsection
