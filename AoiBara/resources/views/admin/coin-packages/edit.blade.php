@extends('layouts.admin', ['title' => 'Gói xu — AoiBara'])
@section('content')
<div class="page-wrap admin-form-page">
    <h1>Chỉnh sửa gói xu</h1>
    <div class="ui-form"><form method="POST" action="{{ route('admin.coin-packages.update', $coinPackage) }}">
        @csrf
        @method('PUT')
        <div><label for="name">Tên gói xu</label><input id="name" name="name" type="text" value="{{ old('name', $coinPackage->name) }}" maxlength="100" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="coin_amount">Số xu</label><input id="coin_amount" name="coin_amount" type="number" value="{{ old('coin_amount', $coinPackage->coin_amount) }}" min="1" step="1" required>
            @error('coin_amount')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="price_amount">Giá tiền (VND)</label><input id="price_amount" name="price_amount" type="number" value="{{ old('price_amount', $coinPackage->price_amount) }}" min="1" step="1" required>
            @error('price_amount')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="status">Trạng thái</label><select id="status" name="status" required>
            <option value="active" @selected(old('status', $coinPackage->status) === 'active')>Đang cung cấp</option>
            <option value="inactive" @selected(old('status', $coinPackage->status) === 'inactive')>Ngừng cung cấp</option>
        </select>@error('status')<p class="field-error">{{ $message }}</p>@enderror</div>
        <button type="submit">Lưu gói xu</button> <a href="{{ route('admin.coin-packages.index') }}">Hủy</a>
    </form></div>
</div>
@endsection
