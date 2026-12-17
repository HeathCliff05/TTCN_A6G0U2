@extends('layouts.admin', ['title' => $pageTitle . ' — Quản trị AoiBara', 'active' => $active, 'sectionLabel' => $pageTitle])

@section('content')
    <header class="admin-page-heading"><div><span class="eyebrow">KHU VỰC QUẢN TRỊ</span><h1>{{ $pageTitle }}</h1><p>{{ $pageDescription }}</p></div></header>
    <section class="admin-empty-state"><span aria-hidden="true">◇</span><h2>Feature này sẽ được làm rõ tiếp</h2><p>Điều hướng đã sẵn sàng; nội dung sẽ được bổ sung theo spec riêng.</p><a class="ab-button ab-button--quiet" href="{{ route('admin.dashboard') }}">← Về Dashboard</a></section>
@endsection
