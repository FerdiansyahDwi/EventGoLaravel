<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketValidationController;

Route::get('/', function () {return view('welcome');
});

Route::get('/check-ticket/{id}', [TicketValidationController::class, 'check']);