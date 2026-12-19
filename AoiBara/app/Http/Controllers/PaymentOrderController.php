<?php

namespace App\Http\Controllers;

use App\Models\CoinPackage;
use App\Models\PaymentOrder;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

use App\Services\VnpayService;
use InvalidArgumentException;
use RuntimeException;

class PaymentOrderController extends Controller
{
    // Hiển thị trang xác nhận gói xu
    public function create(
        Request $request,
        CoinPackage $coinPackage
    ): View|RedirectResponse {

        // Kiểm tra trạng thái gói xu
        if ($coinPackage->status !== 'active') {
            return redirect()
                ->route('wallet.index')
                ->with('error', 'Gói xu này đã ngừng cung cấp.');
        }

        // Tạo mã xác nhận riêng cho lần đặt đơn
        $confirmationToken = (string) Str::uuid();

        // Lưu thông tin xác nhận phía máy chủ
        $request->session()->put(
            'payment_confirmations.' . $confirmationToken,
            [
                'user_id' => $request->user()->id,
                'coin_package_id' => $coinPackage->id,
                'name' => $coinPackage->name,
                'coin_amount' => $coinPackage->coin_amount,
                'price_amount' => $coinPackage->price_amount,
                'currency' => $coinPackage->currency,
                'expires_at' => now()->addMinutes(15)->timestamp,
            ]
        );

        return view('payment-orders.create', compact(
            'coinPackage',
            'confirmationToken'
        ));
    }

    // Tạo đơn nạp
    public function store(
    Request $request,
    CoinPackage $coinPackage,
    VnpayService $vnpayService
    ): RedirectResponse {

        // Kiểm tra mã xác nhận
        $validated = $request->validate([
            'confirmation_token' => ['required', 'uuid'],
        ], [
            'confirmation_token.required' => 'Thiếu mã xác nhận.',
            'confirmation_token.uuid' => 'Mã xác nhận không hợp lệ.',
        ]);

        $token = $validated['confirmation_token'];

        $sessionKey = 'payment_confirmations.' . $token;

        // Lấy thông tin xác nhận từ session
        $confirmation = $request->session()->get($sessionKey);

        // Kiểm tra quyền sở hữu và thời hạn xác nhận
        if (
            !$confirmation
            || $confirmation['user_id'] !== $request->user()->id
            || $confirmation['coin_package_id'] !== $coinPackage->id
            || $confirmation['expires_at'] <= now()->timestamp
        ) {
            $request->session()->forget($sessionKey);

            return redirect()
                ->route('wallet.index')
                ->with('error', 'Phiên xác nhận không hợp lệ hoặc đã hết hạn.');
        }

        // Tạo mã đơn duy nhất từ mã xác nhận
        $orderCode = 'NAP' . strtoupper(str_replace('-', '', $token));

        // Thực hiện tạo đơn trong transaction
        $order = DB::transaction(function () use (
            $request,
            $coinPackage,
            $confirmation,
            $orderCode
        ) {

            // Khóa và lấy lại thông tin gói xu mới nhất
            $package = CoinPackage::query()
                ->lockForUpdate()
                ->find($coinPackage->id);

            // Kiểm tra gói còn tồn tại và đang hoạt động
            if (!$package || $package->status !== 'active') {
                return null;
            }

            // Kiểm tra thông tin gói có bị thay đổi không
            if (
                $package->name !== $confirmation['name']
                || $package->coin_amount !== $confirmation['coin_amount']
                || $package->price_amount !== $confirmation['price_amount']
                || $package->currency !== $confirmation['currency']
            ) {
                return null;
            }

            // Tạo đơn nếu mã đơn chưa tồn tại
            return PaymentOrder::firstOrCreate(
                [
                    'order_code' => $orderCode,
                ],
                [
                    'user_id' => $request->user()->id,
                    'coin_package_id' => $package->id,

                    // Snapshot thông tin gói xu
                    'package_name_snapshot' => $package->name,
                    'coin_amount' => $package->coin_amount,
                    'amount' => $package->price_amount,
                    'currency' => $package->currency,

                    // Cổng thanh toán
                    'payment_provider' => 'vnpay',

                    // Trạng thái ban đầu
                    'status' => 'pending',

                    // Thời hạn thanh toán 15 phút
                    'expires_at' => now()->addMinutes(15),
                ]
            );
        });

        // Hủy mã xác nhận sau khi xử lý
        $request->session()->forget($sessionKey);

        // Gói đã bị thay đổi trong lúc xác nhận
        if (!$order) {
            return redirect()
                ->route('wallet.index')
                ->with(
                    'error',
                    'Gói xu đã thay đổi hoặc ngừng cung cấp. '
                    . 'Vui lòng chọn lại gói xu.'
                );
        }

        // Tạo URL thanh toán VNPAY
        try {
            $paymentUrl = $vnpayService->createPaymentUrl(
                $order,
                $request->ip()
            );

            // Chuyển người đọc đến cổng thanh toán
            return redirect()->away($paymentUrl);

        } catch (InvalidArgumentException $e) {

            // Đơn nạp không hợp lệ hoặc đã hết hạn
            return redirect()
                ->route('wallet.index')
                ->with('error', $e->getMessage());

        } catch (RuntimeException $e) {

            // Ghi nhận lỗi hệ thống
            report($e);

            // Không hiển thị chi tiết cấu hình cho người dùng
            return redirect()
                ->route('wallet.index')
                ->with(
                    'error',
                    'Không thể kết nối cổng thanh toán. Vui lòng thử lại sau.'
                );
        }
    }
}
