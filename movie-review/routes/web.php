<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;


Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'createRegister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'storeRegister'])->name('auth.register.store');
    Route::get('/login', [AuthController::class, 'createLogin'])->name('auth.login');
    Route::get('/login', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'storeLogin'])->name('auth.login.store');
});


Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    Route::resource('movies', MovieController::class);

    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{movie}', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{movie}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});


Route::middleware('auth')->group(function () {
    Route::get('/movies', [App\Http\Controllers\MovieController::class, 'index'])->name('movies.index');
    Route::get('/movies/create', [App\Http\Controllers\MovieController::class, 'create'])->name('movies.create');
    Route::post('/movies', [App\Http\Controllers\MovieController::class, 'store'])->name('movies.store');
    Route::get('/movies/{movie}/edit', [App\Http\Controllers\MovieController::class, 'edit'])->name('movies.edit');
    Route::put('/movies/{movie}', [App\Http\Controllers\MovieController::class, 'update'])->name('movies.update');
    Route::delete('/movies/{movie}', [App\Http\Controllers\MovieController::class, 'destroy'])->name('movies.destroy');
});
