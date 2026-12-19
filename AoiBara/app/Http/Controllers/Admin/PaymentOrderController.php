<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentOrderController extends Controller
{
    // Hiển thị danh sách đơn nạp
    public function index(Request $request): View
    {
        // Kiểm tra dữ liệu tìm kiếm và bộ lọc
        $validated = $request->validate([
            'keyword' => ['nullable', 'string', 'max:255'],

            'status' => [
                'nullable',
                'string',
                'in:pending,paid,failed,cancelled,expired',
            ],
        ], [
            'keyword.max' => 'Từ khóa không được vượt quá 255 ký tự.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);

        // Lấy đơn nạp kèm tài khoản người đọc
        $query = PaymentOrder::with('user');

        // Tìm kiếm theo mã đơn, mã giao dịch hoặc tài khoản
        if (filled($validated['keyword'] ?? null)) {

            $keyword = trim($validated['keyword']);

            $query->where(function ($query) use ($keyword) {

                $query->where(
                    'order_code',
                    'like',
                    '%' . $keyword . '%'
                )
                ->orWhere(
                    'provider_transaction_id',
                    'like',
                    '%' . $keyword . '%'
                )
                ->orWhereHas('user', function ($userQuery) use ($keyword) {

                    $userQuery->where(
                        'name',
                        'like',
                        '%' . $keyword . '%'
                    )
                    ->orWhere(
                        'email',
                        'like',
                        '%' . $keyword . '%'
                    );
                });
            });
        }

        // Lọc theo trạng thái đơn nạp
        if (filled($validated['status'] ?? null)) {
            $query->where('status', $validated['status']);
        }

        // Sắp xếp đơn mới nhất lên đầu và phân trang
        $paymentOrders = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.payment-orders.index', compact(
            'paymentOrders'
        ));
    }


    // Hiển thị chi tiết đơn nạp
    public function show(PaymentOrder $paymentOrder): View
    {
        // Lấy thông tin người đọc và giao dịch xu liên quan
        $paymentOrder->load([
            'user',
            'coinTransaction',
        ]);

        return view('admin.payment-orders.show', compact('paymentOrder'));
    }
}
