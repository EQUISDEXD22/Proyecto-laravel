<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\Ratingcontroler;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'index'])->name('movies.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/perfil', [MovieController::class, 'perfil'])->name('profile.mine');

    Route::post('/ratings', [Ratingcontroler::class, 'store'])->name('ratings.store');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::middleware('admin')->group(function () {
        Route::resource('movies', MovieController::class)->except(['index', 'show']);
    });
});

Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

require __DIR__.'/auth.php';
