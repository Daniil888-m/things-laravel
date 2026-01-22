<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ThingController;
use App\Http\Controllers\UsingController;

Route::get('/', function () {
    return redirect()->route('places.index');
});


Route::middleware('auth')->group(function () {
	Route::get('/dashboard', function () {
		return redirect()->route('places.index');
		})->name('dashboard');
		
		Route::get('/usings/issued', [UsingController::class, 'issued'])->name('usings.issued');
Route::get('/usings/received', [UsingController::class, 'received'])->name('usings.received');
		Route::resource('usings', UsingController::class);
		
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('places', PlaceController::class);
    Route::resource('things', ThingController::class);
});

require __DIR__.'/auth.php';
