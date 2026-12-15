<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Throwable;

class StoryController extends Controller
{

    public function index(): View
    {
        $stories = Story::with('genres')
            ->withCount('chapters')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.stories.index', compact('stories'));
    }

    public function create(): View
    {
        // Chỉ lấy thể loại đang hoạt động để Admin lựa chọn
        $genres = Genre::where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.stories.create', compact('genres'));
    }

    public function store(Request $request): RedirectResponse
    {
// Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            'title' => ['required', 'string', 'max:255'],

            'author_name' => ['nullable', 'string', 'max:255'],

            'description' => ['required', 'string'],

// Kiểm tra định dạng và dung lượng ảnh bìa
            'cover_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

// Yêu cầu chọn ít nhất một thể loại
            'genres' => ['required', 'array', 'min:1'],

            // Kiểm tra từng ID thể loại được gửi lên
            'genres.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('genres', 'id')
                    ->where('status', 'active'),
            ],

// Kiểm tra trạng thái hiển thị
            'visibility_status' => [
                'required',
                'string',
                'in:visible,hidden',
            ],

// Kiểm tra tình trạng phát hành
            'publication_status' => [
                'required',
                'string',
                'in:ongoing,completed,paused,discontinued',
            ],

        ], [
            'title.required' => 'Vui lòng nhập tên truyện.',
            'title.max' => 'Tên truyện không được vượt quá 255 ký tự.',

            'author_name.max' => 'Tên tác giả không được vượt quá 255 ký tự.',

            'description.required' => 'Vui lòng nhập mô tả truyện.',

            'cover_image.required' => 'Vui lòng chọn ảnh bìa.',
            'cover_image.image' => 'Tệp tải lên phải là hình ảnh.',
            'cover_image.mimes' => 'Ảnh phải có định dạng JPG, JPEG, PNG hoặc WEBP.',
            'cover_image.max' => 'Ảnh bìa không được vượt quá 4MB.',

            'genres.required' => 'Vui lòng chọn ít nhất một thể loại.',
            'genres.array' => 'Danh sách thể loại không hợp lệ.',
            'genres.min' => 'Vui lòng chọn ít nhất một thể loại.',
            'genres.*.exists' => 'Thể loại không tồn tại hoặc đã ngừng hoạt động.',
            'genres.*.distinct' => 'Thể loại không được trùng lặp.',
            'genres.*.integer' => 'Mã thể loại không hợp lệ.',

            'visibility_status.required' => 'Vui lòng chọn trạng thái hiển thị.',
            'visibility_status.in' => 'Trạng thái hiển thị không hợp lệ.',

            'publication_status.required' => 'Vui lòng chọn tình trạng phát hành.',
            'publication_status.in' => 'Tình trạng phát hành không hợp lệ.',
        ]);

// Lưu ảnh bìa vào storage/app/public/covers
        $coverPath = $request->file('cover_image')
            ->store('covers', 'public');

