<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\likesController;
use App\Http\Controllers\commentController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public routes
Route::get('/users', [UserController::class, 'index']);
Route::get('/home', function(){
    return view('home');
})->name('home');
Route::get('/about', function(){
    return view('about');
});
Route::get('/contact', function(){
    return view('contact');
});

// Post routes
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/my-posts', [PostController::class, 'userPosts'])->name('posts.user-posts');
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('/posts/{post}/share', [PostController::class, 'share'])->name('posts.share');

// Authenticated post routes
Route::middleware('auth')->group(function () {
    // Post management
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Likes routes
    Route::post('/posts/{post}/likes', [likesController::class, 'store'])->name('likes.store');
    Route::delete('/posts/{post}/likes', [likesController::class, 'destroy'])->name('likes.destroy');
    Route::post('/posts/{post}/likes/toggle', [likesController::class, 'toggle'])->name('likes.toggle');

    // Comments routes
    Route::post('/posts/{post}/comments', [commentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{comment}', [commentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [commentController::class, 'destroy'])->name('comments.destroy');
});
