<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);
    Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'edit', 'update']);
});

Route::resource('articles', ArticleController::class)->only(['index', 'show']);
Route::resource('users', UserController::class)->only(['show']);
