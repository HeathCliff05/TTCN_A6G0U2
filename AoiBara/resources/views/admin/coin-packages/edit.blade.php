<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa gói xu - AoiBara</title>
</head>
<body>

    <h1>Chỉnh sửa gói xu</h1>

    <a href="{{ route('admin.coin-packages.index') }}">
        ← Quay lại danh sách gói xu
    </a>

    <br><br>

    {{-- Thông tin gói xu --}}
    <p>Mã gói xu: {{ $coinPackage->id }}</p>

    <form action="{{ route('admin.coin-packages.update', $coinPackage) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Tên gói xu --}}
        <div>
            <label for="name">Tên gói xu</label>
            <br>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $coinPackage->name) }}"
                maxlength="100"
                required
            >

            @error('name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Số xu --}}
        <div>
            <label for="coin_amount">Số xu nhận được</label>
            <br>

            <input
                type="number"
                id="coin_amount"
                name="coin_amount"
                value="{{ old('coin_amount', $coinPackage->coin_amount) }}"
                min="1"
                step="1"
                required
            >

            <span>Xu</span>

            @error('coin_amount')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Giá tiền --}}
        <div>
            <label for="price_amount">Giá tiền</label>
            <br>

            <input
                type="number"
                id="price_amount"
                name="price_amount"
                value="{{ old('price_amount', $coinPackage->price_amount) }}"
                min="1"
                step="1"
                required
            >

            <span>VND</span>

            @error('price_amount')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Trạng thái --}}
        <div>
            <label for="status">Trạng thái</label>
            <br>

            <select id="status" name="status" required>

                <option value="active"
                    @selected(old('status', $coinPackage->status) === 'active')>
                    Đang cung cấp
                </option>

                <option value="inactive"
                    @selected(old('status', $coinPackage->status) === 'inactive')>
                    Ngừng cung cấp
                </option>

            </select>

            @error('status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Thông tin thời gian --}}
        <div>
            <p>
                Ngày tạo:
                {{ $coinPackage->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') }}
            </p>

            <p>
                Cập nhật lần cuối:
                {{ $coinPackage->updated_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') }}
            </p>
        </div>

        {{-- Thao tác --}}
        <button type="submit">
            Lưu thay đổi
        </button>

        <a href="{{ route('admin.coin-packages.index') }}">
            Hủy
        </a>

    </form>

</body>
</html>
