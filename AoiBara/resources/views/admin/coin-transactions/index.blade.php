@extends('layouts.admin', ['title' => 'Lịch sử giao dịch xu — AoiBara'])
@section('content')
<div class="coin-log legacy-view">


    <h1>Quản lý lịch sử giao dịch xu</h1>

    <nav class="coin-tools">    <a class="admin-action" href="{{ route('admin.payment-orders.index') }}">
        Quản lý đơn nạp
    </a>



    <a class="admin-action" href="{{ route('admin.coin-packages.index') }}">
        Quản lý gói xu
    </a>



    {{-- Cộng xu thủ công --}}
    <a class="admin-action primary" href="{{ route('admin.coin-transactions.create') }}">
        + Cộng xu thủ công
    </a>



</nav>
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

    {{-- Tìm kiếm và lọc giao dịch --}}
    <form class="coin-filter" method="GET"
          action="{{ route('admin.coin-transactions.index') }}">

        <div>
            <label for="keyword">Tìm kiếm</label>

            <input
                type="text"
                id="keyword"
                name="keyword"
                value="{{ request('keyword') }}"
                placeholder="ID, tên, email, mã đơn, nội dung..."
                maxlength="255"
                size="40"
            >
        </div>



        <div>
            <label for="type">Loại giao dịch</label>

            <select id="type" name="type">

                <option value="">
                    Tất cả giao dịch
                </option>

                <option value="topup"
                    @selected(request('type') === 'topup')>
                    Nạp xu
                </option>

                <option value="admin_credit"
                    @selected(request('type') === 'admin_credit')>
                    Admin cộng xu
                </option>

                <option value="chapter_unlock"
                    @selected(request('type') === 'chapter_unlock')>
                    Mở khóa chương VIP
                </option>

            </select>
        </div>



        <div>
            <label for="from_date">Từ ngày</label>

            <input
                type="date"
                id="from_date"
                name="from_date"
                value="{{ request('from_date') }}"
            >

        </div><div>
            <label for="to_date">Đến ngày</label>

            <input
                type="date"
                id="to_date"
                name="to_date"
                value="{{ request('to_date') }}"
            >
        </div>



        <div class="coin-tools"><button type="submit">
            Tìm kiếm
        </button>

        <a href="{{ route('admin.coin-transactions.index') }}">
            Xóa bộ lọc
        </a>

    </div></form>

    {{-- Hiển thị lỗi validation --}}
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <p>
        Tổng số giao dịch:
        <strong>{{ $transactions->total() }}</strong>
    </p>

    {{-- Danh sách giao dịch --}}
    <div class="ui-table-wrap"><table class="ui-table">

        <thead>
            <tr>
                <th>STT</th>
                <th>ID</th>
                <th>Người đọc</th>
                <th>Loại giao dịch</th>
                <th>Số dư trước</th>
                <th>Biến động</th>
                <th>Số dư sau</th>
                <th>Thông tin liên quan</th>
                <th>Nội dung</th>
                <th>Thời gian</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($transactions as $transaction)

                <tr>

                    <td>
                        {{ $transactions->firstItem() + $loop->index }}
                    </td>

                    <td>{{ $transaction->id }}</td>

                    {{-- Người đọc --}}
                    <td>
                        {{ $transaction->user->name }}
                
                        {{ $transaction->user->email }}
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
                                    Admin cộng xu
                                </span>
                                @break

                            @case('chapter_unlock')
                                <span style="color: red;">
                                    Mở khóa chương VIP
                                </span>
                                @break

                            @default
                                Không xác định

                        @endswitch
                    </td>

                    {{-- Số dư trước --}}
                    <td>
                        {{ number_format($transaction->balance_before, 0, ',', '.') }}
                        xu
                    </td>

                    {{-- Biến động số dư --}}
                    <td>

                        @if ($transaction->balance_after > $transaction->balance_before)

                            <strong style="color: green;">
                                +{{ number_format($transaction->amount, 0, ',', '.') }}
                                xu
                            </strong>

                        @elseif ($transaction->balance_after < $transaction->balance_before)

                            <strong style="color: red;">
                                -{{ number_format($transaction->amount, 0, ',', '.') }}
                                xu
                            </strong>

                        @else

                            0 xu

                        @endif

                    </td>

                    {{-- Số dư sau --}}
                    <td>
                        {{ number_format($transaction->balance_after, 0, ',', '.') }}
                        xu
                    </td>

                    {{-- Thông tin liên quan đến giao dịch --}}
                    <td>

                        @if ($transaction->paymentOrder)

                            <a href="{{ route(
                                'admin.payment-orders.show',
                                $transaction->paymentOrder
                            ) }}">
                                {{ $transaction->paymentOrder->order_code }}
                            </a>

                        @elseif ($transaction->admin)

                            Admin:
                            {{ $transaction->admin->name }}

                        @elseif ($transaction->chapter)

                            {{ $transaction->chapter->story->title }}

                    

                            Chương
                            {{ $transaction->chapter->chapter_number }}

                        @else

                            Không có

                        @endif

                    </td>

                    {{-- Nội dung --}}
                    <td>
                        {{ $transaction->description }}
                    </td>

                    {{-- Thời gian --}}
                    <td>
                        {{ $transaction->created_at
                            ->timezone('Asia/Ho_Chi_Minh')
                            ->format('d/m/Y H:i:s') }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="10">
                        Không tìm thấy giao dịch nào.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table></div>

    {{-- Phân trang --}}
    @if ($transactions->hasPages())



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

    {{-- Ràng buộc khoảng ngày trên giao diện --}}
    <script>
        const fromDate = document.getElementById('from_date');
        const toDate = document.getElementById('to_date');

        function updateDateLimits() {
            toDate.min = fromDate.value;
            fromDate.max = toDate.value;
        }

        fromDate.addEventListener('change', updateDateLimits);
        toDate.addEventListener('change', updateDateLimits);

        updateDateLimits();
    </script>


</div>
@endsection
