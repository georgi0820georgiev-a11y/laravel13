<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\CommentController;

// Public movie viewing routes (no auth required)
Route::get('movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('movies/{movie}', [MovieController::class, 'show'])->name('movies.show');
Route::get('movies/search/tmdb', [MovieController::class, 'searchTMDB'])->name('movies.search.tmdb');
Route::get('movies/tmdb/{tmdbId}', [MovieController::class, 'showTMDB'])->name('movies.show.tmdb');

Route::middleware(['auth'])->group(function () {
    // Movie management routes (require auth)
    Route::get('movies/{movie}/edit', [MovieController::class, 'edit'])->name('movies.edit');
    Route::put('movies/{movie}', [MovieController::class, 'update'])->name('movies.update');
    Route::delete('movies/{movie}', [MovieController::class, 'destroy'])->name('movies.destroy');

    // User-specific actions (require auth)
    Route::patch('movies/{movie}/favorite', [MovieController::class, 'toggleFavorite'])->name('movies.favorite');
    Route::post('movies/{movie}/comments', [CommentController::class, 'store'])->name('movies.comments.store');

    // TMDB import (require auth)
    Route::post('movies/import/tmdb/{tmdbId}', [MovieController::class, 'importFromTMDB'])->name('movies.import.tmdb');
});

Route::get('/dashboard', function () {
    return redirect()->route('movies.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
