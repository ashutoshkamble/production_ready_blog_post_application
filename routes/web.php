<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BlogPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('posts.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/posts/create', [BlogPostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [BlogPostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [BlogPostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [BlogPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [BlogPostController::class, 'destroy'])->name('posts.destroy');
});

Route::middleware(['throttle:posts-listing'])->group(function () {
    Route::get('/posts', [BlogPostController::class, 'index'])->name('posts.index');
});

Route::get('/posts/{post}', [BlogPostController::class, 'show'])->name('posts.show');
