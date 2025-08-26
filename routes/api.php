<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\CarBrandController;
use App\Http\Controllers\Api\CarModelController;
use Illuminate\Support\Facades\Route;


Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('cars', CarController::class);
    Route::get('/brands', [CarBrandController::class, 'index']);
    Route::get('/models', [CarModelController::class, 'index']);
});