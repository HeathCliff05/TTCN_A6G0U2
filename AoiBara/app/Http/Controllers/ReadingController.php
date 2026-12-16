<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\Chapter;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReadingController extends Controller
{
    /**
     * UC-05: Đọc nội dung chương truyện.
     */
    public function show(
        Request $request,
        Story $story,
        Chapter $chapter
    ): View|RedirectResponse
    {
        // Lấy tài khoản đang đăng nhập
        $user = $request->user();

        // Chỉ cho phép tài khoản hoạt động
        abort_unless($user && $user->status === 'active', 403);

        // Xác định quyền quản trị viên
        $isAdmin = $user->role === 'admin';

        // Chỉ chấp nhận hai vai trò của hệ thống
        abort_unless(in_array($user->role, ['reader', 'admin'], true), 403);

        // Kiểm tra quyền truy cập của Người đọc
        if (!$isAdmin) {

            // Không cho phép đọc truyện bị ẩn
            if ($story->visibility_status !== 'visible') {
                abort(404);
            }

            // Không cho phép đọc chương chưa được đăng
            if ($chapter->status !== 'published') {
                abort(404);
            }

            // Kiểm tra quyền truy cập chương VIP
            if ($chapter->is_vip) {

                // Kiểm tra tài khoản đã mở khóa chương hay chưa
                $hasUnlocked = $chapter->chapterUnlocks()
                    ->where('user_id', $user->id)
                    ->exists();

                // Chưa mở khóa thì quay về trang chi tiết truyện
                if (!$hasUnlocked) {
                    return redirect()
                        ->route('stories.show', $story)
                        ->with(
                            'error',
                            'Bạn chưa mở khóa chương VIP này.'
                        );
                }
            }
        }

        // Khởi tạo truy vấn danh sách chương thuộc truyện
        $chapterQuery = $story->chapters();

        // Người đọc chỉ được thấy các chương đã đăng
        if (!$isAdmin) {
            $chapterQuery->where('status', 'published');
        }

        // Tìm chương trước
        $previousChapter = (clone $chapterQuery)
            ->where('chapter_number', '<', $chapter->chapter_number)
            ->orderByDesc('chapter_number')
            ->first(['id', 'chapter_number', 'title']);

        // Tìm chương tiếp theo
        $nextChapter = (clone $chapterQuery)
            ->where('chapter_number', '>', $chapter->chapter_number)
            ->orderBy('chapter_number', 'asc')
            ->first(['id', 'chapter_number', 'title']);

        // Lấy danh sách chương để chuyển chương nhanh
        $chapters = (clone $chapterQuery)
            ->orderBy('chapter_number', 'asc')
            ->get([
                'id',
                'chapter_number',
                'title',
                'is_vip',
                'status',
            ]);

        // Bổ sung xử lý lượt xem sau

// UC-09: Chỉ lưu lịch sử đọc cho Người đọc
        if ($user->role === 'reader') {

            // Tạo mới hoặc cập nhật chương gần nhất đã đọc
            $user->readingHistories()->updateOrCreate(
                [
                    'story_id' => $story->id,
                ],
                [
                    'chapter_id' => $chapter->id,
                    'last_read_at' => now(),
                ]
            );
        }

        return view('reading.show', compact(
            'story',
            'chapter',
            'chapters',
            'previousChapter',
            'nextChapter',
            'isAdmin'
        ));
    }
}
