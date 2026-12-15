<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Chapter;
use App\Models\Story;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Database\UniqueConstraintViolationException;

class ChapterController extends Controller
{
    /**
     * Hiển thị thông tin truyện và danh sách chương.
     */
    public function index(Story $story): View
    {
// Lấy danh sách thể loại và người tạo truyện
        $story->load(['genres', 'creator']);

// Lấy danh sách chương thuộc truyện hiện tại
        $chapters = $story->chapters()
            ->orderBy('chapter_number', 'asc')
            ->get();

        return view('admin.chapters.index', compact(
            'story',
            'chapters'
        ));
    }

    /**
     * Hiển thị form thêm chương mới.
     */
    public function create(Story $story): View
    {
        // Gợi ý số chương tiếp theo
        $nextChapterNumber = ($story->chapters()
            ->max('chapter_number') ?? 0) + 1;

        return view('admin.chapters.create', compact(
            'story',
            'nextChapterNumber'
        ));
    }

    /**
     * Lưu chương mới vào cơ sở dữ liệu.
     */
    public function store(Request $request, Story $story): RedirectResponse
    {
        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            // Số chương không được trùng trong cùng một truyện
            'chapter_number' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
                Rule::unique('chapters', 'chapter_number')
                    ->where('story_id', $story->id),
            ],

            // Tiêu đề chương
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            // Nội dung chương
            'content' => [
                'required',
                'string',
            ],

            // Phân biệt chương miễn phí và VIP
            'is_vip' => [
                'required',
                'boolean',
            ],

            // Chỉ kiểm tra giá xu khi chương là VIP
            'coin_price' => [
                'exclude_if:is_vip,0',
                'required_if:is_vip,1',
                'integer',
                'min:1',
            ],

            // Trạng thái chương
            'status' => [
                'required',
                'string',
                'in:published,hidden',
            ],

        ], [
            'chapter_number.required' => 'Vui lòng nhập số chương.',
            'chapter_number.integer' => 'Số chương phải là số nguyên.',
            'chapter_number.min' => 'Số chương phải lớn hơn 0.',
            'chapter_number.max' => 'Số chương vượt quá giới hạn cho phép.',
            'chapter_number.unique' => 'Số chương này đã tồn tại trong truyện.',

            'title.required' => 'Vui lòng nhập tiêu đề chương.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',

            'content.required' => 'Vui lòng nhập nội dung chương.',

            'is_vip.required' => 'Vui lòng chọn loại chương.',
            'is_vip.boolean' => 'Loại chương không hợp lệ.',

            'coin_price.required_if' => 'Vui lòng nhập giá xu cho chương VIP.',
            'coin_price.integer' => 'Giá xu phải là số nguyên.',
            'coin_price.min' => 'Giá chương VIP phải lớn hơn 0.',

            'status.required' => 'Vui lòng chọn trạng thái chương.',
            'status.in' => 'Trạng thái chương không hợp lệ.',
        ]);

        try {

            // Tạo chương thông qua quan hệ với truyện
            $story->chapters()->create([
                'chapter_number' => $validated['chapter_number'],
                'title' => $validated['title'],
                'content' => $validated['content'],
                'is_vip' => $validated['is_vip'],

                // Chương miễn phí luôn có giá bằng 0
                'coin_price' => $validated['is_vip']
                    ? $validated['coin_price']
                    : 0,

                // Chương mới chưa có lượt xem
                'views_count' => 0,

                'status' => $validated['status'],
            ]);

        } catch (UniqueConstraintViolationException $e) {

            // Xử lý trường hợp hai yêu cầu cùng tạo một số chương
            return back()
                ->withInput()
                ->withErrors([
                    'chapter_number' => 'Số chương này đã tồn tại trong truyện.',
                ]);
        }

        return redirect()
            ->route('admin.stories.chapters.index', $story)
            ->with('success', 'Thêm chương thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Chapter $chapter)
    {
        //
    }

    /**
     * Hiển thị form chỉnh sửa chương.
     */
    public function edit(Story $story, Chapter $chapter): View
    {
        return view('admin.chapters.edit', compact(
            'story',
            'chapter'
        ));
    }

    /**
     * Cập nhật thông tin chương.
     */
    public function update(
        Request $request,
        Story $story,
        Chapter $chapter
    ): RedirectResponse
    {
        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            // Kiểm tra trùng số chương, bỏ qua chương hiện tại
            'chapter_number' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
                Rule::unique('chapters', 'chapter_number')
                    ->where('story_id', $story->id)
                    ->ignore($chapter),
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'content' => [
                'required',
                'string',
            ],

            'is_vip' => [
                'required',
                'boolean',
            ],

            // Chỉ yêu cầu giá xu đối với chương VIP
            'coin_price' => [
                'exclude_if:is_vip,0',
                'required_if:is_vip,1',
                'integer',
                'min:1',
            ],

            'status' => [
                'required',
                'string',
                'in:published,hidden',
            ],

        ], [
            'chapter_number.required' => 'Vui lòng nhập số chương.',
            'chapter_number.integer' => 'Số chương phải là số nguyên.',
            'chapter_number.min' => 'Số chương phải lớn hơn 0.',
            'chapter_number.max' => 'Số chương vượt quá giới hạn cho phép.',
            'chapter_number.unique' => 'Số chương này đã tồn tại trong truyện.',

            'title.required' => 'Vui lòng nhập tiêu đề chương.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',

            'content.required' => 'Vui lòng nhập nội dung chương.',

            'is_vip.required' => 'Vui lòng chọn loại chương.',
            'is_vip.boolean' => 'Loại chương không hợp lệ.',

            'coin_price.required_if' => 'Vui lòng nhập giá xu cho chương VIP.',
            'coin_price.integer' => 'Giá xu phải là số nguyên.',
            'coin_price.min' => 'Giá chương VIP phải lớn hơn 0.',

            'status.required' => 'Vui lòng chọn trạng thái chương.',
            'status.in' => 'Trạng thái chương không hợp lệ.',
        ]);

        try {

            // Cập nhật chương, giữ nguyên truyện sở hữu và lượt xem
            $chapter->update([
                'chapter_number' => $validated['chapter_number'],
                'title' => $validated['title'],
                'content' => $validated['content'],
                'is_vip' => $validated['is_vip'],

                // Chuyển sang miễn phí thì giá xu luôn bằng 0
                'coin_price' => $validated['is_vip']
                    ? $validated['coin_price']
                    : 0,

                'status' => $validated['status'],
            ]);

        } catch (UniqueConstraintViolationException $e) {

            // Xử lý trường hợp trùng số chương khi cập nhật đồng thời
            return back()
                ->withInput()
                ->withErrors([
                    'chapter_number' => 'Số chương này đã tồn tại trong truyện.',
                ]);
        }

        return redirect()
            ->route('admin.stories.chapters.index', $story)
            ->with('success', 'Cập nhật chương thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chapter $chapter)
    {
        //
    }
}
