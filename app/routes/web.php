<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('albums.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/users', function () {
        $users = User::all();
        return view('users.index', compact('users'));
    })->name('users.index');

    Route::get('/users/{username}/albums', [AlbumController::class, 'userAlbums'])->name('users.albums');

    Route::resource('albums', AlbumController::class);
    Route::post('/albums/{id}/restore', [AlbumController::class, 'restore'])->name('albums.restore');
    Route::delete('/albums/{id}/force', [AlbumController::class, 'forceDelete'])->name('albums.forceDelete');

    Route::post('/albums/{album}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/friends', [FriendController::class, 'index'])->name('friends.index');
    Route::post('/friends/{user}', [FriendController::class, 'store'])->name('friends.store');
    Route::delete('/friends/{user}', [FriendController::class, 'destroy'])->name('friends.destroy');
});

require __DIR__.'/auth.php';