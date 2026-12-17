<?php

namespace App\Http\Controllers;

use App\Models\CoinPackage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletController extends Controller
{
    // Hiển thị ví xu của người đọc
    public function index(Request $request): View
    {
        // Lấy tài khoản đang đăng nhập
        $user = $request->user();

        // Lấy các gói xu đang được cung cấp
        $coinPackages = CoinPackage::where('status', 'active')
            ->orderBy('price_amount', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Lấy lịch sử giao dịch của người đọc hiện tại
        $transactions = $user->coinTransactions()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        // Trả dữ liệu về giao diện ví xu
        return view('wallet.index', compact(
            'user',
            'coinPackages',
            'transactions'
        ));
    }
}
