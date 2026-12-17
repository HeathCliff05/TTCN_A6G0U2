@extends('layouts.admin', ['title' => ($chapter ? 'Sửa chương' : 'Thêm chương') . ' — AoiBara', 'active' => 'chapters', 'sectionLabel' => 'Quản lý chương'])

@section('content')
    <header class="admin-page-heading"><div><span class="eyebrow">NỘI DUNG / CHƯƠNG</span><h1>{{ $chapter ? 'Sửa chương mẫu' : 'Thêm chương' }}</h1><p>Biểu mẫu minh họa, chưa lưu hoặc cấp quyền đọc.</p></div><a class="ab-button ab-button--quiet" href="{{ route('admin.chapters.index') }}">← Danh sách chương</a></header>
    <form class="admin-form-card" data-demo-form="admin">
        <div class="admin-form-grid"><label>Truyện
    <select name="story_slug" id="chapter-story" required>
        <option value="">Chọn truyện mẫu</option>

        @foreach ($stories as $story)
            <option
                value="{{ $story['slug'] }}"
                @selected(($chapter['story_slug'] ?? $selectedStory) === $story['slug'])
            >
                {{ $story['title'] }}
            </option>
        @endforeach
    </select>
</label>
            <label>Số chương
    <input
        name="number"
        id="chapter-number"
        type="number"
        min="1"
        value="{{ $chapter['number'] ?? '' }}"
        placeholder="Ví dụ: 1"
    >

    <small id="chapter-number-hint">
        Chọn truyện để xem số chương gợi ý.
    </small>
</label>
            <label class="admin-form-wide">Tên chương<input name="title" value="{{ $chapter['title'] ?? '' }}" placeholder="Nhập tiêu đề chương"></label>
            <fieldset class="admin-form-wide"><legend>Quyền đọc · lựa chọn mẫu</legend><label class="admin-radio"><input type="radio" name="access" value="free" @checked(($chapter['access_sample'] ?? '') !== 'VIP · mẫu')> Miễn phí</label><label class="admin-radio"><input type="radio" name="access" value="vip" @checked(($chapter['access_sample'] ?? '') === 'VIP · mẫu')> VIP</label></fieldset>
            <label>Giá xu<input name="coin_price" type="number" min="0" placeholder="Chỉ áp dụng khi chọn VIP"></label>
            <label>Hiển thị · mẫu<select name="visibility"><option>Đang hiển thị</option><option>Ẩn</option><option>Ngừng phát hành</option></select></label>
        </div>
        <div class="admin-form-actions"><a class="ab-button ab-button--quiet" href="{{ route('admin.chapters.index') }}">Hủy</a><button class="ab-button" type="submit">{{ $chapter ? 'Lưu thay đổi' : 'Tạo chương' }} · demo</button></div>
        <p class="admin-disclaimer">Giá, trạng thái, ràng buộc và cập nhật chương chưa được lưu; các quy tắc này cần hợp đồng Backend.</p>
    </form>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const storySelect = document.querySelector('#chapter-story');
    const numberInput = document.querySelector('#chapter-number');
    const hint = document.querySelector('#chapter-number-hint');

    const chapters = @json($chapters);

    function suggestNextNumber() {
        const slug = storySelect.value;

        if (!slug) {
            hint.textContent = 'Chọn truyện để xem số chương gợi ý.';
            return;
        }

        const numbers = chapters
            .filter(chapter => chapter.story_slug === slug)
            .map(chapter => Number(chapter.number))
            .filter(number => Number.isFinite(number) && number > 0);

        const nextNumber = numbers.length
            ? Math.max(...numbers) + 1
            : 1;

        hint.textContent =
            `Số chương tiếp theo được gợi ý: ${nextNumber}`;

        if (!numberInput.value) {
            numberInput.value = nextNumber;
        }
    }

    storySelect.addEventListener('change', function () {
        numberInput.value = '';
        suggestNextNumber();
    });

    suggestNextNumber();
});
</script>
@endsection
