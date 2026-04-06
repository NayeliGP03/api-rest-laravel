<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventoController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/eventos', [EventoController::class, 'index']);
Route::post('/api/eventos', [EventoController::class, 'store']);
Route::get('/api/eventos/{id}', [EventoController::class, 'show']);
Route::put('/api/eventos/{id}', [EventoController::class, 'update']);
Route::delete('/api/eventos/{id}', [EventoController::class, 'destroy']);