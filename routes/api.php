<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\UserRatingController;
use App\Http\Controllers\Api\V1\UserReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Открытые маршруты
    Route::get('/films', [CatalogController::class, 'films']);
    Route::get('/films/{id}', [CatalogController::class, 'film']);
    Route::get('/categories', [CatalogController::class, 'categories']);
    Route::get('/countries', [CatalogController::class, 'countries']);
    Route::get('/genders', [CatalogController::class, 'genders']);
    Route::get('/films/{filmId}/reviews', [CatalogController::class, 'filmReviews']);

    Route::post('/auth/signup', [AuthController::class, 'signup']);
    Route::post('/auth/signin', [AuthController::class, 'signin']);

    // Приватные маршруты, требуют Authorization: Bearer <token>
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/signout', [AuthController::class, 'signout']);

        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::put('/users', [UserController::class, 'update']);
        Route::delete('/users', [UserController::class, 'destroy']);

        Route::post('/users/{userId}/reviews', [UserReviewController::class, 'store']);
        Route::get('/users/{userId}/reviews', [UserReviewController::class, 'index']);
        Route::delete('/users/{userId}/reviews/{id}', [UserReviewController::class, 'destroy']);

        Route::post('/users/{userId}/ratings', [UserRatingController::class, 'store']);
        Route::get('/users/{userId}/ratings', [UserRatingController::class, 'index']);
        Route::delete('/users/{userId}/ratings/{id}', [UserRatingController::class, 'destroy']);
    });
});