<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\AdminController;

// ===== АДМИН =====

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::delete('/user/{user}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');
    Route::delete('/post/{post}', [AdminController::class, 'deletePost'])->name('admin.post.delete');
});

// ===== ГЛАВНАЯ И ЭНЦИКЛОПЕДИЯ =====
Route::get('/', function () {
    return view('welcome');
});

Route::get('/history-culture', function () {
    return view('history');
});

Route::get('/angels', function () {
    return view('angels');
});

Route::get('/hierarchies', function () {
    return view('hierarchies');
});

// ===== АВТОРИЗАЦИЯ (с защитой от брутфорса) =====
Route::middleware('throttle:5,1')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('throttle:3,1')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== ПРОФИЛЬ =====
Route::get('/profile', [ProfileController::class, 'show'])->middleware('auth')->name('profile');
Route::post('/profile/update', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');

// ===== ПОДПИСКА =====
Route::get('/subscription', [SubscriptionController::class, 'show'])->middleware('auth')->name('subscription');
Route::post('/subscription', [SubscriptionController::class, 'subscribe'])->middleware('auth')->name('subscription.subscribe');
Route::post('/subscription/cancel', [SubscriptionController::class, 'unsubscribe'])->middleware('auth')->name('subscription.cancel');

// ===== ПОСТЫ =====
Route::get('/create-post', [PostController::class, 'create'])->middleware('auth')->name('create-post');
Route::post('/create-post', [PostController::class, 'store'])->middleware('auth')->name('post.store');
Route::get('/community', [PostController::class, 'community'])->middleware('auth')->name('community');
Route::delete('/post/{post}', [PostController::class, 'destroy'])->middleware('auth')->name('post.destroy');

// ===== КОММЕНТАРИИ =====
Route::post('/comment', [CommentController::class, 'store'])->middleware('auth')->name('comment.store');
Route::delete('/comment/{comment}', [CommentController::class, 'destroy'])->middleware('auth')->name('comment.destroy');

// ===== ЛАЙКИ =====
Route::post('/post/{post}/like', [LikeController::class, 'toggle'])->middleware('auth')->name('like.toggle');
