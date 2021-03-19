<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get("/", [HomeController::class, "root"])->name("root");
Auth::routes();
Route::get("/home", [HomeController::class, "index"])->name("home");
