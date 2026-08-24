<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/posts', [SiteController::class, 'posts'])->name('posts.index');
Route::get('/posts/{slug}', [SiteController::class, 'post'])->name('posts.show');
Route::get('/pages/{slug}', [SiteController::class, 'page'])->name('pages.show');
Route::get('/files/{file}', [SiteController::class, 'file'])
    ->whereNumber('file')
    ->name('files.show');
