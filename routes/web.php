<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;

// ==================
// Public Routes
// ==================
Route::get('/', [PostController::class, 'index'])->name('home');

// ==================
// Auth Routes (Breeze)
// ==================
require __DIR__.'/auth.php';

// ==================
// Authenticated Routes
// ==================
Route::middleware('auth')->group(function () {

    // Dashboard - role based
    Route::get('/dashboard', function () {
        $stats = [];

        if (auth()->user()->isAdmin()) {
            $stats = [
                'total_users'    => User::count(),
                'total_posts'    => Post::count(),
                'total_comments' => Comment::count(),
            ];
        }

        return view('dashboard', compact('stats'));

    })->middleware('verified')->name('dashboard');

    // Profile (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Likes
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like');

    // Author & Admin - Post management
    Route::middleware('role:author,admin')->group(function () {
        Route::resource('posts', PostController::class)->except(['index', 'show']);
    });

    // Admin only
    Route::middleware('role:admin')
         ->prefix('admin')
         ->name('admin.')
         ->group(function () {
             Route::resource('users', UserController::class);
             Route::resource('categories', CategoryController::class);
             Route::resource('tags', TagController::class);
         });
});

Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
