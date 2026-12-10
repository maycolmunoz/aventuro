<?php

use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CountryController;
use App\Http\Controllers\Api\V1\PackageController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('/categories', CategoryController::class)->only('index');

    Route::apiResource('/countries', CountryController::class)->only('index');

    Route::apiResource('/bookings', BookingController::class)->only('index', 'store')
        ->middleware('auth:api');

    Route::apiResource('/packages', PackageController::class)->only('index', 'show');

    Route::get('/users', [UserController::class, 'show'])
        ->middleware('auth:api');

    Route::match(['put', 'patch'], '/users', [UserController::class, 'update'])
        ->middleware('auth:api');
});

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('throttle:10,1');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:20,1');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:api')
    ->name('logout');
