<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/', [PostController::class, 'index'])->name('posts.index');
    Route::post('/', [PostController::class, 'store'])->name('posts.store');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/posts/edit/{post}', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/update/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::get('/posts/show/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::post('/posts/like/{post}', [LikeController::class, 'like'])->name('posts.like');

    Route::post('posts/comment/store', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('posts/comment/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('posts/comment/edit/{comment}', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('posts/comment/update/{comment}', [CommentController::class, 'update'])->name('comments.update');
});

require __DIR__ . '/auth.php';
