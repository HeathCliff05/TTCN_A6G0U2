<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn nạp - AoiBara</title>
</head>
<body>

    <h1>Chi tiết đơn nạp</h1>

    <a href="{{ route('admin.payment-orders.index',
        request()->only(['keyword', 'status', 'page'])) }}">
        ← Quay lại danh sách đơn nạp
    </a>

    <hr>

    {{-- Thông tin đơn nạp --}}
    <h2>1. Thông tin đơn nạp</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID đơn nạp</th>
            <td>{{ $paymentOrder->id }}</td>
        </tr>

        <tr>
            <th>Mã đơn nạp</th>
            <td>{{ $paymentOrder->order_code }}</td>
        </tr>

        <tr>
            <th>Trạng thái</th>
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
        </tr>

        <tr>
            <th>Thời gian tạo đơn</th>
            <td>
                {{ $paymentOrder->created_at
                    ->timezone('Asia/Ho_Chi_Minh')
                    ->format('d/m/Y H:i:s') }}
            </td>
        </tr>

        <tr>
            <th>Thời gian hết hạn</th>
            <td>
                {{ $paymentOrder->expires_at
                    ?->timezone('Asia/Ho_Chi_Minh')
                    ?->format('d/m/Y H:i:s') ?? 'Không có' }}
            </td>
        </tr>

    </table>

    {{-- Thông tin người đọc --}}
    <h2>2. Thông tin người đọc</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID tài khoản</th>
            <td>{{ $paymentOrder->user->id }}</td>
        </tr>

        <tr>
            <th>Tên người đọc</th>
            <td>{{ $paymentOrder->user->name }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $paymentOrder->user->email }}</td>
        </tr>

        <tr>
            <th>Trạng thái tài khoản hiện tại</th>
            <td>
                {{ $paymentOrder->user->status === 'active'
                    ? 'Hoạt động'
                    : 'Đã khóa' }}
            </td>
        </tr>

    </table>

    {{-- Snapshot thông tin gói xu --}}
    <h2>3. Thông tin gói xu tại thời điểm tạo đơn</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID gói xu</th>
            <td>{{ $paymentOrder->coin_package_id }}</td>
        </tr>

        <tr>
            <th>Tên gói xu</th>
            <td>{{ $paymentOrder->package_name_snapshot }}</td>
        </tr>

        <tr>
            <th>Số xu</th>
            <td>
                {{ number_format($paymentOrder->coin_amount, 0, ',', '.') }}
                xu
            </td>
        </tr>

        <tr>
            <th>Số tiền thanh toán</th>
            <td>
                {{ number_format($paymentOrder->amount, 0, ',', '.') }}
                {{ $paymentOrder->currency }}
            </td>
        </tr>

    </table>

    {{-- Thông tin thanh toán --}}
    <h2>4. Thông tin thanh toán</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>Cổng thanh toán</th>
            <td>
                {{ strtoupper($paymentOrder->payment_provider) }}
            </td>
        </tr>

        <tr>
            <th>Mã giao dịch cổng thanh toán</th>
            <td>
                {{ $paymentOrder->provider_transaction_id ?? 'Chưa có' }}
            </td>
        </tr>

        <tr>
            <th>Thời gian thanh toán</th>
            <td>
                {{ $paymentOrder->paid_at
                    ?->timezone('Asia/Ho_Chi_Minh')
                    ?->format('d/m/Y H:i:s') ?? 'Chưa thanh toán' }}
            </td>
        </tr>

        <tr>
            <th>Thời gian xác minh</th>
            <td>
                {{ $paymentOrder->verified_at
                    ?->timezone('Asia/Ho_Chi_Minh')
                    ?->format('d/m/Y H:i:s') ?? 'Chưa xác minh' }}
            </td>
        </tr>

        <tr>
            <th>Lý do thất bại</th>
            <td>
                {{ $paymentOrder->failure_reason ?? 'Không có' }}
            </td>
        </tr>

    </table>

    {{-- Thông tin giao dịch xu --}}
    <h2>5. Biến động số dư xu</h2>

    @if ($paymentOrder->coinTransaction)

        @php
            $transaction = $paymentOrder->coinTransaction;
        @endphp

        <table border="1" cellpadding="10">

            <tr>
                <th>ID giao dịch xu</th>
                <td>{{ $transaction->id }}</td>
            </tr>

            <tr>
                <th>Loại giao dịch</th>
                <td>
                    {{ $transaction->type === 'topup'
                        ? 'Nạp xu'
                        : $transaction->type }}
                </td>
            </tr>

            <tr>
                <th>Số dư trước giao dịch</th>
                <td>
                    {{ number_format($transaction->balance_before, 0, ',', '.') }}
                    xu
                </td>
            </tr>

            <tr>
                <th>Số xu được cộng</th>
                <td>
                    <strong style="color: green;">
                        +{{ number_format($transaction->amount, 0, ',', '.') }}
                        xu
                    </strong>
                </td>
            </tr>

            <tr>
                <th>Số dư sau giao dịch</th>
                <td>
                    {{ number_format($transaction->balance_after, 0, ',', '.') }}
                    xu
                </td>
            </tr>

            <tr>
                <th>Nội dung giao dịch</th>
                <td>{{ $transaction->description }}</td>
            </tr>

            <tr>
                <th>Thời gian ghi nhận</th>
                <td>
                    {{ $transaction->created_at
                        ->timezone('Asia/Ho_Chi_Minh')
                        ->format('d/m/Y H:i:s') }}
                </td>
            </tr>

        </table>

    @elseif ($paymentOrder->status === 'paid')

        <p style="color: red;">
            Cảnh báo: Đơn đã thanh toán nhưng chưa có giao dịch xu.
            Cần kiểm tra và đối soát.
        </p>

    @else

        <p>Đơn nạp này chưa phát sinh giao dịch xu.</p>

    @endif

    <br>

    <a href="{{ route('admin.payment-orders.index',
        request()->only(['keyword', 'status', 'page'])) }}">
        ← Quay lại danh sách đơn nạp
    </a>

</body>
</html>
