@extends('layouts.admin', ['title' => 'Gói xu — AoiBara'])
@section('content')
<div class="page-wrap">
    <div class="section-heading"><h1>Quản lý gói xu</h1><a class="ab-button" href="{{ route('admin.coin-packages.create') }}">Thêm gói xu</a></div>
    @include('components.site.messages')
    <div class="ui-table-wrap"><table class="ui-table"><thead><tr><th>Gói</th><th>Số xu</th><th>Giá</th><th>Đơn nạp</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
    @forelse($coinPackages as $coinPackage)
        <tr><td>{{ $coinPackage->name }}</td><td>{{ number_format($coinPackage->coin_amount, 0, ',', '.') }}</td><td>{{ number_format($coinPackage->price_amount, 0, ',', '.') }} {{ $coinPackage->currency }}</td><td>{{ $coinPackage->payment_orders_count }}</td>
        <td>{{ $coinPackage->status === 'active' ? 'Đang cung cấp' : 'Ngừng cung cấp' }}</td>
        <td><div class="table-actions"><a href="{{ route('admin.coin-packages.edit', $coinPackage) }}">Sửa</a>
        @if($coinPackage->payment_orders_count === 0)
        <form method="POST" action="{{ route('admin.coin-packages.destroy', $coinPackage) }}" onsubmit="return confirm('Xóa gói xu này?')">@csrf @method('DELETE')<button type="submit">Xóa</button></form>
        @else <small>Đã có đơn nạp</small> @endif</div></td></tr>
    @empty <tr><td colspan="6">Chưa có gói xu.</td></tr> @endforelse
    </tbody></table></div>
</div>
@endsection
