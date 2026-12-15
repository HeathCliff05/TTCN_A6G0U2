<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoryController extends Controller
{
    /**
     * UC-01: Hiển thị danh sách truyện.
     */
    public function index(Request $request): View
    {
        // Lấy thông tin người dùng hiện tại
        $user = $request->user();

        // Kiểm tra quyền quản trị viên
        $isAdmin = $user?->role === 'admin'
            && $user?->status === 'active';

        // Khởi tạo truy vấn lấy danh sách truyện
        $query = Story::query()
            ->with('genres');

        // Khách và Người đọc chỉ được xem truyện công khai
        if (!$isAdmin) {
            $query->where('visibility_status', 'visible');
        }

        // Đếm số chương đã được đăng
        $query->withCount([
            'chapters' => function ($chapterQuery) {
                $chapterQuery->where('status', 'published');
            }
        ]);

        // UC-02: Bổ sung tìm kiếm và lọc tại đây

        // Sắp xếp truyện mới nhất và phân trang
        $stories = $query
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('stories.index', compact(
            'stories',
            'isAdmin'
        ));
    }
    /**
     * UC-01: Hiển thị chi tiết truyện và danh sách chương.
     */
    public function show(Request $request, Story $story): View
    {
        // Lấy thông tin người dùng hiện tại
        $user = $request->user();

        // Kiểm tra quyền quản trị viên
        $isAdmin = $user?->role === 'admin'
            && $user?->status === 'active';

        // Ngăn truy cập trực tiếp truyện chưa công khai
        if (!$isAdmin && $story->visibility_status !== 'visible') {
            abort(404);
        }

        // Lấy danh sách thể loại của truyện
        $story->load('genres');

        // Chỉ lấy thông tin các chương đã đăng
        // Không truy vấn nội dung chương tại trang chi tiết
        $chapters = $story->chapters()
            ->select([
                'id',
                'story_id',
                'chapter_number',
                'title',
                'is_vip',
                'coin_price',
                'views_count',
                'created_at',
            ])
            ->where('status', 'published')
            ->orderBy('chapter_number', 'asc')
            ->get();

        return view('stories.show', compact(
            'story',
            'chapters',
            'isAdmin'
        ));
    }
}
