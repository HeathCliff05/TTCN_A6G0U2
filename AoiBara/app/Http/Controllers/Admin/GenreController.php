<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class GenreController extends Controller
{

    public function index(): View
    {
        $genres = Genre::withCount('stories')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.genres.index', compact('genres'));
    }


    public function create(): View
    {
        return view('admin.genres.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:genres,name'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ], [
            'name.required' => 'Vui lòng nhập tên thể loại.',
            'name.max' => 'Tên thể loại không được vượt quá 100 ký tự.',
            'name.unique' => 'Thể loại này đã tồn tại.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);

        Genre::create($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Thêm thể loại thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Genre $genre)
    {
        //
    }

        public function edit(Genre $genre): View
    {
        return view('admin.genres.edit', compact('genre'));
    }

        public function update(Request $request, Genre $genre): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('genres', 'name')->ignore($genre),
            ],
            'status' => ['required', 'string', 'in:active,inactive'],
        ], [
            'name.required' => 'Vui lòng nhập tên thể loại.',
            'name.max' => 'Tên thể loại không được vượt quá 100 ký tự.',
            'name.unique' => 'Thể loại này đã tồn tại.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ]);

        $genre->update($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Cập nhật thể loại thành công!');
    }


    public function destroy(Genre $genre): RedirectResponse
    {
        return DB::transaction(function () use ($genre) {

            $current = Genre::lockForUpdate()
                ->findOrFail($genre->id);

            if ($current->stories()->exists()) {
                return redirect()
                    ->route('admin.genres.index')
                    ->with('error', 'Không thể xóa thể loại đang có truyện.');
            }

            $current->delete();

            return redirect()
                ->route('admin.genres.index')
                ->with('success', 'Xóa thể loại thành công!');
        });
    }
}
