<?php

namespace App\Console\Commands;

use App\Models\PaymentOrder;
use Illuminate\Console\Command;

class ExpirePaymentOrders extends Command
{
    // Tên lệnh sử dụng trong Terminal
    protected $signature = 'payment-orders:expire';

    // Mô tả chức năng
    protected $description =
        'Cập nhật trạng thái các đơn nạp đã hết hạn thanh toán';

    // Xử lý đơn nạp hết hạn
    public function handle(): int
    {
        $now = now();

        // Chỉ cập nhật các đơn chờ thanh toán đã hết hạn
        $affectedRows = PaymentOrder::query()
            ->where('status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $now)
            ->whereNull('paid_at')
            ->whereNull('verified_at')
            ->whereDoesntHave('coinTransaction')
            ->update([
                'status' => 'expired',
                'failure_reason' => 'Đơn nạp đã hết hạn thanh toán.',
            ]);

        // Hiển thị kết quả trên Terminal
        $this->info(
            'Đã cập nhật '
            . $affectedRows
            . ' đơn nạp hết hạn.'
        );

        return self::SUCCESS;
    }
}
