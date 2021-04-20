<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Models\Manga;

$admin_view = function () {
    return view('admin.index');
};

Route::get("/", [HomeController::class, 'index'])->name('home');
Auth::routes();
Route::middleware(['auth', 'is_admin'])->group(function () {
    global $admin_view;
    Route::view('admin', 'admin.index')->name('admin.dashboard');
    Route::get('admin/post/create', $admin_view)->name('admin.posts.create');
    // Route::get('admin/post/create', function () {})->name('admin.post');
    // Route::view('admin/{p}', 'admin.index');
    // Route::get('admin/posts/{post}', function (Manga $manga) {
    // })->name('admin.posts.show');
    // Route::view('admin/posts', 'admin.index')->name('admin.posts.index');
    // Route::view('admin/categories', 'admin.index')->name('admin.categories');
    // Route::view('admin/config', 'admin.index')->name('admin.settings');
});
