@extends('layouts.public', ['title' => 'Thông báo — AoiBara'])

@section('content')
    @php($previewParams = ($mode ?? 'guest') === 'reader' ? ['preview' => 'reader'] : [])
    <div class="page-wrap notifications-page">
        <header class="profile-heading"><span class="eyebrow">Cập nhật dành cho bạn</span><h1>Thông báo</h1><p>Chương mới từ những truyện đang theo dõi.</p></header>
        @if (($mode ?? 'guest') !== 'reader')
            <section class="auth-required"><span class="profile-avatar" aria-hidden="true">✦</span><h2>Đăng nhập để xem thông báo</h2><p>Thông báo cá nhân chỉ có trong trạng thái Reader demo.</p><a class="ab-button" href="{{ route('login') }}">Đăng nhập</a></section>
        @else
            <div class="notification-list">
                @foreach ($notifications as $notice)
                    @php($story = $notice['story'])
                    <a class="notification-row {{ $notice['is_new_sample'] ? 'is-unread' : '' }}" href="{{ route('story.show', array_merge(['story' => $story['slug']], $previewParams)) }}">
                        <span class="notification-state">{{ $notice['is_new_sample'] ? 'Mới · mẫu' : 'Đã đọc · mẫu' }}</span>
                        <span class="notification-copy"><strong>Chương mới: {{ $story['title'] }}</strong><span>{{ $story['credit_name'] }} vừa cập nhật chương {{ $notice['chapter'] }}.</span><small>{{ $notice['received_ago'] }}</small></span>
                        <span class="notification-arrow" aria-hidden="true">→</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
