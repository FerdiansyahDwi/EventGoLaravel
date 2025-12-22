<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController; 
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\FavoriteController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/events', [EventController::class, 'index']);
Route::post('/events', [EventController::class, 'store']);
Route::put('/events/{id}', [EventController::class, 'update']);
Route::delete('/events/{id}', [EventController::class, 'destroy']);

// Route untuk Order
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']); 

// Route Favorit
Route::post('/favorites/toggle', [FavoriteController::class, 'toggle']); 
Route::get('/favorites', [FavoriteController::class, 'index']); 