@extends('layouts.public', ['title' => 'Xác nhận nạp xu — AoiBara'])
@section('content')
<div class="page-wrap auth-page payment-page">
    <header class="discovery-heading"><h1>Xác nhận nạp xu</h1></header>
    <div class="payment-summary">
        <div class="payment-summary__top"><h2>Tóm tắt thanh toán</h2> @if(parse_url(config('services.vnpay.url', ''), PHP_URL_HOST) === 'sandbox.vnpayment.vn')<span class="sandbox-tag">Sandbox</span>@endif </div>
        <p class="payment-meta">Gói xu · {{ $coinPackage->name }}</p>
        <div class="payment-amounts">
            <div><span>Tổng thanh toán</span><strong>{{ number_format($coinPackage->price_amount, 0, ',', '.') }} VNĐ</strong></div>
            <div><span>Xu nhận được</span><strong>{{ number_format($coinPackage->coin_amount, 0, ',', '.') }} xu</strong></div>
        </div>
        <p class="payment-meta">Phương thức · VNPAY</p>
        <p>Xu chỉ được cộng sau khi hệ thống xác minh thanh toán thành công.</p>
        @error('confirmation_token')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        <form class="payment-actions" method="POST" action="{{ route('payment-orders.store', $coinPackage) }}">
            @csrf
            <input type="hidden" name="confirmation_token" value="{{ $confirmationToken }}">
            <button class="ab-button" type="submit">Tiếp tục đến VNPAY</button>
            <a class="ab-button ab-button--quiet" href="{{ route('wallet.index') }}">Quay lại Ví</a>
        </form>
    </div>
</div>
@endsection
