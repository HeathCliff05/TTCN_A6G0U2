<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\StoryController as AdminStoryController;
use App\Http\Controllers\Admin\ChapterController;
use App\Http\Controllers\Admin\CoinPackageController;
use App\Http\Controllers\Admin\PaymentOrderController as AdminPaymentOrderController;
use App\Http\Controllers\Admin\CoinTransactionController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\StoryController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\ReadingHistoryController;
use App\Http\Controllers\ChapterUnlockController;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\WalletController;
use App\Http\Controllers\PaymentOrderController;
use App\Http\Controllers\VnpayController;

Route::get('/', function () {
    return view('welcome');
});

// UC-01, UC-02: Tra cứu, tìm kiếm và lọc truyện
Route::get('/stories', [StoryController::class, 'index'])
    ->name('stories.index');

// UC-01: Xem chi tiết truyện
Route::get('/stories/{story}', [StoryController::class, 'show'])
    ->name('stories.show');


// Các chức năng yêu cầu đăng nhập
Route::middleware('auth')->group(function () {

    // UC-05: Đọc truyện
    Route::get(
        '/stories/{story}/chapters/{chapter}',
        [ReadingController::class, 'show']
    )
        ->scopeBindings()
        ->name('reading.show');

    // Chỉ Người đọc có liên kết hợp lệ mới được ghi lượt xem.
    Route::post('/stories/{story}/chapters/{chapter}/view', [ReadingController::class, 'recordView'])
        ->middleware(['role:reader', 'signed:relative'])
        ->scopeBindings()
        ->name('reading.view');

    // UC-06: Xử lý mở khóa chương VIP
    Route::post(
        '/stories/{story}/chapters/{chapter}/unlock',
        [ChapterUnlockController::class, 'store']
    )
        ->middleware(['role:reader', 'signed:relative'])
        ->scopeBindings()
        ->name('chapter-unlocks.store');

        // UC-06: Hiển thị xác nhận mở khóa chương VIP
    Route::get(
        '/stories/{story}/chapters/{chapter}/unlock',
        [ChapterUnlockController::class, 'create']
    )
        ->middleware('role:reader')
        ->scopeBindings()
        ->name('chapter-unlocks.create');

    // UC-09: Xem lịch sử đọc cá nhân
    Route::get('/reading-history', [ReadingHistoryController::class, 'index'])
        ->middleware('role:reader')
        ->name('reading-history.index');


    // UC-04: Quản lý thông tin cá nhân
    Route::middleware('role:reader')->group(function () {

        // Hiển thị thông tin cá nhân
        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile.show');

        // Hiển thị form chỉnh sửa thông tin
        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        // Cập nhật thông tin cá nhân
        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        // Hiển thị form đổi mật khẩu
        Route::get(
            '/profile/password',
            [ProfileController::class, 'editPassword']
        )->name('profile.password.edit');

        // Xử lý đổi mật khẩu
        Route::put(
            '/profile/password',
            [ProfileController::class, 'updatePassword']
        )->middleware('throttle:5,1')
            ->name('profile.password.update');

    });


    // UC-07: Xem ví xu và lịch sử giao dịch
    Route::get('/wallet', [WalletController::class, 'index'])
        ->middleware('role:reader')
        ->name('wallet.index');

    // UC-07: Xác nhận gói xu
    Route::get(
        '/wallet/packages/{coinPackage}/confirm',
        [PaymentOrderController::class, 'create']
    )
        ->middleware('role:reader')
        ->name('payment-orders.create');

    // UC-07: Tạo đơn nạp
    Route::post(
        '/wallet/packages/{coinPackage}/orders',
        [PaymentOrderController::class, 'store']
    )
        ->middleware('role:reader')
        ->name('payment-orders.store');
});


Route::middleware('guest')->group(function () {

    // Đăng ký
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    // Đăng nhập
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

// Đăng xuất
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // UC-15: Quản lý thể loại
        Route::resource('genres', GenreController::class)
            ->except('show');

        // UC-13: Quản lý truyện
        // Không xóa truyện, sử dụng trạng thái ẩn
        Route::resource('stories', AdminStoryController::class)
            ->except(['show', 'destroy']);

        // UC-14: Quản lý chương theo từng truyện
        Route::resource('stories.chapters', ChapterController::class)
            ->except(['show', 'destroy'])
            ->scoped();

        // UC-17: Quản lý gói xu
        Route::resource('coin-packages', CoinPackageController::class)
            ->except('show');

        // UC-18: Quản lý đơn nạp
        Route::get(
            '/payment-orders',
            [AdminPaymentOrderController::class, 'index']
        )->name('payment-orders.index');

        Route::get(
            '/payment-orders/{paymentOrder}',
            [AdminPaymentOrderController::class, 'show']
        )->name('payment-orders.show');

        // UC-18: Quản lý lịch sử giao dịch xu
        Route::get(
            '/coin-transactions',
            [CoinTransactionController::class, 'index']
        )->name('coin-transactions.index');

        // UC-18: Hiển thị form cộng xu thủ công
        Route::get(
            '/coin-transactions/create',
            [CoinTransactionController::class, 'create']
        )->name('coin-transactions.create');

        // UC-18: Xử lý cộng xu thủ công
        Route::post(
            '/coin-transactions',
            [CoinTransactionController::class, 'store']
        )->name('coin-transactions.store');

        // UC-16: Quản lý tài khoản người dùng
        // Hiển thị danh sách tài khoản
        Route::get(
            '/users',
            [UserController::class, 'index']
        )->name('users.index');

        // Hiển thị chi tiết tài khoản
        Route::get(
            '/users/{user}',
            [UserController::class, 'show']
        )->name('users.show');

        // Khóa tài khoản
        Route::patch(
            '/users/{user}/lock',
            [UserController::class, 'lock']
        )->name('users.lock');

        // Mở khóa tài khoản
        Route::patch(
            '/users/{user}/unlock',
            [UserController::class, 'unlock']
        )->name('users.unlock');

    });


    // UC-07: VNPAY chuyển người đọc về website
    Route::get(
        '/payment/vnpay/return',
        [VnpayController::class, 'handleReturn']
    )->name('vnpay.return');

    // UC-07: VNPAY gửi kết quả thanh toán đến Backend
    Route::get(
        '/payment/vnpay/ipn',
        [VnpayController::class, 'ipn']
    )->name('vnpay.ipn');
