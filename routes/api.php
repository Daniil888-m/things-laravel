<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ThingApiController;
use App\Http\Controllers\Api\PlaceApiController;
use App\Http\Controllers\Api\UsingApiController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn (\Illuminate\Http\Request $r) => $r->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('things', ThingApiController::class);
    Route::apiResource('places', PlaceApiController::class);
    Route::apiResource('usings', UsingApiController::class)->only(['index', 'store', 'show', 'destroy']);
});
