<?php

return [
    'balance_sample' => 1250,
    'packages_sample' => [
        ['coins' => 100, 'price' => '10.000đ'],
        ['coins' => 550, 'price' => '50.000đ'],
        ['coins' => 1000, 'price' => '90.000đ'],
        ['coins' => 2000, 'price' => '170.000đ'],
    ],
    'transactions_sample' => [
        ['date' => 'Hôm nay', 'description' => 'Đơn nạp mẫu #AB-1024', 'status' => 'Đang xử lý · mẫu', 'kind' => 'pending', 'coins' => '+550'],
        ['date' => '28/11', 'description' => 'Gói 1.000 xu', 'status' => 'Thành công · mẫu', 'kind' => 'success', 'coins' => '+1.000'],
        ['date' => '27/11', 'description' => 'Mở khóa chương mẫu', 'status' => 'Thất bại · mẫu', 'kind' => 'failed', 'coins' => '−0'],
    ],
];
