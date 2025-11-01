<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// ==========================
// GUEST ROUTES (Login & Register)
// ==========================
Route::middleware('guest')->group(function () {
    // Register
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// Logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

// ==========================
// EMAIL VERIFICATION
// ==========================
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ==========================
// PUBLIC FILM ROUTES
// ==========================
Route::get('/', [FilmController::class, 'index'])->name('film.index');
Route::get('/film', [FilmController::class, 'index']);
Route::get('/film/search', [FilmController::class, 'search'])->name('film.search');
Route::get('/film/{id}/providers', [FilmController::class, 'providers'])->name('film.providers');
Route::get('/film/{id}/stream', [FilmController::class, 'stream'])->name('film.stream');
Route::get('/popular', [FilmController::class, 'popular'])->name('film.popular');
Route::get('/trending', [FilmController::class, 'trending'])->name('film.trending');
Route::get('/coming-soon', [FilmController::class, 'upcoming'])->name('film.upcoming');
Route::get('/film/random', [FilmController::class, 'random'])->name('film.random');
Route::get('/film/{id}', [FilmController::class, 'detail'])->name('film.detail');

// ==========================
// AUTHENTICATED ROUTES
// ==========================
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Favorites / Watchlist
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorite.index');
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorite.toggle');

    // History
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::post('/history/add', [HistoryController::class, 'add'])->name('history.add');

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});
