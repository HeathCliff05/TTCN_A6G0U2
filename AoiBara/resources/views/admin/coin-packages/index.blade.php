<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý gói xu - AoiBara</title>
</head>
<body>

    <h1>Quản lý gói xu</h1>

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

    {{-- Thêm gói xu --}}
    <a href="{{ route('admin.coin-packages.create') }}">
        + Thêm gói xu
    </a>

    <p>Tổng số gói xu: {{ $coinPackages->count() }}</p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>STT</th>
                <th>ID</th>
                <th>Tên gói xu</th>
                <th>Số xu</th>
                <th>Giá tiền</th>
                <th>Số đơn nạp</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($coinPackages as $coinPackage)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $coinPackage->id }}</td>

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
                        {{ $coinPackage->payment_orders_count }}
                    </td>

                    <td>
                        @if ($coinPackage->status === 'active')
                            <span style="color: green;">
                                Đang cung cấp
                            </span>
                        @elseif ($coinPackage->status === 'inactive')
                            <span style="color: red;">
                                Ngừng cung cấp
                            </span>
                        @else
                            Không xác định
                        @endif
                    </td>

                    <td>
                        {{-- Chỉnh sửa gói xu --}}
                        <a href="{{ route('admin.coin-packages.edit', $coinPackage) }}">
                            Chỉnh sửa
                        </a>

                        {{-- Chỉ cho phép xóa gói chưa có đơn nạp --}}
                        @if ($coinPackage->payment_orders_count === 0)

                            <form
                                action="{{ route('admin.coin-packages.destroy', $coinPackage) }}"
                                method="POST"
                                style="display: inline;"
                                data-package-name="{{ $coinPackage->name }}"
                                onsubmit="return confirm(
                                    'Bạn có chắc chắn muốn xóa gói xu ' +
                                    this.dataset.packageName + '?'
                                )"
                            >

                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Xóa
                                </button>

                            </form>

                        @else

                            <span style="color: gray;">
                                Đã có đơn nạp
                            </span>

                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="8">
                        Chưa có gói xu nào.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
