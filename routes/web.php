<?php

use App\Http\Controllers\CassetteController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\LyricsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SongSearchController;
use Illuminate\Support\Facades\Route;

// {cassette} dan {friendship} hanya boleh angka. Tanpa ini, /cassettes/create bisa
// tertangkap route show dan "create" dicari sebagai ID kaset (error 22P02 di PostgreSQL).
Route::pattern('cassette', '[0-9]+');
Route::pattern('friendship', '[0-9]+');
Route::pattern('user', '[0-9]+');

Route::view('/', 'welcome')->name('home');

Route::get('/dashboard', fn () => redirect()->route('shelf.index'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/shelf', [CassetteController::class, 'index'])->name('shelf.index');
    Route::resource('cassettes', CassetteController::class)->except(['index']);

    // Pencarian lagu (YouTube) dan lirik, dipanggil lewat fetch dari form dan tape player
    Route::get('/songs/search', SongSearchController::class)->middleware('throttle:30,1')->name('songs.search');
    Route::get('/lyrics', LyricsController::class)->middleware('throttle:60,1')->name('lyrics.show');

    Route::get('/friends', [FriendController::class, 'index'])->name('friends.index');
    Route::post('/friends', [FriendController::class, 'store'])->name('friends.store');
    Route::patch('/friends/{friendship}', [FriendController::class, 'accept'])->name('friends.accept');
    Route::delete('/friends/{friendship}', [FriendController::class, 'destroy'])->name('friends.destroy');
    Route::get('/friends/{user}/shelf', [FriendController::class, 'shelf'])->name('friends.shelf');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
