<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// UC-18: Tự động cập nhật đơn nạp hết hạn
Schedule::command('payment-orders:expire')
    ->everyMinute()
    ->withoutOverlapping(5);
