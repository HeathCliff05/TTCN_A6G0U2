<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoinTransaction;
use App\Models\User;


use Carbon\CarbonImmutable;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CoinTransactionController extends Controller
{
    // Hiển thị lịch sử giao dịch xu toàn hệ thống
    public function index(Request $request): View
    {
        // Kiểm tra dữ liệu tìm kiếm và bộ lọc
        $validated = $request->validate([
            'keyword' => [
                'nullable',
                'string',
                'max:255',
            ],

            'type' => [
                'nullable',
                'string',
                'in:topup,admin_credit,chapter_unlock',
            ],

            'from_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'to_date' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('from_date')
                    ? ['after_or_equal:from_date']
                    : []),
            ],
        ], [
            'keyword.max' => 'Từ khóa không được vượt quá 255 ký tự.',

            'type.in' => 'Loại giao dịch không hợp lệ.',

            'from_date.date_format' => 'Ngày bắt đầu không hợp lệ.',

            'to_date.date_format' => 'Ngày kết thúc không hợp lệ.',

            'to_date.after_or_equal' =>
                'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',
        ]);

        // Lấy giao dịch kèm các dữ liệu liên quan
        $query = CoinTransaction::with([
            'user',
            'paymentOrder',
            'admin',
            'chapter.story',
        ]);

        // Tìm kiếm giao dịch
        if (filled($validated['keyword'] ?? null)) {

            $keyword = trim($validated['keyword']);

            $query->where(function ($query) use ($keyword) {

                // Tìm theo nội dung giao dịch
                $query->where(
                    'description',
                    'like',
                    '%' . $keyword . '%'
                );

                // Tìm theo ID giao dịch
                if (ctype_digit($keyword)) {
                    $query->orWhere('id', $keyword);
                }

                // Tìm theo tên hoặc email người đọc
                $query->orWhereHas(
                    'user',
                    function ($userQuery) use ($keyword) {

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
                    }
                );

                // Tìm theo mã đơn hoặc mã giao dịch VNPAY
                $query->orWhereHas(
                    'paymentOrder',
                    function ($orderQuery) use ($keyword) {

                        $orderQuery->where(
                            'order_code',
                            'like',
                            '%' . $keyword . '%'
                        )
                        ->orWhere(
                            'provider_transaction_id',
                            'like',
                            '%' . $keyword . '%'
                        );
                    }
                );
            });
        }

        // Lọc theo loại giao dịch
        if (filled($validated['type'] ?? null)) {
            $query->where('type', $validated['type']);
        }

        // Lọc từ ngày
        if (filled($validated['from_date'] ?? null)) {

            $fromDate = CarbonImmutable::parse(
                $validated['from_date'],
                'Asia/Ho_Chi_Minh'
            )
                ->startOfDay()
                ->utc();

            $query->where('created_at', '>=', $fromDate);
        }

        // Lọc đến hết ngày được chọn
        if (filled($validated['to_date'] ?? null)) {

            $toDate = CarbonImmutable::parse(
                $validated['to_date'],
                'Asia/Ho_Chi_Minh'
            )
                ->startOfDay()
                ->addDay()
                ->utc();

            $query->where('created_at', '<', $toDate);
        }

        // Sắp xếp và phân trang
        $transactions = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.coin-transactions.index', compact(
            'transactions'
        ));
    }


    // Hiển thị form cộng xu thủ công
    public function create(Request $request): View
    {
        // Chỉ lấy người đọc đang hoạt động
        $users = User::query()
            ->where('role', 'reader')
            ->where('status', 'active')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
                'coin_balance',
            ]);

        // Tạo mã xác nhận cho lần cộng xu
        $creditToken = (string) Str::uuid();

        // Lưu mã xác nhận trong session
        $request->session()->put(
            'admin_credit_token',
            [
                'token' => $creditToken,
                'admin_id' => $request->user()->id,
                'expires_at' => now()->addMinutes(15)->timestamp,
            ]
        );

        return view('admin.coin-transactions.create', compact(
            'users',
            'creditToken'
        ));
    }


    // Xử lý cộng xu thủ công
    public function store(Request $request): RedirectResponse
    {
        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:1000000'
            ],

            'description' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],

            'credit_token' => [
                'required',
                'uuid',
            ],
        ], [
            'user_id.required' => 'Vui lòng chọn người đọc.',
            'user_id.integer' => 'Tài khoản không hợp lệ.',
            'user_id.exists' => 'Tài khoản không tồn tại.',

            'amount.required' => 'Vui lòng nhập số xu cần cộng.',
            'amount.integer' => 'Số xu phải là số nguyên.',
            'amount.min' => 'Số xu phải lớn hơn 0.',
            'amount.max' => 'Mỗi lần chỉ được cộng tối đa 1.000.000 xu.',

            'description.required' => 'Vui lòng nhập lý do cộng xu.',
            'description.string' => 'Lý do cộng xu không hợp lệ.',
            'description.min' => 'Lý do cộng xu phải có ít nhất 5 ký tự.',
            'description.max' => 'Lý do không được vượt quá 1000 ký tự.',

            'credit_token.required' => 'Thiếu mã xác nhận.',
            'credit_token.uuid' => 'Mã xác nhận không hợp lệ.',
        ]);

        // Lấy Admin đang đăng nhập
        $admin = $request->user();

        // Lấy thông tin xác nhận từ session
        $confirmation = $request->session()->get('admin_credit_token');

        // Kiểm tra mã xác nhận
        if (
            !$confirmation
            || $confirmation['admin_id'] !== $admin->id
            || !hash_equals(
                $confirmation['token'],
                $validated['credit_token']
            )
            || $confirmation['expires_at'] <= now()->timestamp
        ) {
            return redirect()
                ->route('admin.coin-transactions.create')
                ->with('error', 'Phiên xác nhận không hợp lệ hoặc đã hết hạn.');
        }

        // Thực hiện cộng xu trong transaction
        $transaction = DB::transaction(function () use (
            $validated,
            $admin
        ) {

            // Đánh dấu mã đã được sử dụng để chống gửi trùng
            $cacheKey = 'admin-credit:'
                . $admin->id
                . ':'
                . $validated['credit_token'];

            if (!Cache::store('database')->add(
                $cacheKey,
                true,
                now()->addMinutes(20)
            )) {
                throw ValidationException::withMessages([
                    'credit_token' => 'Yêu cầu cộng xu đã được xử lý.',
                ]);
            }

            // Khóa tài khoản cần cộng xu
            $user = User::query()
                ->lockForUpdate()
                ->find($validated['user_id']);

            // Kiểm tra lại tài khoản phía Backend
            if (
                !$user
                || $user->role !== 'reader'
                || $user->status !== 'active'
            ) {
                throw ValidationException::withMessages([
                    'user_id' => 'Tài khoản không đủ điều kiện nhận xu.',
                ]);
            }

            // Lấy số dư trước giao dịch
            $balanceBefore = (int) $user->coin_balance;

            // Lấy số xu cần cộng
            $amount = (int) $validated['amount'];

            // Kiểm tra giới hạn số dư
            if (
                $balanceBefore < 0
                || $balanceBefore > PHP_INT_MAX - $amount
            ) {
                throw ValidationException::withMessages([
                    'amount' => 'Số dư vượt quá giới hạn cho phép.',
                ]);
            }

            // Tính số dư sau giao dịch
            $balanceAfter = $balanceBefore + $amount;

            // Cập nhật số dư người đọc
            $user->coin_balance = $balanceAfter;
            $user->saveOrFail();

            // Ghi lịch sử giao dịch
            return CoinTransaction::create([
                'user_id' => $user->id,

                'type' => 'admin_credit',

                'amount' => $amount,

                'balance_before' => $balanceBefore,

                'balance_after' => $balanceAfter,

                'payment_order_id' => null,

                'chapter_id' => null,

                'admin_id' => $admin->id,

                'description' => $validated['description'],
            ]);

        }, 3);

        // Xóa mã xác nhận sau khi cộng xu thành công
        $request->session()->forget('admin_credit_token');

        // Quay lại lịch sử giao dịch
        return redirect()
            ->route('admin.coin-transactions.index')
            ->with(
                'success',
                'Cộng thành công '
                . number_format($transaction->amount, 0, ',', '.')
                . ' xu cho tài khoản '
                . $transaction->user->name
                . '. Mã giao dịch: '
                . $transaction->id
            );
    }
}
