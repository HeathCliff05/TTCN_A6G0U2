@extends('layouts.public', ['title' => 'Khám phá truyện — AoiBara'])

@section('content')
    @php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
    @php($stateParams = array_merge($filters, $previewParams))
    <div class="page-wrap discovery-page">
        <header class="discovery-heading">
            <span class="eyebrow">Tìm câu chuyện của bạn</span>
            <h1>Khám phá truyện</h1>
            <p>Tra cứu và lọc những câu chuyện trong bộ sưu tập minh họa.</p>
        </header>

        <form class="discovery-search" action="{{ route('discovery') }}" method="get" role="search">
            @if ($previewParams)
                <input type="hidden" name="preview" value="reader">
            @endif
            @foreach (['genre', 'length', 'status', 'sort'] as $key)
                @if (!empty($filters[$key]) && !in_array($filters[$key], ['all', 'newest'], true))
                    <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}">
                @endif
            @endforeach
            @if ($filters['vip']) <input type="hidden" name="vip" value="1"> @endif
            <span class="discovery-search__icon" aria-hidden="true">⌕</span>
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nhập tên truyện hoặc người viết..." aria-label="Tìm truyện theo tên hoặc người viết">
            <button class="ab-button" type="submit">Tìm kiếm</button>
        </form>

        <div class="discovery-layout">
            <aside class="filter-panel" data-filter-panel>
                <button class="filter-panel__toggle" type="button" aria-expanded="false" aria-controls="filter-panel-content" data-filter-toggle>
                    <span><strong>Bộ lọc</strong><small>Thể loại, độ dài, trạng thái</small></span>
                    <span aria-hidden="true">⌄</span>
                </button>

                <div class="filter-panel__content" id="filter-panel-content">
                    <form action="{{ route('discovery') }}" method="get" data-filter-form>
                        @if ($previewParams)
                            <input type="hidden" name="preview" value="reader">
                        @endif
                        <input type="hidden" name="q" value="{{ $filters['q'] }}">
                        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

                        <fieldset class="filter-group">
                            <legend>Độ dài <span>(mẫu)</span></legend>
                            @foreach ([['all', 'Mọi độ dài'], ['short', '1–10 chương'], ['medium', '11–50 chương'], ['long', 'Trên 50 chương']] as [$value, $label])
                                <label class="filter-option"><input type="radio" name="length" value="{{ $value }}" @checked($filters['length'] === $value)> <span>{{ $label }}</span></label>
                            @endforeach
                        </fieldset>

                        <fieldset class="filter-group">
                            <legend>Trạng thái <span>(mẫu)</span></legend>
                            @foreach ([['all', 'Tất cả'], ['ongoing', 'Đang ra'], ['completed', 'Hoàn thành']] as [$value, $label])
                                <label class="filter-option"><input type="radio" name="status" value="{{ $value }}" @checked($filters['status'] === $value)> <span>{{ $label }}</span></label>
                            @endforeach
                            <label class="filter-option"><input type="checkbox" name="vip" value="1" @checked($filters['vip'])> <span>Chỉ truyện có chương VIP</span></label>
                        </fieldset>

                        <fieldset class="filter-group">
                            <legend>Thể loại</legend>
                            <div class="genre-filter-list">
                                <label class="filter-option"><input type="radio" name="genre" value="" @checked($filters['genre'] === '')> <span>Tất cả</span></label>
                                @foreach ($genres as $genre)
                                    <label class="filter-option"><input type="radio" name="genre" value="{{ $genre }}" @checked($filters['genre'] === $genre)> <span>{{ $genre }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>

                        <button class="ab-button filter-apply" type="submit">Áp dụng lọc</button>
                        <a class="filter-clear" href="{{ route('discovery', $previewParams) }}">Xóa bộ lọc</a>
                    </form>
                </div>
            </aside>

            <section class="discovery-results" aria-labelledby="results-heading">
                <div class="results-toolbar">
                    <div>
                        <h2 id="results-heading">Kết quả phù hợp</h2>
                        <p>{{ $total }} truyện mẫu</p>
                    </div>
                    <form action="{{ route('discovery') }}" method="get" class="sort-form">
                        @foreach ($stateParams as $key => $value)
                            @if ($key !== 'sort' && $value !== '' && $value !== false)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                        @endforeach
                        <label for="discovery-sort">Sắp xếp</label>
                        <select id="discovery-sort" name="sort" data-auto-submit>
                            <option value="newest" @selected($filters['sort'] === 'newest')>Mới cập nhật</option>
                            <option value="popular" @selected($filters['sort'] === 'popular')>Phổ biến · mẫu</option>
                            <option value="title" @selected($filters['sort'] === 'title')>Tên truyện A–Z</option>
                        </select>
                    </form>
                </div>

                @if ($results)
                    <div class="discovery-result-list">
                        @foreach ($results as $story)
                            <x-discovery.story-result :story="$story" :mode="$mode" />
                        @endforeach
                    </div>

                    @if ($totalPages > 1)
                        @php($previousParams = array_merge($stateParams, ['page' => $page - 1]))
                        @php($nextParams = array_merge($stateParams, ['page' => $page + 1]))
                        <nav class="discovery-pagination" aria-label="Phân trang kết quả">
                            @if ($page > 1)
                                <a class="ab-button ab-button--quiet" href="{{ route('discovery', $previousParams) }}">← Trước</a>
                            @else
                                <span class="ab-button ab-button--quiet is-disabled" aria-disabled="true">← Trước</span>
                            @endif
                            <span>Trang {{ $page }} / {{ $totalPages }}</span>
                            @if ($page < $totalPages)
                                <a class="ab-button ab-button--quiet" href="{{ route('discovery', $nextParams) }}">Tiếp →</a>
                            @else
                                <span class="ab-button ab-button--quiet is-disabled" aria-disabled="true">Tiếp →</span>
                            @endif
                        </nav>
                    @endif
                @else
                    <div class="discovery-empty" role="status">
                        <span class="discovery-empty__icon" aria-hidden="true">⌕</span>
                        <h3>Chưa tìm thấy truyện phù hợp</h3>
                        <p>Thử từ khóa khác hoặc xóa bộ lọc để xem lại danh sách.</p>
                        <a class="ab-button" href="{{ route('discovery', $previewParams) }}">Xóa tìm kiếm và bộ lọc</a>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
