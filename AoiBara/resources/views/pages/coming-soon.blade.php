@extends('layouts.public')

@section('content')
    <div class="page-wrap">
        <section class="coming-soon" aria-labelledby="coming-soon-title">
            <span class="eyebrow">Đang được chuẩn bị</span>
            <h1 id="coming-soon-title">{{ $pageTitle }}</h1>
            <p>{{ $pageDescription ?? 'Giao diện chức năng này sẽ được xây dựng trong feature tiếp theo.' }}</p>
            @if (request('q'))
                <p>Từ khóa tìm kiếm minh họa: <strong>{{ request('q') }}</strong></p>
            @endif
            <a class="ab-button" href="{{ route('home') }}">Về trang chủ</a>
        </section>
    </div>
@endsection
