<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn nạp - AoiBara</title>
</head>
<body>

    <h1>Quản lý đơn nạp</h1>

    <a href="{{ route('admin.coin-packages.index') }}">
        Quản lý gói xu
    </a>

    <hr>

    {{-- Tìm kiếm và lọc đơn nạp --}}
    <form method="GET"
          action="{{ route('admin.payment-orders.index') }}">

        <input
            type="text"
            name="keyword"
            value="{{ request('keyword') }}"
            placeholder="Mã đơn, mã giao dịch, tên, email..."
            maxlength="255"
            size="40"
        >

        <select name="status">

            <option value="">Tất cả trạng thái</option>

            <option value="pending"
                @selected(request('status') === 'pending')>
                Chờ thanh toán
            </option>

            <option value="paid"
                @selected(request('status') === 'paid')>
                Đã thanh toán
            </option>

            <option value="failed"
                @selected(request('status') === 'failed')>
                Thất bại
            </option>

            <option value="cancelled"
                @selected(request('status') === 'cancelled')>
                Đã hủy
            </option>

            <option value="expired"
                @selected(request('status') === 'expired')>
                Hết hạn
            </option>

        </select>

        <button type="submit">
            Tìm kiếm
        </button>

        <a href="{{ route('admin.payment-orders.index') }}">
            Xóa bộ lọc
        </a>

    </form>

    {{-- Thông báo lỗi --}}
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <p>
        Tổng số đơn nạp:
        <strong>{{ $paymentOrders->total() }}</strong>
    </p>

    {{-- Danh sách đơn nạp --}}
    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>STT</th>
                <th>Mã đơn nạp</th>
                <th>Người đọc</th>
                <th>Gói xu</th>
                <th>Số xu</th>
                <th>Số tiền</th>
                <th>Cổng thanh toán</th>
                <th>Trạng thái</th>
                <th>Thời gian tạo</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($paymentOrders as $paymentOrder)

                <tr>
                    <td>
                        {{ $paymentOrders->firstItem() + $loop->index }}
                    </td>

                    <td>{{ $paymentOrder->order_code }}</td>

                    <td>
                        {{ $paymentOrder->user->name }}
                        <br>
                        {{ $paymentOrder->user->email }}
                    </td>

                    <td>
                        {{ $paymentOrder->package_name_snapshot }}
                    </td>

                    <td>
                        {{ number_format($paymentOrder->coin_amount, 0, ',', '.') }}
                        xu
                    </td>

                    <td>
                        {{ number_format($paymentOrder->amount, 0, ',', '.') }}
                        {{ $paymentOrder->currency }}
                    </td>

                    <td>
                        {{ strtoupper($paymentOrder->payment_provider) }}
                    </td>

                    <td>
                        @switch($paymentOrder->status)

                            @case('pending')
                                <span style="color: orange;">
                                    Chờ thanh toán
                                </span>
                                @break

                            @case('paid')
                                <span style="color: green;">
                                    Đã thanh toán
                                </span>
                                @break

                            @case('failed')
                                <span style="color: red;">
                                    Thất bại
                                </span>
                                @break

                            @case('cancelled')
                                <span style="color: gray;">
                                    Đã hủy
                                </span>
                                @break

                            @case('expired')
                                <span style="color: gray;">
                                    Hết hạn
                                </span>
                                @break

                            @default
                                Không xác định

                        @endswitch
                    </td>

                    <td>
                        {{ $paymentOrder->created_at
                            ->timezone('Asia/Ho_Chi_Minh')
                            ->format('d/m/Y H:i:s') }}
                    </td>

                    <td>
                        <a href="{{ route('admin.payment-orders.show', [
                            'paymentOrder' => $paymentOrder,
                            ...request()->only(['keyword', 'status', 'page'])
                            ]) }}">
                            Chi tiết
                        </a>

                        |_|

                        <a href="{{ route('admin.coin-transactions.index') }}">
                            Lịch sử giao dịch xu
                        </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="10">
                        Không tìm thấy đơn nạp nào.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- Phân trang --}}
    @if ($paymentOrders->hasPages())

        <br>

        @if (!$paymentOrders->onFirstPage())
            <a href="{{ $paymentOrders->previousPageUrl() }}">
                ← Trang trước
            </a>
        @endif

        <span>
            Trang {{ $paymentOrders->currentPage() }}
            / {{ $paymentOrders->lastPage() }}
        </span>

        @if ($paymentOrders->hasMorePages())
            <a href="{{ $paymentOrders->nextPageUrl() }}">
                Trang sau →
            </a>
        @endif

    @endif

</body>
</html>
