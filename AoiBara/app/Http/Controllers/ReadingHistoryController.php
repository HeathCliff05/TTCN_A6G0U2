<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ReadingHistoryController extends Controller
{
    /**
     * UC-09: Hiển thị lịch sử đọc cá nhân.
     */
    public function index(Request $request): View
    {
        // Lấy tài khoản Người đọc đang đăng nhập
        $user = $request->user();

        // Chỉ truy vấn lịch sử của tài khoản hiện tại
        $histories = $user->readingHistories()

            // Lấy thông tin truyện và chương gần nhất
            ->with([
                'story:id,title,author_name,cover_image,visibility_status',
                'chapter:id,story_id,chapter_number,title,status,is_vip',
            ])

            // Chỉ hiển thị truyện đang công khai
            ->whereHas('story', function ($query) {
                $query->where('visibility_status', 'visible');
            })

            // Chỉ hiển thị chương đã đăng
            ->whereHas('chapter', function ($query) {
                $query->where('status', 'published');
            })

            // Truyện vừa đọc gần nhất hiển thị trước
            ->orderByDesc('last_read_at')
            ->orderByDesc('id')

            // Phân trang
            ->paginate(10);

        return view('reading-history.index', compact('histories'));
    }
}
