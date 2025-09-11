<?php

use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\ControllerMiddlewareOptions;
use Illuminate\Routing\MiddlewareNameResolver;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminController;

// Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
//      ->name('password.request');

// Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
//      ->name('password.email');




// ---------- Public (guest) ----------
Route::get('/', fn () => view('welcome'));
Route::get('/posts/nonfeatured', [PostController::class, 'nonFeatured'])->name('posts.nonfeatured');
Route::get('/posts/featured',    [PostController::class, 'featured'])->name('posts.featured');

// ---------- Auth + verified ----------
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Profile
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');

    // Posts visible to logged-in users
    Route::get('/posts/all', [PostController::class, 'allPosts'])->name('posts.all');

    // Interactions
    Route::post('/posts/{post}/comment', [PostController::class, 'comment'])->name('posts.comment');
    Route::post('/posts/{post}/like',    [PostController::class, 'like'])->name('posts.like');
});

// ---------- Author ----------
Route::middleware(['auth', 'role:author'])->group(function () {
    Route::get('/posts/create',     [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts/store',     [PostController::class, 'store'])->name('posts.store');
    Route::get('/author/posts',     [PostController::class, 'myPosts'])->name('author.posts');
    Route::get('/posts/{post}/edit',[PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}',     [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}',  [PostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/posts/{post}',     [PostController::class, 'show'])->name('posts.show');
});

// ---------- Admin ----------
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Manage all users (role assign + approval)

    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/{user}/approve', [UserController::class, 'approve'])->name('admin.users.approve');
       Route::post('/admin/users/{user}/reject', [UserController::class, 'reject'])->name('admin.users.disapprove'); // 👈 new
    Route::post('/admin/users/{user}/assignRole', [UserController::class, 'assignRole'])->name('admin.users.assignRole');

    // Admin post management (avoid name clash with author routes)
    Route::get('/admin/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/admin/posts/pending', [PostController::class, 'pending'])->name('posts.pending');
    Route::post('/admin/posts/{post}/approve', [PostController::class, 'approve'])->name('posts.approve');
    // softdelete
        Route::post('/posts/{post}/delete', [PostController::class, 'softDelete'])->name('posts.softDelete');


});

require __DIR__ . '/auth.php';
