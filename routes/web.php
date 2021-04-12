<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;

Route::get("/", [HomeController::class, 'index'])->name('home');
Auth::routes();
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('admin', function () {
        return 'Only admins are allowed!';
    });
});
