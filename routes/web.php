<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServicioController;

Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'mostrarLogin']);

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login');

});

Route::middleware('auth')->group(function () {

    Route::resource('servicios', ServicioController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});