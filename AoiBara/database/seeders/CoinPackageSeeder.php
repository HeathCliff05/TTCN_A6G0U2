<?php

namespace Database\Seeders;

use App\Models\CoinPackage;
use Illuminate\Database\Seeder;

class CoinPackageSeeder extends Seeder
{
    // 100 xu = 10.000 VND.
    private const VND_PER_COIN = 100;

    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $packages = [
            ['Gói cơ bản', 100, 'active'],
            ['Gói phổ thông', 250, 'active'],
            ['Gói nâng cao', 500, 'active'],
            ['Gói đặc biệt', 1000, 'active'],
            ['Gói trải nghiệm', 50, 'inactive'],
        ];

        foreach ($packages as [$name, $coins, $status]) {
            // Giữ nguyên gói cùng mệnh giá và các thay đổi của Admin.
            CoinPackage::firstOrCreate([
                'coin_amount' => $coins,
                'price_amount' => $coins * self::VND_PER_COIN,
                'currency' => 'VND',
            ], [
                'name' => $name,
                'status' => $status,
            ]);
        }
    }
}
