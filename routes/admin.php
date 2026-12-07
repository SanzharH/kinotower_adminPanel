<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryFilmController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\RatingFilmController;
use App\Http\Controllers\ReviewFilmController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('countries', CountryController::class)
        ->except(['show']);

    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    Route::resource('films', FilmController::class);

    Route::resource('films.categories', CategoryFilmController::class)
        ->only(['index', 'create', 'store', 'destroy']);

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/restore', [UserController::class, 'restore'])->name('users.restore');

    Route::get('/reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
    Route::get('/films/{film}/reviews', [ReviewFilmController::class, 'byFilm'])->name('films.reviews.index');
    Route::patch('/reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
    Route::delete('/reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
    Route::get('/films/{film}/ratings', [RatingFilmController::class, 'byFilm'])->name('films.ratings.index');
    Route::delete('/ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');
});