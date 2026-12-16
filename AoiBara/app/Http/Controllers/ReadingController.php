<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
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

        if (! $isAdmin && ! $this->canReadChapter($story, $chapter, $user)) {
            return redirect()->route('stories.show', $story)
                ->with('error', 'Bạn chưa mở khóa chương VIP này.');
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

        $viewUrl = null;

        // UC-09: Chỉ lưu lịch sử đọc cho Người đọc
        if ($user->role === 'reader') {

            // Chữ ký ràng buộc lần mở trang với đúng tài khoản và chương.
            $viewUrl = URL::temporarySignedRoute('reading.view', now()->addHour(), [
                'story' => $story,
                'chapter' => $chapter,
                'reader' => $user->id,
                'opened' => now()->getTimestampMs(),
            ], absolute: false);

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
            'viewUrl',
            'isAdmin'
        ));
    }

    // Dùng chung cho lúc mở trang và lúc gửi lượt xem.
    private function canReadChapter(Story $story, Chapter $chapter, User $user): bool
    {
        abort_unless($story->visibility_status === 'visible' && $chapter->status === 'published', 404);

        return ! $chapter->is_vip || $chapter->chapterUnlocks()->where('user_id', $user->id)->exists();
    }

    public function recordView(Request $request, Story $story, Chapter $chapter): Response
    {
        $user = $request->user();
        abort_unless((string) $user->id === $request->query('reader'), 403);
        abort_unless($this->canReadChapter($story, $chapter, $user), 403);

        // Chỉ dùng thời điểm do máy chủ ký khi người đọc mở trang.
        $elapsed = now()->getTimestampMs() - (int) $request->query('opened');
        abort_if($elapsed < 10_000, 425);

        // Cache database và bộ đếm dùng chung giao dịch MySQL.
        DB::transaction(function () use ($user, $chapter) {
            $key = "chapter-view:{$user->id}:{$chapter->id}";

            if (Cache::add($key, true, 3600)) {
                Chapter::withoutTimestamps(fn () => $chapter->increment('views_count'));
            }
        }, 3);

        return response()->noContent();
    }
}
