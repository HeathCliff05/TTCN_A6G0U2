<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mở khóa chương VIP - AoiBara</title>
</head>
<body>

    <h1>Mở khóa chương VIP</h1>

    <a href="{{ route('stories.show', $story) }}">
        ← Quay lại chi tiết truyện
    </a>

    <hr>

    {{-- Thông báo lỗi --}}
    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    {{-- Thông tin truyện --}}
    <h2>Thông tin chương truyện</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>Tên truyện</th>
            <td>{{ $story->title }}</td>
        </tr>

        <tr>
            <th>Tác giả</th>
            <td>{{ $story->author_name ?? 'Đang cập nhật' }}</td>
        </tr>

        <tr>
            <th>Số chương</th>
            <td>Chương {{ $chapter->chapter_number }}</td>
        </tr>

        <tr>
            <th>Tên chương</th>
            <td>{{ $chapter->title }}</td>
        </tr>

        <tr>
            <th>Loại chương</th>
            <td>
                <strong style="color: orange;">
                    VIP
                </strong>
            </td>
        </tr>

    </table>

    {{-- Thông tin thanh toán --}}
    <h2>Thông tin mở khóa</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>Tài khoản</th>
            <td>{{ $user->name }}</td>
        </tr>

        <tr>
            <th>Số dư hiện tại</th>
            <td>
                {{ number_format($balance, 0, ',', '.') }} xu
            </td>
        </tr>

        <tr>
            <th>Giá mở khóa</th>
            <td>
                <strong style="color: orange;">
                    {{ number_format($price, 0, ',', '.') }} xu
                </strong>
            </td>
        </tr>

        @if ($hasEnoughCoins)

            <tr>
                <th>Số dư dự kiến sau khi mở khóa</th>
                <td>
                    <strong style="color: green;">
                        {{ number_format($balance - $price, 0, ',', '.') }}
                        xu
                    </strong>
                </td>
            </tr>

        @else

            <tr>
                <th>Số xu còn thiếu</th>
                <td>
                    <strong style="color: red;">
                        {{ number_format($missingCoins, 0, ',', '.') }}
                        xu
                    </strong>
                </td>
            </tr>

        @endif

    </table>

    <br>

    <p>
        Sau khi mở khóa thành công, bạn có thể đọc lại
        chương này mà không cần thanh toán thêm.
    </p>

    {{-- Xử lý khi đủ xu --}}
    @if ($hasEnoughCoins)

        {{-- Xác nhận mở khóa chương VIP --}}
        <form
            action="{{ $unlockUrl }}"
            method="POST"
            id="unlockForm"
        >

            @csrf

            <button type="submit" id="unlockButton">
                Xác nhận mở khóa
                ({{ number_format($price, 0, ',', '.') }} xu)
            </button>

        </form>

        <script>
            const unlockForm = document.getElementById('unlockForm');
            const unlockButton = document.getElementById('unlockButton');

            unlockForm.addEventListener('submit', function () {

                unlockButton.disabled = true;

                unlockButton.textContent = 'Đang mở khóa...';

            });

            window.addEventListener('pageshow', function () {

                unlockButton.disabled = false;

                unlockButton.textContent =
                    'Xác nhận mở khóa ({{ number_format($price, 0, ',', '.') }} xu)';

            });
        </script>

    {{-- Xử lý khi không đủ xu --}}
    @else

        <p style="color: red;">
            Bạn không đủ xu để mở khóa chương này.
        </p>

        <a href="{{ route('wallet.index') }}">
            Nạp xu ngay
        </a>

    @endif

    <br>

    <a href="{{ route('stories.show', $story) }}">
        Hủy và quay lại truyện
    </a>

</body>
</html>
