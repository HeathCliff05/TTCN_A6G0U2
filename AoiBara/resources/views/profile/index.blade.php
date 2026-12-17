@extends('layouts.public', ['title' => 'Trang cá nhân — AoiBara'])

@section('content')
    @php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
    <div class="page-wrap profile-page">
        <header class="profile-heading"><span class="eyebrow">Không gian cá nhân</span><h1>Trang cá nhân</h1><p>Thông tin, thư viện và lịch sử đọc của bạn.</p></header>
        @if (($mode ?? 'guest') !== 'reader')
            <section class="auth-required"><span class="profile-avatar" aria-hidden="true">A</span><h2>Đăng nhập để xem trang cá nhân</h2><p>Thư viện và lịch sử đọc chỉ hiển thị trong trạng thái Reader demo.</p><a class="ab-button" href="{{ route('login') }}">Đăng nhập</a></section>
        @else
            <section class="profile-summary"><span class="profile-avatar" aria-hidden="true">{{ mb_substr($profile['display_name'], 0, 1) }}</span><div><h2>{{ $profile['display_name'] }}</h2><p>{{ $profile['email'] }} <span aria-hidden="true">·</span> {{ $profile['role_label'] }}</p></div></section>
            <div class="profile-layout">
                <nav class="profile-tabs" aria-label="Khu vực tài khoản">
                    @foreach (['info' => 'Thông tin cá nhân', 'library' => 'Thư viện', 'history' => 'Lịch sử đọc'] as $key => $label)
                        <a @class(['is-active' => $tab === $key]) @if ($tab === $key) aria-current="page" @endif href="{{ route('profile', array_merge(['tab' => $key], $previewParams)) }}">{{ $label }}</a>
                    @endforeach
                </nav>
                <section class="profile-content">
                    @if ($tab === 'info')
                        <form class="profile-form" data-demo-form="profile"><h2>Thông tin cá nhân</h2><p class="demo-caption">Các thông tin dưới đây là minh họa.</p>
                            <label for="profile-name">Tên hiển thị</label><input id="profile-name" name="name" value="{{ $profile['display_name'] }}">
                            <label for="profile-email">Email</label><input id="profile-email" name="email" type="email" value="{{ $profile['email'] }}">
                            <label for="profile-about">Giới thiệu</label><textarea id="profile-about" name="about" rows="3">{{ $profile['about'] }}</textarea>
                            <button class="ab-button" type="submit">Cập nhật thông tin</button>
                        </form>
                    @elseif ($tab === 'library')
                        <div class="profile-content-heading"><h2>Thư viện truyện</h2><p>Những truyện bạn đã lưu · trạng thái mẫu trên trình duyệt này.</p></div>
                        <div class="reader-story-list" data-library-list data-library-empty="Chưa có truyện mẫu nào được lưu. Hãy mở chi tiết truyện để thêm vào thư viện.">
                            @foreach ($stories as $story)
                                <article class="reader-story-row" data-library-story="{{ $story['slug'] }}">
                                    <a href="{{ route('story.show', array_merge(['story' => $story['slug']], $previewParams)) }}"><x-stories.cover :story="$story" modifier="reader-list-cover" /></a>
                                    <div><h3><a href="{{ route('story.show', array_merge(['story' => $story['slug']], $previewParams)) }}">{{ $story['title'] }}</a></h3><p>{{ $story['credit_name'] }} · {{ $story['genre'] }}</p><span class="demo-caption">Truyện mẫu</span></div>
                                    <button class="ab-button ab-button--quiet" type="button" data-library-remove="{{ $story['slug'] }}">Bỏ lưu</button>
                                </article>
                            @endforeach
                        </div>
                        <div class="empty-state" data-library-empty-state hidden>Chưa có truyện mẫu nào được lưu. Hãy mở chi tiết truyện để thêm vào thư viện.</div>
                    @else
                        <div class="profile-content-heading"><h2>Lịch sử đọc</h2><p>Chương gần nhất của mỗi truyện · dữ liệu minh họa.</p></div>
                        <div class="reader-story-list">
                            @foreach ($history as $item)
                                @php($story = $item['story'])
                                <article class="reader-story-row">
                                    <a href="{{ route('story.show', array_merge(['story' => $story['slug']], $previewParams)) }}"><x-stories.cover :story="$story" modifier="reader-list-cover" /></a>
                                    <div><h3><a href="{{ route('chapter.show', array_merge(['story' => $story['slug'], 'chapter' => $item['chapter']], $previewParams)) }}">{{ $story['title'] }}</a></h3><p>Chương {{ $item['chapter'] }} · Đọc gần nhất {{ $item['read_ago'] }}</p><div class="progress-label">Tiến độ mẫu · {{ $item['progress_sample'] }}%</div></div>
                                    <a class="ab-button ab-button--quiet" href="{{ route('chapter.show', array_merge(['story' => $story['slug'], 'chapter' => $item['chapter']], $previewParams)) }}">Đọc tiếp</a>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        @endif
    </div>
@endsection
