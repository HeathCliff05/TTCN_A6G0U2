<?php

namespace App\Services;

use App\Models\PaymentOrder;
use InvalidArgumentException;
use RuntimeException;

class VnpayService
{
    // Tạo đường dẫn thanh toán VNPAY
    public function createPaymentUrl(
        PaymentOrder $order,
        string $ipAddress
    ): string {

        // Kiểm tra trạng thái đơn nạp
        if ($order->status !== 'pending') {
            throw new InvalidArgumentException(
                'Đơn nạp không ở trạng thái chờ thanh toán.'
            );
        }

        // Kiểm tra số tiền và đơn vị tiền tệ
        if (
            $order->amount < 1
            || $order->amount > 9999999999
            || $order->currency !== 'VND'
        ) {
            throw new InvalidArgumentException(
                'Thông tin thanh toán không hợp lệ.'
            );
        }

        // Lấy cấu hình VNPAY
        $config = config('services.vnpay');

        // Kiểm tra cấu hình bắt buộc
        foreach ([
            'tmn_code',
            'hash_secret',
            'url',
            'version',
            'return_url',
        ] as $key) {
            if (blank($config[$key] ?? null)) {
                throw new RuntimeException(
                    'Cấu hình VNPAY chưa đầy đủ.'
                );
            }
        }

        // Kiểm tra thời hạn thanh toán của đơn
        if (!$order->expires_at || $order->expires_at->lessThanOrEqualTo(now())) {
            throw new InvalidArgumentException(
                'Đơn nạp chưa có thời hạn hoặc đã hết hạn.'
            );
        }

        // Thời gian theo múi giờ Việt Nam
        $createDate = $order->created_at
            ->copy()
            ->timezone('Asia/Ho_Chi_Minh');

        $expireDate = $order->expires_at
            ->copy()
            ->timezone('Asia/Ho_Chi_Minh');

        // Chuẩn bị dữ liệu gửi sang VNPAY
        $params = [
            'vnp_Version' => $config['version'],

            'vnp_Command' => 'pay',

            'vnp_TmnCode' => $config['tmn_code'],

            'vnp_Amount' => $order->amount * 100,

            'vnp_CurrCode' => $order->currency,

            'vnp_TxnRef' => $order->order_code,

            'vnp_OrderInfo' => 'Nap xu AoiBara ' . $order->order_code,

            'vnp_OrderType' => 'other',

            'vnp_Locale' => 'vn',

            'vnp_ReturnUrl' => $config['return_url'],

            'vnp_IpAddr' => $ipAddress,

            'vnp_CreateDate' => $createDate->format('YmdHis'),

            'vnp_ExpireDate' => $expireDate->format('YmdHis'),
        ];

        // Sắp xếp và mã hóa dữ liệu
        $query = $this->buildQuery($params);

        // Tạo chữ ký bảo mật
        $secureHash = hash_hmac(
            'sha512',
            $query,
            $config['hash_secret']
        );

        // Trả về URL thanh toán hoàn chỉnh
        return $config['url']
            . '?'
            . $query
            . '&vnp_SecureHash='
            . $secureHash;
    }

    // Sắp xếp và chuyển dữ liệu thành chuỗi truy vấn
    private function buildQuery(array $params): string
    {
        ksort($params);

        return http_build_query(
            $params,
            '',
            '&',
            PHP_QUERY_RFC1738
        );
    }

    // Xác minh chữ ký dữ liệu VNPAY gửi về
    public function verifySignature(array $data): bool
    {
        $receivedHash = $data['vnp_SecureHash'] ?? null;

        // Kiểm tra định dạng chữ ký
        if (
            !is_string($receivedHash)
            || !preg_match('/\A[a-f0-9]{128}\z/i', $receivedHash)
        ) {
            return false;
        }

        // Loại bỏ chữ ký trước khi tính lại
        unset(
            $data['vnp_SecureHash'],
            $data['vnp_SecureHashType']
        );

        // Chỉ lấy tham số thuộc VNPAY
        $params = [];

        foreach ($data as $key => $value) {
            if (!str_starts_with((string) $key, 'vnp_')) {
                continue;
            }

            if (!is_string($value)) {
                return false;
            }

            $params[$key] = $value;
        }

        if (empty($params)) {
            return false;
        }

        $secret = config('services.vnpay.hash_secret');

        if (blank($secret)) {
            throw new RuntimeException(
                'Chưa cấu hình khóa bí mật VNPAY.'
            );
        }

        // Sắp xếp dữ liệu theo quy tắc VNPAY
        $query = $this->buildQuery($params);

        // Tạo lại chữ ký từ dữ liệu nhận được
        $calculatedHash = hash_hmac(
            'sha512',
            $query,
            $secret
        );

        // So sánh hai chữ ký
        return hash_equals(
            $calculatedHash,
            strtolower($receivedHash)
        );
    }
}
