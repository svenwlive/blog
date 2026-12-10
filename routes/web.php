<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::view('/buttons', 'buttons')->name('buttons');
Route::view('/button-test', 'button-test')->name('button-test');
Route::get('/posts/{post}', [PublicController::class, 'show'])->name('posts.show');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('posts', PostController::class);
});

require __DIR__.'/auth.php';
