<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ví xu - AoiBara</title>
</head>
<body>

    <h1>Ví xu của tôi</h1>

    <a href="{{ route('stories.index') }}">
        ← Quay lại danh sách truyện
    </a>

    {{-- Thông báo thành công --}}
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Thông báo lỗi --}}
    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    <hr>

    {{-- Thông tin ví xu --}}
    <h2>Thông tin tài khoản</h2>

    <p>
        Người đọc:
        <strong>{{ $user->name }}</strong>
    </p>

    <p>
        Số dư hiện tại:
        <strong style="color: green;">
            {{ number_format($user->coin_balance, 0, ',', '.') }} xu
        </strong>
    </p>

    <hr>

    {{-- Danh sách gói xu --}}
    <h2>Nạp xu</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>STT</th>
                <th>Tên gói</th>
                <th>Số xu</th>
                <th>Giá tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($coinPackages as $coinPackage)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $coinPackage->name }}</td>

                    <td>
                        {{ number_format($coinPackage->coin_amount, 0, ',', '.') }}
                        xu
                    </td>

                    <td>
                        {{ number_format($coinPackage->price_amount, 0, ',', '.') }}
                        {{ $coinPackage->currency }}
                    </td>

                    <td>
                        {{-- Chuyển đến trang xác nhận nạp xu --}}
                        <a href="{{ route('payment-orders.create', $coinPackage) }}">
                            Nạp xu
                        </a>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5">
                        Hiện chưa có gói xu nào được cung cấp.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <hr>

    {{-- Lịch sử giao dịch --}}
    <h2>Lịch sử giao dịch</h2>

    <p>
        Tổng số giao dịch:
        <strong>{{ $transactions->total() }}</strong>
    </p>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>STT</th>
                <th>Mã giao dịch</th>
                <th>Loại giao dịch</th>
                <th>Số dư trước</th>
                <th>Biến động</th>
                <th>Số dư sau</th>
                <th>Nội dung</th>
                <th>Thời gian</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($transactions as $transaction)

                <tr>

                    {{-- Số thứ tự --}}
                    <td>
                        {{ $transactions->firstItem() + $loop->index }}
                    </td>

                    {{-- Mã giao dịch --}}
                    <td>
                        #{{ $transaction->id }}
                    </td>

                    {{-- Loại giao dịch --}}
                    <td>

                        @switch($transaction->type)

                            @case('topup')
                                <span style="color: green;">
                                    Nạp xu
                                </span>
                                @break

                            @case('admin_credit')
                                <span style="color: blue;">
                                    Xu được cấp
                                </span>
                                @break

                            @case('chapter_unlock')
                                <span style="color: red;">
                                    Mở khóa chương VIP
                                </span>
                                @break

                            @default
                                Giao dịch khác

                        @endswitch

                    </td>

                    {{-- Số dư trước giao dịch --}}
                    <td>
                        {{ number_format(
                            $transaction->balance_before,
                            0,
                            ',',
                            '.'
                        ) }}
                        xu
                    </td>

                    {{-- Biến động số dư --}}
                    <td>

                        @if ($transaction->balance_after
                            > $transaction->balance_before)

                            <strong style="color: green;">
                                +{{ number_format(
                                    $transaction->amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                                xu
                            </strong>

                        @elseif ($transaction->balance_after
                            < $transaction->balance_before)

                            <strong style="color: red;">
                                -{{ number_format(
                                    $transaction->amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                                xu
                            </strong>

                        @else

                            0 xu

                        @endif

                    </td>

                    {{-- Số dư sau giao dịch --}}
                    <td>
                        {{ number_format(
                            $transaction->balance_after,
                            0,
                            ',',
                            '.'
                        ) }}
                        xu
                    </td>

                    {{-- Nội dung giao dịch --}}
                    <td>
                        {{ $transaction->description }}
                    </td>

                    {{-- Thời gian giao dịch --}}
                    <td>
                        {{ $transaction->created_at
                            ->timezone('Asia/Ho_Chi_Minh')
                            ->format('d/m/Y H:i:s') }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8">
                        Bạn chưa có giao dịch nào.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- Phân trang lịch sử giao dịch --}}
    @if ($transactions->hasPages())

        <br>

        @if (!$transactions->onFirstPage())

            <a href="{{ $transactions->previousPageUrl() }}">
                ← Trang trước
            </a>

        @endif

        <span>
            Trang {{ $transactions->currentPage() }}
            / {{ $transactions->lastPage() }}
        </span>

        @if ($transactions->hasMorePages())

            <a href="{{ $transactions->nextPageUrl() }}">
                Trang sau →
            </a>

        @endif

    @endif

</body>
</html>
