@extends('layouts.public', ['title' => 'Kết quả thanh toán — AoiBara'])
@section('content')
@php
    $states = [
        'paid' => ['✓', 'Thanh toán thành công', 'Giao dịch đã được xác nhận.'],
        'pending' => ['…', 'Đang chờ xác minh', 'Hãy kiểm tra Ví sau. Vui lòng chưa nạp lại.'],
        'failed' => ['×', 'Thanh toán thất bại', 'Xu chưa được cộng.'],
        'cancelled' => ['×', 'Đơn đã hủy', 'Xu chưa được cộng.'],
        'expired' => ['◷', 'Đơn đã hết hạn', 'Vui lòng kiểm tra Ví trước khi tạo đơn mới.'],
    ];
    $state = $states[$order->status] ?? $states['pending'];
@endphp
<div class="page-wrap payment-page">
    <section class="payment-summary payment-result" role="status">
        <span class="payment-result__icon payment-result--{{ $order->status }}" aria-hidden="true">{{ $state[0] }}</span>
        <h1>{{ $state[1] }}</h1><p>{{ $state[2] }}</p>
        <p class="payment-meta">Mã đơn · {{ $order->order_code }}</p>
        @if($order->status === 'paid' && $order->verified_at && $order->coinTransaction)
            <p><strong>{{ number_format($order->coinTransaction->amount, 0, ',', '.') }} xu</strong> đã được cộng.</p>
        @endif
        @if(\Illuminate\Support\Facades\Route::has('wallet.index'))
            <a class="ab-button" href="{{ route('wallet.index') }}">Về Ví xu</a>
        @endif
    </section>
</div>
@endsection
