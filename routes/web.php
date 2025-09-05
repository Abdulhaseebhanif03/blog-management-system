<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// ======= Public Routes (Guest) =======
Route::get('/', function () { return view('welcome'); });

// Guest → sirf non-featured
Route::get('/posts/nonfeatured', [PostController::class, 'nonFeatured'])->name('posts.nonfeatured');

// Guest + logged-in → featured posts
Route::get('/posts/featured', [PostController::class, 'featured'])->name('posts.featured');

// ======= Authenticated Routes =======
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // All approved posts (logged-in users)
    Route::get('/posts/all', [PostController::class, 'allPosts'])->name('posts.all');

    // Add comment & Like (logged-in users)
    Route::post('/posts/{post}/comment', [PostController::class, 'comment'])->name('posts.comment');
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
});

// ======= Author Routes =======
Route::middleware(['auth', 'role:author'])->group(function () {
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');
    Route::get('/author/posts', [PostController::class, 'myPosts'])->name('author.posts'); // Author's posts
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

// ======= Admin Routes =======
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users management
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/{user}/assignRole', [UserController::class, 'assignRole'])->name('admin.users.assignRole');

    // Posts management
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/pending', [PostController::class, 'pending'])->name('posts.pending');
    Route::post('/posts/{post}/approve', [PostController::class, 'approve'])->name('posts.approve');
});

// ===================== Auth Routes (Laravel Breeze/Jetstream) ===================== //
require __DIR__.'/auth.php';
