<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận nạp xu - AoiBara</title>
</head>
<body>

    <h1>Xác nhận nạp xu</h1>

    <a href="{{ route('wallet.index') }}">
        ← Quay lại ví xu
    </a>

    <hr>

    {{-- Thông tin tài khoản --}}
    <h2>Thông tin người đọc</h2>

    <p>
        Tài khoản:
        <strong>{{ auth()->user()->name }}</strong>
    </p>

    <p>
        Số dư hiện tại:
        {{ number_format(auth()->user()->coin_balance, 0, ',', '.') }}
        xu
    </p>

    <hr>

    {{-- Thông tin gói xu --}}
    <h2>Thông tin gói xu</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Tên gói</th>
            <td>{{ $coinPackage->name }}</td>
        </tr>

        <tr>
            <th>Số xu nhận được</th>
            <td>
                {{ number_format($coinPackage->coin_amount, 0, ',', '.') }}
                xu
            </td>
        </tr>

        <tr>
            <th>Số tiền thanh toán</th>
            <td>
                <strong>
                    {{ number_format($coinPackage->price_amount, 0, ',', '.') }}
                    {{ $coinPackage->currency }}
                </strong>
            </td>
        </tr>

        <tr>
            <th>Số dư dự kiến sau khi thanh toán</th>
            <td>
                {{ number_format(
                    auth()->user()->coin_balance + $coinPackage->coin_amount,
                    0,
                    ',',
                    '.'
                ) }}
                xu
            </td>
        </tr>
    </table>

    <br>

    <p>
        Xu chỉ được cộng vào tài khoản sau khi
        hệ thống xác minh thanh toán thành công.
    </p>

    {{-- Thông báo lỗi --}}
    @error('confirmation_token')
        <p style="color: red;">{{ $message }}</p>
    @enderror

    {{-- Form xác nhận tạo đơn --}}
    <form action="{{ route('payment-orders.store', $coinPackage) }}"
          method="POST">

        @csrf

        <input
            type="hidden"
            name="confirmation_token"
            value="{{ $confirmationToken }}"
        >

        <button type="submit">
            Xác nhận tạo đơn nạp
        </button>

        <a href="{{ route('wallet.index') }}">
            Hủy
        </a>

    </form>

</body>
</html>
