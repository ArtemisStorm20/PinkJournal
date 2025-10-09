<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\AestheticPostController;
use App\Http\Controllers\ReelController;
use App\Http\Controllers\BlogPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Books
    Route::resource('books', BookController::class);
    
    // Movies & Series
    Route::resource('movies', MovieController::class);
    
    // Playlists & Music
    Route::resource('playlists', PlaylistController::class);
    Route::post('playlists/{playlist}/songs', [PlaylistController::class, 'addSong'])
        ->name('playlists.add-song');
    
    // Aesthetic Feed
    Route::resource('aesthetic', AestheticPostController::class);
    Route::post('aesthetic/{post}/like', [AestheticPostController::class, 'like'])
        ->name('aesthetic.like');
    
    // Reels
    Route::resource('reels', ReelController::class);
    
    // Blog
    Route::resource('blog', BlogPostController::class);
});

// Public Profile
Route::get('/profile/{user}', [\App\Http\Controllers\ProfileController::class, 'show'])
    ->name('profile.public');

require __DIR__.'/auth.php';