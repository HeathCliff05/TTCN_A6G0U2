@extends('layouts.public', ['title' => 'Khám phá truyện — AoiBara'])
@section('content')
<div class="page-wrap discovery-page">
    <header class="discovery-heading">
        <span class="eyebrow">Tìm câu chuyện của bạn</span>
        <h1>Khám phá truyện</h1>
        <p>Tìm theo tên, tác giả và các bộ lọc.</p>
    </header>
    @php
        $statusLabels = ['ongoing' => 'Đang phát hành', 'completed' => 'Hoàn thành', 'paused' => 'Tạm ngừng', 'discontinued' => 'Ngừng phát hành'];
        $timeLabels = ['today' => 'Hôm nay', '7days' => '7 ngày gần nhất', '30days' => '30 ngày gần nhất', '1year' => '1 năm gần nhất'];
    @endphp
    <form class="discovery-search" action="{{ route('stories.index') }}" method="GET" role="search">
        @foreach(['genre','min_chapters','max_chapters','publication_status','release_time'] as $key)
            @if(request()->filled($key)) <input type="hidden" name="{{ $key }}" value="{{ request()->query($key) }}"> @endif
        @endforeach
        <span class="discovery-search__icon" aria-hidden="true">⌕</span>
        <input type="search" name="keyword" value="{{ request()->query('keyword') }}" maxlength="255" placeholder="Nhập tên truyện hoặc tác giả..." aria-label="Tìm truyện">
        <button class="ab-button" type="submit">Tìm kiếm</button>
    </form>
    @error('keyword') <p class="field-error">{{ $message }}</p> @enderror
    <div class="discovery-layout">
        <aside class="filter-panel" data-filter-panel>
            <button class="filter-panel__toggle" type="button" data-filter-toggle aria-expanded="false" aria-controls="filter-panel-content"><span><strong>Bộ lọc</strong><small>Thể loại, số chương, trạng thái</small></span><span aria-hidden="true">⌄</span></button>
            <div class="filter-panel__content" id="filter-panel-content">
                <form action="{{ route('stories.index') }}" method="GET">
                    <input type="hidden" name="keyword" value="{{ request()->query('keyword') }}">
                    <fieldset class="filter-group">
                        <legend>Thể loại</legend>
                        <div class="genre-filter-list">
                            <label class="filter-option"><input type="radio" name="genre" value="" @checked(!request()->filled('genre'))> <span>Tất cả</span></label>
                            @foreach($genres as $genre)
                                <label class="filter-option"><input type="radio" name="genre" value="{{ $genre->id }}" @checked((string)request('genre') === (string)$genre->id)> <span>{{ $genre->name }}</span></label>
                            @endforeach
                        </div>
                        @error('genre') <small class="field-error">{{ $message }}</small> @enderror
                    </fieldset>
                    <fieldset class="filter-group">
                        <legend>Số chương đã đăng</legend>
                        <div class="range-fields">
                            <label>Từ <input type="number" name="min_chapters" min="0" step="1" value="{{ request('min_chapters') }}" placeholder="0"></label>
                            <label>Đến <input type="number" name="max_chapters" min="0" step="1" value="{{ request('max_chapters') }}" placeholder="Không giới hạn"></label>
                        </div>
                        @foreach(['min_chapters','max_chapters'] as $key)
                            @error($key) <small class="field-error">{{ $message }}</small> @enderror
                        @endforeach
                    </fieldset>
                    <fieldset class="filter-group">
                        <legend>Trạng thái</legend>
                        <select name="publication_status" aria-label="Trạng thái">
                            <option value="">Tất cả trạng thái</option>
                            @foreach($statusLabels as $value => $label)<option value="{{ $value }}" @selected(request('publication_status') === $value)>{{ $label }}</option>@endforeach
                        </select>
                        @error('publication_status') <small class="field-error">{{ $message }}</small> @enderror
                    </fieldset>
                    <fieldset class="filter-group">
                        <legend>Ngày đăng truyện</legend>
                        <select name="release_time" aria-label="Ngày đăng truyện">
                            <option value="">Tất cả thời gian</option>
                            @foreach($timeLabels as $value => $label)<option value="{{ $value }}" @selected(request('release_time') === $value)>{{ $label }}</option>@endforeach
                        </select>
                        @error('release_time') <small class="field-error">{{ $message }}</small> @enderror
                    </fieldset>
                    <button class="ab-button filter-apply" type="submit">Áp dụng lọc</button>
                    <a class="filter-clear" href="{{ route('stories.index', request()->filled('keyword') ? ['keyword' => request('keyword')] : []) }}">Xóa bộ lọc</a>
                </form>
            </div>
        </aside>
        <section class="discovery-results" aria-labelledby="results-heading">
            <div class="results-toolbar"><div><h2 id="results-heading">Kết quả phù hợp</h2><p>{{ $stories->total() }} truyện</p></div></div>
            @forelse($stories as $story)
                @if($loop->first)<div class="discovery-result-list">@endif
                <a class="discovery-result" href="{{ route('stories.show', $story) }}">
                    @include('components.stories.model-cover', ['modifier' => 'discovery-result__cover'])
                    <span class="discovery-result__body">
                        <strong class="discovery-result__title">{{ $story->title }}</strong>
                        <span class="discovery-result__credit">{{ $story->author_name ?: 'Chưa cập nhật tác giả' }} · {{ $story->genres->pluck('name')->implode(', ') }}</span>
                        @include('components.stories.status', ['status' => $story->publication_status])
                        <span class="discovery-result__summary">{{ $story->description }}</span>
                        <small class="discovery-result__metadata">{{ $story->chapters_count }} chương</small>
                    </span>
                    <span class="discovery-result__arrow" aria-hidden="true">›</span>
                </a>
                @if($loop->last)</div>@endif
            @empty
                <div class="discovery-empty" role="status"><h3>Chưa tìm thấy truyện phù hợp</h3><p>Thử từ khóa khác hoặc xóa bộ lọc.</p><a class="ab-button" href="{{ route('stories.index') }}">Xóa tìm kiếm và bộ lọc</a></div>
            @endforelse
            @if($stories->hasPages())
                <nav class="discovery-pagination" aria-label="Phân trang">
                    @unless($stories->onFirstPage())<a class="ab-button ab-button--quiet" href="{{ $stories->previousPageUrl() }}">← Trước</a>@endunless
                    <span>Trang {{ $stories->currentPage() }} / {{ $stories->lastPage() }}</span>
                    @if($stories->hasMorePages())<a class="ab-button ab-button--quiet" href="{{ $stories->nextPageUrl() }}">Tiếp →</a>@endif
                </nav>
            @endif
        </section>
    </div>
</div>
@endsection