// Kiểm tra trường hợp lưu ảnh thất bại
        if ($coverPath === false) {
            return back()
                ->withInput()
                ->withErrors([
                    'cover_image' => 'Không thể lưu ảnh bìa.',
                ]);
        }

        try {
            DB::transaction(function () use ($request, $validated, $coverPath) {

                // Tạo truyện thông qua tài khoản Admin đang đăng nhập
                $story = $request->user()->createdStories()->create([
                    'title' => $validated['title'],
                    'author_name' => $validated['author_name'] ?? null,
                    'description' => $validated['description'],
                    'cover_image' => $coverPath,
                    'visibility_status' => $validated['visibility_status'],
                    'publication_status' => $validated['publication_status'],
                ]);

                // Lưu liên kết truyện và thể loại vào bảng story_genre
                $story->genres()->sync($validated['genres']);

            });

        } catch (Throwable $e) {

            // Xóa ảnh vừa upload nếu lưu CSDL thất bại
            Storage::disk('public')->delete($coverPath);

            // Ghi nhận lỗi để phục vụ kiểm tra
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'title' => 'Không thể lưu truyện. Vui lòng thử lại.',
                ]);
        }

        return redirect()
            ->route('admin.stories.index')
            ->with('success', 'Thêm truyện thành công!');
            }

    /**
     * Display the specified resource.
     */
    public function show(Story $story)
    {
        //
    }

    public function edit(Story $story): View
    {
// Lấy danh sách thể loại hiện tại của truyện
        $story->load('genres');

// Lấy những thể loại đang hoạt động
        $genres = Genre::where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();

// Lấy danh sách ID thể loại đã được chọn
        $selectedGenres = $story->genres
            ->pluck('id')
            ->toArray();

        return view('admin.stories.edit', compact(
            'story',
            'genres',
            'selectedGenres'
        ));
    }

    public function update(Request $request, Story $story): RedirectResponse
    {
        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            'title' => ['required', 'string', 'max:255'],

            'author_name' => ['nullable', 'string', 'max:255'],

            'description' => ['required', 'string'],

            // Không bắt buộc thay đổi ảnh bìa
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            // Cho phép giữ các thể loại cũ đã ngừng hoạt động
            'genres' => ['sometimes', 'array'],

            // Chỉ cho phép lựa chọn thể loại đang hoạt động
            'genres.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('genres', 'id')
                    ->where('status', 'active'),
            ],

            // Trạng thái hiển thị
            'visibility_status' => [
                'required',
                'string',
                'in:visible,hidden',
            ],

            // Tình trạng phát hành
            'publication_status' => [
                'required',
                'string',
                'in:ongoing,completed,paused,discontinued',
            ],

        ], [
            'title.required' => 'Vui lòng nhập tên truyện.',
            'title.max' => 'Tên truyện không được vượt quá 255 ký tự.',

            'author_name.max' => 'Tên tác giả không được vượt quá 255 ký tự.',

            'description.required' => 'Vui lòng nhập mô tả truyện.',

            'cover_image.image' => 'Tệp tải lên phải là hình ảnh.',
            'cover_image.mimes' => 'Ảnh phải có định dạng JPG, JPEG, PNG hoặc WEBP.',
            'cover_image.max' => 'Ảnh bìa không được vượt quá 4MB.',

            'genres.array' => 'Danh sách thể loại không hợp lệ.',
            'genres.*.exists' => 'Thể loại không tồn tại hoặc đã ngừng hoạt động.',
            'genres.*.distinct' => 'Thể loại không được trùng lặp.',
            'genres.*.integer' => 'Mã thể loại không hợp lệ.',

            'visibility_status.required' => 'Vui lòng chọn trạng thái hiển thị.',
            'visibility_status.in' => 'Trạng thái hiển thị không hợp lệ.',

            'publication_status.required' => 'Vui lòng chọn tình trạng phát hành.',
            'publication_status.in' => 'Tình trạng phát hành không hợp lệ.',
        ]);

        // Lưu lại đường dẫn ảnh cũ
        $oldCoverPath = $story->cover_image;

        // Mặc định chưa có ảnh mới
        $newCoverPath = null;

        // Lấy những thể loại cũ đã ngừng hoạt động
        $inactiveGenreIds = $story->genres()
            ->where('genres.status', 'inactive')
            ->pluck('genres.id')
            ->toArray();

        // Gộp thể loại được chọn với thể loại cũ đã ngừng hoạt động
        $genreIds = array_unique(array_merge(
            $validated['genres'] ?? [],
            $inactiveGenreIds
        ));

        // Đảm bảo truyện có ít nhất một thể loại
        if (empty($genreIds)) {
            return back()
                ->withInput()
                ->withErrors([
                    'genres' => 'Vui lòng chọn ít nhất một thể loại.',
                ]);
        }

        // Chỉ upload ảnh khi Admin chọn ảnh mới
        if ($request->hasFile('cover_image')) {

            $newCoverPath = $request->file('cover_image')
                ->store('covers', 'public');

            // Kiểm tra upload thất bại
            if ($newCoverPath === false) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'cover_image' => 'Không thể lưu ảnh bìa mới.',
                    ]);
            }
        }

        try {
            DB::transaction(function () use (
                $story,
                $validated,
                $newCoverPath,
                $genreIds
            ) {

                // Chuẩn bị dữ liệu cập nhật
                $data = [
                    'title' => $validated['title'],
                    'author_name' => $validated['author_name'] ?? null,
                    'description' => $validated['description'],
                    'visibility_status' => $validated['visibility_status'],
                    'publication_status' => $validated['publication_status'],
                ];

                // Chỉ cập nhật đường dẫn ảnh nếu có ảnh mới
                if ($newCoverPath !== null) {
                    $data['cover_image'] = $newCoverPath;
                }

                // Cập nhật thông tin truyện
                $story->update($data);

                // Đồng bộ liên kết thể loại
                $story->genres()->sync($genreIds);

            });

        } catch (Throwable $e) {

            // Xóa ảnh mới nếu cập nhật CSDL thất bại
            if ($newCoverPath !== null) {
                Storage::disk('public')->delete($newCoverPath);
            }

            // Ghi nhận lỗi
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'title' => 'Không thể cập nhật truyện. Vui lòng thử lại.',
                ]);
        }

        // Chỉ xóa ảnh upload cũ sau khi cập nhật CSDL thành công
        // Giữ nguyên ảnh mẫu Seeder và ảnh còn được truyện khác sử dụng
        if (
            $newCoverPath !== null &&
            str_starts_with($oldCoverPath, 'covers/') &&
            ! Story::where('cover_image', $oldCoverPath)->exists()
        ) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return redirect()
            ->route('admin.stories.index')
            ->with('success', 'Cập nhật truyện thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Story $story)
    {
        //
    }
}
