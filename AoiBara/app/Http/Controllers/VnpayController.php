<?php

namespace App\Http\Controllers;

use App\Models\CoinTransaction;
use App\Models\PaymentOrder;
use App\Models\User;
use App\Services\VnpayService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Throwable;

class VnpayController extends Controller
{
    public function __construct(private VnpayService $vnpay)
    {
    }

    // Trình duyệt có thể quay về trước IPN. Chỉ đọc trạng thái trong CSDL.
    public function handleReturn(Request $request): Response
    {
        $data = $request->query();

        if (!$this->validCallback($data)) {
            return $this->notice('Thông tin trả về không hợp lệ.', 400);
        }

        $order = $this->findOrder($data);
        if (!$order || !$this->correctAmount($order, $data)) {
            return $this->notice('Không đối chiếu được đơn nạp.', 400);
        }

        return $this->notice(match ($order->status) {
            'paid' => 'Đã cộng xu. Hãy tải lại ví xu trong tab AoiBara.',
            'failed' => 'Thanh toán không thành công.',
            'cancelled' => 'Đơn nạp đã bị hủy.',
            'expired' => 'Đơn nạp đã hết hạn.',
            default => 'Đang chờ xác minh. Hãy kiểm tra lại ví xu trước khi nạp thêm.',
        });
    }

    // Máy chủ VNPAY gọi trực tiếp, không dùng tài khoản từ phiên trình duyệt.
    public function ipn(Request $request): JsonResponse
    {
        try {
            $data = $request->query();
            if (!$this->validCallback($data)) {
                return $this->reply('97', 'Invalid signature or merchant');
            }

            return DB::transaction(function () use ($data) {
                // Khóa đơn trước khi quyết định có được cộng xu hay không.
                $order = $this->findOrder($data, true);
                if (!$order) {
                    return $this->reply('01', 'Order not found');
                }
                if (!$this->correctAmount($order, $data)) {
                    return $this->reply('04', 'Invalid amount');
                }

                $code = $data['vnp_ResponseCode'];
                $state = $data['vnp_TransactionStatus'];
                $number = $data['vnp_TransactionNo'] ?? '';
                $success = $code === '00' && $state === '00';


                // Cho phép IPN thành công đến muộn đối với đơn đã hết hạn
                // Thời điểm thanh toán thực tế sẽ được kiểm tra ở phía dưới
                $latePayment = $order->status === 'expired'
                    && $success
                    && !$order->paid_at
                    && !$order->verified_at
                    && !$order->coinTransaction()->exists();

                if ($order->status !== 'pending' && !$latePayment) {
                    if (($order->status === 'paid') !== $success
                        || ($success && $number !== $order->provider_transaction_id)) {
                        logger()->warning('VNPAY conflicting callback', ['order_id' => $order->id]);
                        return $this->reply('99', 'Reconciliation required');
                    }
                    return $this->reply('02', 'Order already confirmed');
                }

                if (!$success) {
                    // Chỉ kết thúc đơn khi có kết quả thất bại rõ ràng.
                    if ($state !== '02' || $code === '00') {
                        return $this->reply('99', 'Reconciliation required');
                    }
                    $order->update([
                        'status' => $code === '24' ? 'cancelled' : 'failed',
                        'failure_reason' => "VNPAY $code/$state",
                        'verified_at' => now(),
                    ]);
                    return $this->reply('00', 'Confirm success');
                }

                $date = $data['vnp_PayDate'] ?? '';
                if (!preg_match('/\A[0-9]{1,15}\z/', $number)
                    || !preg_match('/\A[0-9]{14}\z/', $date)) {
                    return $this->reply('99', 'Invalid transaction details');
                }
                $paid = CarbonImmutable::createFromFormat('!YmdHis', $date, 'Asia/Ho_Chi_Minh');
                // IPN có thể đến muộn. Kiểm tra giờ thanh toán do VNPAY ký.
                if (!$paid || $paid->format('YmdHis') !== $date || !$order->expires_at
                    || $paid->lt($order->created_at) || $paid->gte($order->expires_at)) {
                    logger()->warning('VNPAY payment time needs review', ['order_id' => $order->id]);
                    return $this->reply('99', 'Review payment time');
                }

                // Khóa ví để hai đơn khác nhau không ghi đè số dư của nhau.
                $user = User::query()->lockForUpdate()->findOrFail($order->user_id);
                $before = (int) $user->coin_balance;
                $coins = $order->coin_amount;
                if ($coins <= 0 || $before < 0 || $before > PHP_INT_MAX - $coins) {
                    return $this->reply('99', 'Invalid balance');
                }

                $user->coin_balance = $before + $coins;
                $user->saveOrFail();

                CoinTransaction::create([
                    'user_id' => $user->id,
                    'type' => 'topup',
                    'amount' => $coins,
                    'balance_before' => $before,
                    'balance_after' => $before + $coins,
                    'payment_order_id' => $order->id,
                    'description' => 'Nạp xu qua VNPAY - ' . $order->order_code,
                ]);

                // Cập nhật đơn nạp sau khi xác minh thành công
                $order->update([
                    'status' => 'paid',

                    'provider_transaction_id' => $number,

                    'paid_at' => $paid->setTimezone(
                        config('app.timezone')
                    ),

                    'verified_at' => now(),

                    // Xóa lý do hết hạn nếu IPN hợp lệ đến muộn
                    'failure_reason' => null,
                ]);

                return $this->reply('00', 'Confirm success');
            }, 3);
        } catch (Throwable $e) {
            report($e);
            return $this->reply('99', 'Processing error');
        }
    }

    private function validCallback(array $data): bool
    {
        return $this->vnpay->verifySignature($data)
            && filled(config('services.vnpay.tmn_code'))
            && ($data['vnp_TmnCode'] ?? '') === config('services.vnpay.tmn_code')
            && preg_match('/\ANAP[A-F0-9]{32}\z/', $data['vnp_TxnRef'] ?? '')
            && preg_match('/\A[0-9]{2}\z/', $data['vnp_ResponseCode'] ?? '')
            && preg_match('/\A[0-9]{2}\z/', $data['vnp_TransactionStatus'] ?? '');
    }

    private function findOrder(array $data, bool $lock = false): ?PaymentOrder
    {
        $query = PaymentOrder::where('order_code', $data['vnp_TxnRef'])
            ->where('payment_provider', 'vnpay');

        return ($lock ? $query->lockForUpdate() : $query)->first();
    }

    private function correctAmount(PaymentOrder $order, array $data): bool
    {
        return $order->currency === 'VND'
            && ($data['vnp_CurrCode'] ?? 'VND') === 'VND'
            && $order->amount > 0 && $order->amount <= 9999999999
            && ($data['vnp_Amount'] ?? '') === (string) ($order->amount * 100);
    }

    private function reply(string $code, string $message): JsonResponse
    {
        return response()->json(['RspCode' => $code, 'Message' => $message])
            ->header('Cache-Control', 'no-store');
    }

    private function notice(string $message, int $status = 200): Response
    {
        return response($message, $status, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-store',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }
}
