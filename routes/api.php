<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController; 
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\FavoriteController;

/*
|--------------------------------------------------------------------------
| API Routes (VERSI TANPA LOGIN / PUBLIC)
|--------------------------------------------------------------------------
*/

// 1. Route Login (Hanya pemanis biar ga error 500)
Route::get('/login', function () {
    return response()->json(['message' => 'Silakan akses endpoint lain, ini area public'], 200);
})->name('login');


// 2. Route User (TETAP BUTUH LOGIN - Jangan dipanggil kalau belum login)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// 3. EVENT ROUTES -- DIBUAT PUBLIC (Tanpa Middleware)
// Supaya Android bisa Create/Edit/Delete tanpa Token
Route::get('/events', [EventController::class, 'index']);
Route::post('/events', [EventController::class, 'store']);       // Create
Route::put('/events/{id}', [EventController::class, 'update']);  // Edit
Route::delete('/events/{id}', [EventController::class, 'destroy']); // Delete


// 4. ORDER ROUTES -- DIBUAT PUBLIC
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']); 


// 5. FAVORITE ROUTES -- DIBUAT PUBLIC
Route::post('/favorites/toggle', [FavoriteController::class, 'toggle']); 
Route::get('/favorites', [FavoriteController::class, 'index']);