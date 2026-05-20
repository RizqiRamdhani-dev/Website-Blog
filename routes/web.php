<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use Illuminate\Support\Facades\Route;

// ==================== HOME ROUTE ====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ==================== ADMIN ROUTES ====================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'isAdmin'])
    ->group(function () {

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Articles Routes
        Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');
        Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');
        Route::delete('/articles/{id}', [ArticleController::class, 'destroy'])->name('articles.destroy');
        Route::post('/articles/{id}/status', [ArticleController::class, 'changeStatus'])->name('articles.changeStatus');

        // Users Routes
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::post('/users/{id}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
        Route::post('/users/{id}/activate', [UserController::class, 'activate'])->name('users.activate');
        Route::post('/users/{id}/make-admin', [UserController::class, 'makeAdmin'])->name('users.makeAdmin');
        Route::post('/users/{id}/remove-admin', [UserController::class, 'removeAdmin'])->name('users.removeAdmin');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // Categories Routes
        Route::get('/categories', [CategoriesController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id_category}/edit', [CategoriesController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id_category}', [CategoriesController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id_category}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

        // Comments Routes
        Route::get('/comments', [AdminCommentController::class, 'index'])->name('comments.index');
        Route::post('/comments/{id}/status', [AdminCommentController::class, 'changeStatus'])->name('comments.changeStatus');
        Route::delete('/comments/{id}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
    });

// ==================== PUBLIC ROUTES (DIBLOKIR UNTUK ADMIN) ====================
Route::middleware(['blockAdminFromUserPages'])->group(function () {
    Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
    Route::get('/explore/search', [ExploreController::class, 'search'])->name('explore.search');
    Route::get('/article/{id_article}', [ArticleController::class, 'show'])->name('article.show');
});

// ==================== AUTHENTICATED USER ROUTES (DIBLOKIR UNTUK ADMIN) ====================
Route::middleware(['auth', 'verified', 'blockAdminFromUserPages'])->group(function () {
    // Profile Routes
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');

    // Article Creation
    Route::get('/create-article', [ArticleController::class, 'create'])->name('create-article');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');

    // Profile Management (Laravel Breeze/Fortify)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==================== ROUTES YANG BISA DIAKSES ADMIN & USER ====================
Route::middleware(['auth', 'verified'])->group(function () {
    // Likes & Comments - admin bisa like/comment
    Route::post('/articles/{id}/like', [LikeController::class, 'toggleArticleLike'])->name('article.like');
    Route::post('/comments/{id}/like', [LikeController::class, 'toggleCommentLike'])->name('comment.like');
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
});

require __DIR__ . '/auth.php';