<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoinPackage;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class CoinPackageController extends Controller
{

    // Hiển thị danh sách gói xu
    public function index(): View
    {
        $coinPackages = CoinPackage::withCount('paymentOrders')
            ->orderBy('price_amount', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.coin-packages.index', compact('coinPackages'));
    }

    // Hiển thị form thêm gói xu
    public function create(): View
    {
        return view('admin.coin-packages.create');
    }

    // Lưu gói xu mới
    public function store(Request $request): RedirectResponse
    {
        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'coin_amount' => ['required', 'integer', 'min:1'],

            'price_amount' => ['required', 'integer', 'min:1'],

            'status' => ['required', 'string', 'in:active,inactive'],
        ], [
            'name.required' => 'Vui lòng nhập tên gói xu.',
            'name.string' => 'Tên gói xu không hợp lệ.',
            'name.max' => 'Tên gói xu không được vượt quá 100 ký tự.',

            'coin_amount.required' => 'Vui lòng nhập số xu.',
            'coin_amount.integer' => 'Số xu phải là số nguyên.',
            'coin_amount.min' => 'Số xu phải lớn hơn 0.',

            'price_amount.required' => 'Vui lòng nhập giá tiền.',
            'price_amount.integer' => 'Giá tiền phải là số nguyên.',
            'price_amount.min' => 'Giá tiền phải lớn hơn 0.',

            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.string' => 'Trạng thái không hợp lệ.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);

        // Đơn vị tiền tệ cố định của hệ thống
        $validated['currency'] = 'VND';

        // Lưu gói xu vào cơ sở dữ liệu
        CoinPackage::create($validated);

        // Quay lại danh sách
        return redirect()
            ->route('admin.coin-packages.index')
            ->with('success', 'Thêm gói xu thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CoinPackage $coinPackage)
    {
        //
    }

    // Hiển thị form chỉnh sửa gói xu
    public function edit(CoinPackage $coinPackage): View
    {
        return view('admin.coin-packages.edit', compact('coinPackage'));
    }

    // Cập nhật thông tin gói xu
    public function update(
        Request $request,
        CoinPackage $coinPackage
    ): RedirectResponse
    {
        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'coin_amount' => ['required', 'integer', 'min:1'],

            'price_amount' => ['required', 'integer', 'min:1'],

            'status' => ['required', 'string', 'in:active,inactive'],
        ], [
            'name.required' => 'Vui lòng nhập tên gói xu.',
            'name.string' => 'Tên gói xu không hợp lệ.',
            'name.max' => 'Tên gói xu không được vượt quá 100 ký tự.',

            'coin_amount.required' => 'Vui lòng nhập số xu.',
            'coin_amount.integer' => 'Số xu phải là số nguyên.',
            'coin_amount.min' => 'Số xu phải lớn hơn 0.',

            'price_amount.required' => 'Vui lòng nhập giá tiền.',
            'price_amount.integer' => 'Giá tiền phải là số nguyên.',
            'price_amount.min' => 'Giá tiền phải lớn hơn 0.',

            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.string' => 'Trạng thái không hợp lệ.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);

        // Đơn vị tiền tệ cố định
        $validated['currency'] = 'VND';

        // Cập nhật thông tin gói xu
        $coinPackage->update($validated);

        // Quay lại danh sách
        return redirect()
            ->route('admin.coin-packages.index')
            ->with('success', 'Cập nhật gói xu thành công!');
    }



    // Xóa gói xu chưa phát sinh đơn nạp
    public function destroy(CoinPackage $coinPackage): RedirectResponse
    {
        return DB::transaction(function () use ($coinPackage) {

            // Khóa bản ghi trong quá trình kiểm tra và xóa
            $coinPackage = CoinPackage::query()
                ->lockForUpdate()
                ->findOrFail($coinPackage->id);

            // Kiểm tra gói xu đã có đơn nạp hay chưa
            if ($coinPackage->paymentOrders()->exists()) {
                return redirect()
                    ->route('admin.coin-packages.index')
                    ->with(
                        'error',
                        'Không thể xóa gói xu đã phát sinh đơn nạp. '
                        . 'Vui lòng chuyển sang trạng thái ngừng cung cấp.'
                    );
            }

            // Xóa gói xu chưa được sử dụng
            $coinPackage->delete();

            return redirect()
                ->route('admin.coin-packages.index')
                ->with('success', 'Xóa gói xu thành công!');
        });
    }
}
