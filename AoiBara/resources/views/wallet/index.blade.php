@extends('layouts.public', ['title' => 'Ví xu — AoiBara'])
@section('content')
<div class="page-wrap wallet-page">
    <header class="discovery-heading"><span class="eyebrow">Người đọc</span><h1>Ví xu</h1></header>
    @include('components.site.messages')
    <section class="wallet-balance-card"><div><span>Số dư hiện tại · {{ $user->name }}</span><strong>{{ number_format($user->coin_balance, 0, ',', '.') }} xu</strong></div></section>
    <section class="section-block"><div class="section-heading"><h2>Nạp xu</h2></div>
        <div class="wallet-package-grid">
        @forelse($coinPackages as $coinPackage)
            <article class="wallet-package-card"><strong>{{ $coinPackage->name }}</strong><span>{{ number_format($coinPackage->coin_amount, 0, ',', '.') }} xu</span>
                <span>{{ number_format($coinPackage->price_amount, 0, ',', '.') }} {{ $coinPackage->currency }}</span>
                <a class="ab-button" href="{{ route('payment-orders.create', $coinPackage) }}">Chọn gói</a>
            </article>
        @empty <p class="empty-state">Hiện chưa có gói xu được cung cấp.</p> @endforelse
        </div>
    </section>
    <section class="section-block"><div class="section-heading"><h2>Lịch sử giao dịch</h2></div>
        @forelse($transactions as $transaction)
            @php($label = ['topup' => 'Nạp xu', 'chapter_unlock' => 'Mở khóa chương VIP', 'admin_credit' => 'Cộng xu thủ công'][$transaction->type] ?? $transaction->type)
            <article class="wallet-entry">
                <div>
                    <strong>{{ $label }}</strong>
                    @if($transaction->description)<p>{{ $transaction->description }}</p>@endif
                    <time>{{ $transaction->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</time>
            <small>Số dư {{ number_format($transaction->balance_before, 0, ',', '.') }} → {{ number_format($transaction->balance_after, 0, ',', '.') }} xu</small></div>
            <strong>{{ number_format($transaction->amount, 0, ',', '.') }} xu</strong></article>
        @empty <p class="empty-state">Bạn chưa có giao dịch nào.</p> @endforelse
        @if($transactions->hasPages())<nav class="discovery-pagination">
            @unless($transactions->onFirstPage())<a class="ab-button ab-button--quiet" href="{{ $transactions->previousPageUrl() }}">← Trước</a>@endunless
            <span>Trang {{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}</span>
            @if($transactions->hasMorePages())<a class="ab-button ab-button--quiet" href="{{ $transactions->nextPageUrl() }}">Sau →</a>@endif
        </nav>@endif
    </section>
</div>
@endsection
