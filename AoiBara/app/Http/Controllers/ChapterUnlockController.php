<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\Chapter;
use App\Models\ChapterUnlock;
use App\Models\CoinTransaction;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class ChapterUnlockController extends Controller
{
    // Hiển thị trang xác nhận mở khóa chương VIP
    public function create(
        Request $request,
        Story $story,
        Chapter $chapter
    ): View|RedirectResponse {

        // Lấy người đọc đang đăng nhập
        $user = $request->user();

        // Chỉ cho phép truyện và chương đang được hiển thị
        abort_unless(
            $story->visibility_status === 'visible'
            && $chapter->status === 'published',
            404
        );

        // Chương miễn phí thì chuyển thẳng đến trang đọc
        if (!$chapter->is_vip) {
            return redirect()
                ->route('reading.show', [$story, $chapter]);
        }

        // Kiểm tra chương đã được mở khóa chưa
        $alreadyUnlocked = $chapter->chapterUnlocks()
            ->where('user_id', $user->id)
            ->exists();

        // Nếu đã mua thì cho phép đọc trực tiếp
        if ($alreadyUnlocked) {
            return redirect()
                ->route('reading.show', [$story, $chapter]);
        }

        // Kiểm tra giá xu hợp lệ
        if ($chapter->coin_price <= 0) {
            return redirect()
                ->route('stories.show', $story)
                ->with('error', 'Giá mở khóa chương không hợp lệ.');
        }

        // Lấy số dư hiện tại
        $balance = (int) $user->coin_balance;

        // Lấy giá mở khóa
        $price = $chapter->coin_price;

        // Kiểm tra người đọc có đủ xu hay không
        $hasEnoughCoins = $balance >= $price;

        // Số xu còn thiếu
        $missingCoins = max(0, $price - $balance);

        // Tạo URL xác nhận có chữ ký, hiệu lực 15 phút
        $unlockUrl = URL::temporarySignedRoute(
            'chapter-unlocks.store',
            now()->addMinutes(15),
            [
                'story' => $story->id,
                'chapter' => $chapter->id,
                'reader' => $user->id,
                'price' => $price,
            ],
            absolute: false
        );

        return view('chapter-unlocks.create', compact(
            'story',
            'chapter',
            'user',
            'balance',
            'price',
            'hasEnoughCoins',
            'missingCoins',
            'unlockUrl'
        ));
    }



    // Xử lý mở khóa chương VIP
    public function store(
        Request $request,
        Story $story,
        Chapter $chapter
    ): RedirectResponse {

        // Lấy ID người đọc đang đăng nhập
        $id = $request->user()->id;

        // Kiểm tra người xác nhận có đúng với người tạo yêu cầu không
        abort_unless(
            $request->query('reader') === (string) $id,
            403
        );

        // Thực hiện mở khóa trong transaction
        return DB::transaction(function () use (
            $request,
            $story,
            $chapter,
            $id
        ) {

            // Khóa tài khoản để tránh thay đổi số dư đồng thời
            $user = User::lockForUpdate()
                ->findOrFail($id);

            // Kiểm tra lại quyền và trạng thái tài khoản
            abort_unless(
                $user->role === 'reader'
                && $user->status === 'active',
                403
            );

            // Lấy lại thông tin truyện và khóa đọc
            $book = Story::where('visibility_status', 'visible')
                ->sharedLock()
                ->findOrFail($story->id);

            // Lấy chương đã đăng thuộc đúng truyện
            $item = $book->chapters()
                ->where('status', 'published')
                ->sharedLock()
                ->findOrFail($chapter->id);

            // Tham số dùng để chuyển hướng
            $routes = [$book, $item];

            // Chương đã chuyển miễn phí hoặc người đọc đã mua
            if (
                !$item->is_vip
                || $item->chapterUnlocks()
                    ->where('user_id', $id)
                    ->exists()
            ) {
                return redirect()
                    ->route('reading.show', $routes);
            }

            // Lấy giá chương mới nhất từ CSDL
            $price = $item->coin_price;

            // Kiểm tra giá chương có thay đổi hay không
            if (
                $price <= 0
                || $request->query('price') !== (string) $price
            ) {
                return redirect()
                    ->route('chapter-unlocks.create', $routes)
                    ->with(
                        'error',
                        'Giá chương đã thay đổi. Vui lòng xác nhận lại.'
                    );
            }

            // Lấy số dư trước khi mở khóa
            $before = (int) $user->coin_balance;

            // Kiểm tra số dư
            if ($before < $price) {
                return redirect()
                    ->route('chapter-unlocks.create', $routes)
                    ->with(
                        'error',
                        'Số dư không đủ để mở khóa chương này.'
                    );
            }

            // Trừ xu tài khoản người đọc
            $user->coin_balance = $before - $price;

            $user->saveOrFail();

            // Lưu quyền mở khóa chương vĩnh viễn
            ChapterUnlock::create([
                'user_id' => $id,

                'chapter_id' => $item->id,

                'coin_price' => $price,
            ]);

            // Ghi lịch sử giao dịch trừ xu
            CoinTransaction::create([
                'user_id' => $id,

                'type' => 'chapter_unlock',

                'amount' => $price,

                'balance_before' => $before,

                'balance_after' => $user->coin_balance,

                'chapter_id' => $item->id,

                'description' =>
                    "Mở khóa chương {$item->chapter_number} - {$book->title}",
            ]);

            // Mở khóa thành công, chuyển đến trang đọc
            return redirect()
                ->route('reading.show', $routes);

        }, 3);
    }
}
