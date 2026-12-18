<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cộng xu thủ công - AoiBara</title>
</head>
<body>

    <h1>Cộng xu thủ công</h1>

    <a href="{{ route('admin.coin-transactions.index') }}">
        ← Quay lại lịch sử giao dịch
    </a>

    <hr>

    {{-- Thông báo lỗi --}}
    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    @error('credit_token')
        <p style="color: red;">{{ $message }}</p>
    @enderror

    {{-- Thông tin Admin thực hiện --}}
    <p>
        Quản trị viên thực hiện:
        <strong>{{ auth()->user()->name }}</strong>
    </p>

    <form
        action="{{ route('admin.coin-transactions.store') }}"
        method="POST"
        id="creditForm"
    >

        @csrf

        {{-- Mã xác nhận --}}
        <input
            type="hidden"
            name="credit_token"
            value="{{ $creditToken }}"
        >

        {{-- Chọn người đọc --}}
        <div>
            <label for="user_id">Tài khoản nhận xu</label>
            <br>

            <select name="user_id" id="user_id" required>

                <option value="">
                    -- Chọn người đọc --
                </option>

                @foreach ($users as $user)

                    <option
                        value="{{ $user->id }}"
                        data-balance="{{ $user->coin_balance }}"
                        @selected(old('user_id') == $user->id)
                    >
                        #{{ $user->id }}
                        - {{ $user->name }}
                        - {{ $user->email }}
                    </option>

                @endforeach

            </select>

            @error('user_id')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Số dư hiện tại --}}
        <div>
            Số dư hiện tại:

            <strong id="currentBalance">
                Chưa chọn tài khoản
            </strong>
        </div>

        <br>

        {{-- Số xu cần cộng --}}
        <div>
            <label for="amount">Số xu cần cộng</label>
            <br>

            <input
                type="number"
                name="amount"
                id="amount"
                min="1"
                max="1000000"
                step="1"
                value="{{ old('amount') }}"
                placeholder="Nhập số xu"
                required
            >

            <span>Xu</span>

            @error('amount')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Số dư dự kiến --}}
        <div>
            Số dư dự kiến sau khi cộng:

            <strong id="balanceAfter" style="color: green;">
                ---
            </strong>
        </div>

        <br>

        {{-- Lý do cộng xu --}}
        <div>
            <label for="description">Lý do cộng xu</label>
            <br>

            <textarea
                name="description"
                id="description"
                rows="5"
                cols="60"
                minlength="5"
                maxlength="1000"
                placeholder="Nhập lý do thực hiện cộng xu..."
                required
            >{{ old('description') }}</textarea>

            @error('description')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <p style="color: red;">
            Lưu ý: Thao tác cộng xu sẽ được ghi nhận
            vào lịch sử giao dịch của hệ thống.
        </p>

        <button type="submit" id="submitButton">
            Xác nhận cộng xu
        </button>

        <a href="{{ route('admin.coin-transactions.index') }}">
            Hủy
        </a>

    </form>

    <script>
        const userSelect = document.getElementById('user_id');
        const amountInput = document.getElementById('amount');

        const currentBalance = document.getElementById('currentBalance');
        const balanceAfter = document.getElementById('balanceAfter');

        const creditForm = document.getElementById('creditForm');
        const submitButton = document.getElementById('submitButton');

        // Định dạng số xu
        function formatCoins(value) {
            return value.toLocaleString('vi-VN') + ' xu';
        }

        // Hiển thị số dư dự kiến
        function updateBalancePreview() {

            const selectedOption =
                userSelect.options[userSelect.selectedIndex];

            if (!userSelect.value) {
                currentBalance.textContent = 'Chưa chọn tài khoản';
                balanceAfter.textContent = '---';
                return;
            }

            const balance = Number(selectedOption.dataset.balance);
            const amount = Number(amountInput.value);

            currentBalance.textContent = formatCoins(balance);

            if (Number.isSafeInteger(amount) && amount > 0) {
                balanceAfter.textContent = formatCoins(balance + amount);
            } else {
                balanceAfter.textContent = '---';
            }
        }

        // Cập nhật khi chọn tài khoản hoặc thay đổi số xu
        userSelect.addEventListener('change', updateBalancePreview);
        amountInput.addEventListener('input', updateBalancePreview);

        updateBalancePreview();

        // Xác nhận trước khi gửi yêu cầu
        creditForm.addEventListener('submit', function (event) {

            const selectedOption =
                userSelect.options[userSelect.selectedIndex];

            const amount = Number(amountInput.value);

            const confirmed = confirm(
                'Bạn có chắc chắn muốn cộng '
                + formatCoins(amount)
                + ' cho tài khoản '
                + selectedOption.textContent.trim()
                + '?'
            );

            if (!confirmed) {
                event.preventDefault();
                return;
            }

            // Hạn chế nhấn nút nhiều lần
            submitButton.disabled = true;
            submitButton.textContent = 'Đang xử lý...';
        });
    </script>

</body>
</html>
