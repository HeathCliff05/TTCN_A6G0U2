<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\Genre;

use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoryController extends Controller
{
    /**
     * UC-01: Hiển thị danh sách truyện.
     * UC-02: Tìm kiếm và lọc truyện.
     */
    public function index(Request $request): View
    {
        // Kiểm tra dữ liệu tìm kiếm và lọc
        $validated = $request->validate([

            'keyword' => ['nullable', 'string', 'max:255'],

            'genre' => [
                'nullable',
                'integer',
                Rule::exists('genres', 'id')
                    ->where('status', 'active'),
            ],

            'min_chapters' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'max_chapters' => [
                'nullable',
                'integer',
                'min:0',
                Rule::when(
                    $request->filled('min_chapters'),
                    ['gte:min_chapters']
                ),
            ],

            // Bộ lọc thời gian phát hành
            'release_time' => [
                'nullable',
                'string',
                'in:today,7days,30days,1year',
            ],

            // Bộ lọc tình trạng phát hành
            'publication_status' => [
                'nullable',
                'string',
                'in:ongoing,completed,paused,discontinued',
            ],

        ], [
            'keyword.string' => 'Từ khóa không hợp lệ.',
            'keyword.max' => 'Từ khóa không được vượt quá 255 ký tự.',

            'genre.exists' => 'Thể loại không hợp lệ.',
            'genre.integer' => 'Mã thể loại không hợp lệ.',

            'min_chapters.integer' => 'Số chương phải là số nguyên.',
            'min_chapters.min' => 'Số chương không được âm.',

            'max_chapters.integer' => 'Số chương phải là số nguyên.',
            'max_chapters.min' => 'Số chương không được âm.',
            'max_chapters.gte' => 'Số chương tối đa phải lớn hơn hoặc bằng số chương tối thiểu.',

            'release_time.in' => 'Thời gian phát hành không hợp lệ.',
            'publication_status.in' => 'Tình trạng phát hành không hợp lệ.',
        ]);

        // Lấy thông tin người dùng hiện tại
        $user = $request->user();

        // Xác định quyền quản trị viên
        $isAdmin = $user?->role === 'admin'
            && $user?->status === 'active';

        // Lấy danh sách thể loại đang hoạt động
        $genres = Genre::where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();

        // Khởi tạo truy vấn
        $query = Story::query()
            ->with('genres');

        // Khách và Người đọc chỉ được xem truyện công khai
        if (!$isAdmin) {
            $query->where('visibility_status', 'visible');
        }

        // Điều kiện dùng chung cho các chương đã đăng
        $publishedChapters = function ($chapterQuery) {
            $chapterQuery->where('status', 'published');
        };

        // Đếm số chương đã đăng
        $query->withCount([
            'chapters' => $publishedChapters,
        ]);

        // Tìm kiếm theo tên truyện hoặc tên tác giả
        if ($request->filled('keyword')) {

            $keyword = trim($validated['keyword']);

            // Nhóm hai điều kiện OR để bảo toàn điều kiện phân quyền
            $query->where(function ($searchQuery) use ($keyword) {
                $searchQuery->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('author_name', 'like', '%' . $keyword . '%');
            });
        }

        // Lọc theo thể loại
        if ($request->filled('genre')) {

            $query->whereHas('genres', function ($genreQuery) use ($validated) {
                $genreQuery->where('genres.id', $validated['genre']);
            });
        }

        // Lọc số chương tối thiểu
        if ($request->filled('min_chapters')) {

            $query->whereHas(
                'chapters',
                $publishedChapters,
                '>=',
                (int) $validated['min_chapters']
            );
        }

        // Lọc số chương tối đa
        if ($request->filled('max_chapters')) {

            $query->whereHas(
                'chapters',
                $publishedChapters,
                '<=',
                (int) $validated['max_chapters']
            );
        }

        // Lọc theo tình trạng phát hành
        if ($request->filled('publication_status')) {

            $query->where(
                'publication_status',
                $validated['publication_status']
            );
        }

        // Lọc theo thời gian tạo truyện
        if ($request->filled('release_time')) {

            // Xác định thời gian theo múi giờ Việt Nam
            $now = now('Asia/Ho_Chi_Minh');

            $fromDate = match ($validated['release_time']) {
                'today' => $now->copy()->startOfDay(),
                '7days' => $now->copy()->subDays(6)->startOfDay(),
                '30days' => $now->copy()->subDays(29)->startOfDay(),
                '1year' => $now->copy()->subYearNoOverflow(),
            };

            // Chuyển về UTC theo cấu hình thời gian hiện tại của dự án
            $query->whereBetween('created_at', [
                $fromDate->utc(),
                $now->utc(),
            ]);
        }

        // Sắp xếp và phân trang, giữ nguyên bộ lọc
        $stories = $query
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('stories.index', compact(
            'stories',
            'genres',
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

            // UC-06: Kiểm tra quyền sở hữu chương của người đọc
            ->when(
                $user?->role === 'reader'
                && $user->status === 'active',

                function ($query) use ($user) {

                    $query->withExists([
                        'chapterUnlocks as is_unlocked' =>
                            function ($unlockQuery) use ($user) {

                                $unlockQuery->where(
                                    'user_id',
                                    $user->id
                                );
                            },
                    ]);
                }
            )

            ->orderBy('chapter_number', 'asc')
            ->get();

        // UC-09: Mặc định chưa có chương đọc tiếp
            $lastReadChapter = null;

            // Chỉ lấy lịch sử của Người đọc đang đăng nhập
            if ($user?->role === 'reader' && $user->status === 'active') {

                // Lấy ID chương gần nhất đã đọc của truyện hiện tại
                $lastChapterId = $user->readingHistories()
                    ->where('story_id', $story->id)
                    ->value('chapter_id');

                // Chỉ cho phép đọc tiếp chương vẫn đang được đăng
                if ($lastChapterId !== null) {
                    $lastReadChapter = $chapters->firstWhere(
                        'id',
                        $lastChapterId
                    );
                }
            }

            return view('stories.show', compact(
                'story',
                'chapters',
                'isAdmin',
                'lastReadChapter'
            ));
    }
}
