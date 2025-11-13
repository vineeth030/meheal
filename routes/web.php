<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'home'])->name('home');
Route::get('/subscribe', [PostController::class, 'viewSubscribe'])->name('newsletter.subscribe.view');
Route::post('/subscribe', [PostController::class, 'subscribe'])->middleware(['register'])->name('newsletter.subscribe.store');
Route::get('/blog', [PostController::class, 'index'])->name('posts.index');
Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('posts.show');
