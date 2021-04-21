<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminMangasController;
use App\Models\Manga;

$admin_view = function () {
    return view('admin.index');
};

Route::get("/", [HomeController::class, 'index'])->name('home');
Auth::routes();
Route::middleware(['auth', 'is_admin'])->group(function () {
    global $admin_view;
    Route::view('admin', 'admin.index')->name('admin.dashboard');
    Route::resource('admin/manga', AdminMangasController::class)->names([
        'index' => 'admin.mangas',
        'create' => 'admin.mangas.create',
        'store' => 'admin.mangas.save',
        'show' => 'admin.mangas.single',
        'edit' => 'admin.mangas.edit',
        'update' => 'admin.mangas.update',
        'destroy' => 'admin.mangas.delete'
    ])->parameters(['mangas' => 'manga']);
    // Route::get('admin/post/create', function () {})->name('admin.post');
    // Route::view('admin/{p}', 'admin.index');
    // Route::get('admin/posts/{post}', function (Manga $manga) {
    // })->name('admin.posts.show');
    // Route::view('admin/posts', 'admin.index')->name('admin.posts.index');
    // Route::view('admin/categories', 'admin.index')->name('admin.categories');
    // Route::view('admin/config', 'admin.index')->name('admin.settings');
});
