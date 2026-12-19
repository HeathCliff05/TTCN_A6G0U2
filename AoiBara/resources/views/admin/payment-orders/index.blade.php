@extends('layouts.admin', ['title' => 'Đơn nạp — AoiBara'])
@section('content')
@php
    $labels = ['pending' => 'Chờ thanh toán', 'paid' => 'Đã thanh toán', 'failed' => 'Thất bại', 'cancelled' => 'Đã hủy', 'expired' => 'Hết hạn'];
@endphp
<div class="page-wrap">
    <div class="section-heading"><h1>Quản lý đơn nạp</h1><a class="ab-button ab-button--quiet" href="{{ route('admin.coin-packages.index') }}">Gói xu</a></div>
    <form class="ui-form order-filter" method="GET" action="{{ route('admin.payment-orders.index') }}">
        <label>Từ khóa <input name="keyword" maxlength="255" value="{{ request('keyword') }}" placeholder="Mã đơn, mã giao dịch, tên, email"></label>
        <label>Trạng thái <select name="status"><option value="">Tất cả</option>
            @foreach($labels as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach
        </select></label>
        <button type="submit">Tìm kiếm</button><a href="{{ route('admin.payment-orders.index') }}">Xóa bộ lọc</a>
    </form>
    @if($errors->any())<div class="ui-alert" role="alert">{{ $errors->first() }}</div>@endif
    <p>Tổng số đơn · {{ $paymentOrders->total() }}</p>
    <div class="ui-table-wrap"><table class="ui-table">
        <thead><tr><th>Mã đơn</th><th>Người đọc</th><th>Gói / xu</th><th>Số tiền</th><th>VNPAY</th><th>Trạng thái</th><th>Ngày tạo</th><th></th></tr></thead>
        <tbody>
        @forelse($paymentOrders as $order)
            <tr><td>{{ $order->order_code }}</td><td>{{ $order->user?->name ?? 'Không có' }}<small>{{ $order->user?->email }}</small></td>
                <td>{{ $order->package_name_snapshot }}<small>{{ number_format($order->coin_amount, 0, ',', '.') }} xu</small></td>
                <td>{{ number_format($order->amount, 0, ',', '.') }} {{ $order->currency }}</td>
                <td>{{ strtoupper($order->payment_provider) }}</td><td><span class="order-status order-status--{{ $order->status }}">{{ $labels[$order->status] ?? 'Không xác định' }}</span></td>
                <td>{{ $order->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</td>
                <td><a href="{{ route('admin.payment-orders.show', ['paymentOrder' => $order->id, ...request()->only(['keyword','status','page'])]) }}">Chi tiết</a></td></tr>
        @empty <tr><td colspan="8">Không tìm thấy đơn nạp.</td></tr> @endforelse
        </tbody>
    </table></div>
    @if($paymentOrders->hasPages())<nav class="discovery-pagination">
        @unless($paymentOrders->onFirstPage())<a href="{{ $paymentOrders->previousPageUrl() }}">← Trước</a>@endunless
        <span>Trang {{ $paymentOrders->currentPage() }} / {{ $paymentOrders->lastPage() }}</span>
        @if($paymentOrders->hasMorePages())<a href="{{ $paymentOrders->nextPageUrl() }}">Sau →</a>@endif
    </nav>@endif
</div>
@endsection
