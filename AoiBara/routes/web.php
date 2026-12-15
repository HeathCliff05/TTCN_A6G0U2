<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\ChapterController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {

    // Đăng ký
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    // Đăng nhập
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

// Đăng xuất
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // UC-15: Quản lý thể loại
        Route::resource('genres', GenreController::class)
            ->except('show');

        // UC-13: Quản lý truyện
        // Không xóa truyện, sử dụng trạng thái ẩn
        Route::resource('stories', StoryController::class)
            ->except(['show', 'destroy']);

        // UC-14: Quản lý chương theo từng truyện
        Route::resource('stories.chapters', ChapterController::class)
            ->except(['show', 'destroy'])
            ->scoped();

    });
