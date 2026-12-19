@extends('layouts.admin', ['title' => 'Chi tiết đơn nạp — AoiBara'])
@section('content')
@php
    $labels = ['pending' => 'Chờ thanh toán', 'paid' => 'Đã thanh toán', 'failed' => 'Thất bại', 'cancelled' => 'Đã hủy', 'expired' => 'Hết hạn'];
    $date = fn ($value) => $value?->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') ?? 'Chưa có';
    $transaction = $paymentOrder->coinTransaction;
@endphp
<div class="page-wrap order-detail">
    <h1>Chi tiết đơn nạp</h1>
    <a href="{{ route('admin.payment-orders.index', request()->only(['keyword','status','page'])) }}">← Quay lại danh sách</a>
    <section class="ui-form"><h2>Thông tin đơn</h2>
        <dl><dt>Mã đơn</dt><dd>{{ $paymentOrder->order_code }}</dd><dt>Trạng thái</dt><dd><span class="order-status order-status--{{ $paymentOrder->status }}">{{ $labels[$paymentOrder->status] ?? 'Không xác định' }}</span></dd>
        <dt>Ngày tạo</dt><dd>{{ $date($paymentOrder->created_at) }}</dd><dt>Hết hạn</dt><dd>{{ $date($paymentOrder->expires_at) }}</dd></dl>
    </section>
    <section class="ui-form"><h2>Người đọc</h2>
        <dl><dt>Tên</dt><dd>{{ $paymentOrder->user?->name ?? 'Không có' }}</dd><dt>Email</dt><dd>{{ $paymentOrder->user?->email ?? 'Không có' }}</dd><dt>ID</dt><dd>{{ $paymentOrder->user?->id ?? 'Không có' }}</dd></dl>
    </section>
    <section class="ui-form"><h2>Gói xu tại thời điểm tạo đơn</h2>
        <dl><dt>Tên gói</dt><dd>{{ $paymentOrder->package_name_snapshot }}</dd><dt>Số xu</dt><dd>{{ number_format($paymentOrder->coin_amount, 0, ',', '.') }} xu</dd>
        <dt>Số tiền</dt><dd>{{ number_format($paymentOrder->amount, 0, ',', '.') }} {{ $paymentOrder->currency }}</dd></dl>
    </section>
    <section class="ui-form"><h2>Thanh toán</h2>
        <dl><dt>Cổng</dt><dd>{{ strtoupper($paymentOrder->payment_provider) }}</dd><dt>Mã giao dịch</dt><dd>{{ $paymentOrder->provider_transaction_id ?? 'Chưa có' }}</dd>
        <dt>Thanh toán lúc</dt><dd>{{ $date($paymentOrder->paid_at) }}</dd><dt>Xác minh lúc</dt><dd>{{ $date($paymentOrder->verified_at) }}</dd><dt>Lý do thất bại</dt><dd>{{ $paymentOrder->failure_reason ?? 'Không có' }}</dd></dl>
    </section>
    <section class="ui-form"><h2>Biến động số dư xu</h2>
        @if($transaction)
            <dl><dt>ID giao dịch</dt><dd>{{ $transaction->id }}</dd><dt>Loại</dt><dd>{{ $transaction->type === 'topup' ? 'Nạp xu' : $transaction->type }}</dd>
            <dt>Trước</dt><dd>{{ number_format($transaction->balance_before, 0, ',', '.') }} xu</dd>
            <dt>Biến động</dt><dd>{{ number_format($transaction->amount, 0, ',', '.') }} xu</dd>
            <dt>Sau</dt><dd>{{ number_format($transaction->balance_after, 0, ',', '.') }} xu</dd>
            <dt>Nội dung</dt><dd>{{ $transaction->description }}</dd><dt>Ghi nhận lúc</dt><dd>{{ $date($transaction->created_at) }}</dd></dl>
        @elseif($paymentOrder->status === 'paid')
            <p class="ui-alert" role="alert">Đơn đã thanh toán nhưng chưa có giao dịch xu. Cần kiểm tra và đối soát.</p>
        @else <p>Đơn chưa phát sinh giao dịch xu.</p> @endif
    </section>
</div>
@endsection
