<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\MyArticleController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;


Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


// Authenticated post routes
Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class)
        ->except(['index', 'show']);

    Route::get('/authors/{user}', [AuthorController::class, 'show'])
        ->name('authors.show');

    Route::get('/my-articles', [MyArticleController::class, 'index'])
        ->name('my-articles.index');
});

// // Authenticated routes
// Route::middleware('auth')->group(function () {
//     Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
//     Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
//     Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
//     Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
//     Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
// });

// Public routes
Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('/about', [PostController::class, 'about'])->name('about');
Route::get('/tags/{tag:slug}', [TagController::class, 'show'])
    ->name('tags.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});
