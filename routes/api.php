<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;

// Public routes (tidak perlu token)
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('refresh', [AuthController::class, 'refresh']);
});

// Protected routes (wajib token JWT)
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });

    // Read (semua role: user, operator, admin)
    Route::apiResource('provinces', ProvinceController::class)->only(['index', 'show']);
    Route::apiResource('cities', CityController::class)->only(['index', 'show']);
    Route::apiResource('districts', DistrictController::class)->only(['index', 'show']);
    Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
    Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);

    // Write Provinces (admin saja)
    Route::middleware('can:manage-provinces')->group(function () {
        Route::apiResource('provinces', ProvinceController::class)->only(['store', 'update', 'destroy']);
    });

    // Write Cities & Districts (admin & operator)
    Route::middleware('can:manage-regions')->group(function () {
        Route::apiResource('cities', CityController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('districts', DistrictController::class)->only(['store', 'update', 'destroy']);
    });

    // Restore Cities & Districts (admin saja)
    Route::middleware('can:restore-regions')->group(function () {
        Route::post('cities/{id}/restore', [CityController::class, 'restore']);
        Route::post('districts/{id}/restore', [DistrictController::class, 'restore']);
    });
});