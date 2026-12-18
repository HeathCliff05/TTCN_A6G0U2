<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    // Hiển thị danh sách tài khoản người đọc
    public function index(Request $request): View
    {
        // Kiểm tra dữ liệu tìm kiếm và bộ lọc
        $validated = $request->validate([
            'keyword' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'nullable',
                'string',
                'in:active,locked',
            ],
        ], [
            'keyword.string' => 'Từ khóa tìm kiếm không hợp lệ.',
            'keyword.max' => 'Từ khóa không được vượt quá 255 ký tự.',
            'status.in' => 'Trạng thái tài khoản không hợp lệ.',
            'status.string' => 'Trạng thái tài khoản không hợp lệ.',
        ]);

        // Lấy từ khóa tìm kiếm
        $keyword = trim($validated['keyword'] ?? '');

        // Lấy trạng thái cần lọc
        $status = $validated['status'] ?? null;

        // Chỉ lấy tài khoản người đọc
        $query = User::query()
            ->select([
                'id',
                'name',
                'email',
                'avatar',
                'status',
                'coin_balance',
                'created_at',
            ])
            ->where('role', 'reader');

        // Tìm kiếm theo tên hoặc email
        if ($keyword !== '') {

            $query->where(function ($query) use ($keyword) {

                $query->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('email', 'like', '%' . $keyword . '%');

            });
        }

        // Lọc theo trạng thái tài khoản
        if ($status !== null) {

            $query->where('status', $status);

        }

        // Sắp xếp và phân trang
        $users = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Trả dữ liệu về giao diện
        return view('admin.users.index', compact(
            'users',
            'keyword',
            'status'
        ));
    }



    // Hiển thị chi tiết tài khoản người đọc
    public function show(Request $request, User $user): View
    {
        // Chỉ cho phép quản lý tài khoản người đọc
        abort_unless($user->role === 'reader', 403);

        // Điều kiện đơn nạp đã thanh toán thành công
        $paidOrders = function ($query) {
            $query->where('status', 'paid')
                ->where('currency', 'VND');
        };

        // Đếm số lượng dữ liệu liên quan đến tài khoản
        $user->loadCount([

            // Số truyện có lịch sử đọc
            'readingHistories',

            // Số chương VIP đã mở khóa
            'chapterUnlocks',

            // Số đơn nạp thành công
            'paymentOrders as paid_orders_count' => $paidOrders,

        ]);

        // Tính tổng số tiền đã nạp thành công
        $user->loadSum([
            'paymentOrders as paid_total' => $paidOrders,
        ], 'amount');

        // Lấy 5 giao dịch xu gần nhất
        $transactions = $user->coinTransactions()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Giữ lại các điều kiện tìm kiếm và phân trang
        $filters = $request->validate([
            'keyword' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'nullable',
                'string',
                'in:active,locked',
            ],

            'page' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        // Trả dữ liệu về giao diện chi tiết
        return view('admin.users.show', compact(
            'user',
            'transactions',
            'filters'
        ));
    }



    // Khóa tài khoản người đọc
    public function lock(User $user): RedirectResponse
    {
        // Chỉ cho phép khóa tài khoản người đọc
        abort_unless($user->role === 'reader', 403);

        // Chỉ cập nhật tài khoản đang hoạt động
        $updated = User::query()
            ->whereKey($user->id)
            ->where('role', 'reader')
            ->where('status', 'active')
            ->update([
                'status' => 'locked',
            ]);

        // Kiểm tra kết quả cập nhật
        if ($updated === 0) {

            return back()->with(
                'error',
                'Không thể khóa tài khoản. Tài khoản đã bị khóa hoặc trạng thái đã thay đổi.'
            );
        }

        // Thông báo thành công
        return back()->with(
            'success',
            "Đã khóa tài khoản {$user->name} thành công!"
        );
    }



    // Mở khóa tài khoản người đọc
    public function unlock(User $user): RedirectResponse
    {
        // Chỉ cho phép mở khóa tài khoản người đọc
        abort_unless($user->role === 'reader', 403);

        // Chỉ cập nhật tài khoản đang bị khóa
        $updated = User::query()
            ->whereKey($user->id)
            ->where('role', 'reader')
            ->where('status', 'locked')
            ->update([
                'status' => 'active',
            ]);

        // Kiểm tra kết quả cập nhật
        if ($updated === 0) {

            return back()->with(
                'error',
                'Không thể mở khóa tài khoản. Tài khoản đang hoạt động hoặc trạng thái đã thay đổi.'
            );
        }

        // Thông báo thành công
        return back()->with(
            'success',
            "Đã mở khóa tài khoản {$user->name} thành công!"
        );
    }
}
