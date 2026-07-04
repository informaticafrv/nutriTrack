<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DiarioController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AdminController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [UserController::class, 'show']);
    Route::put('/user/perfil', [UserController::class, 'updatePerfil']);
    Route::put('/user/password', [UserController::class, 'updatePassword']);

    Route::post('/logout', [AuthController::class, 'logout']);

    // estadisticas debe ir antes que {fecha} para que Laravel no interprete la palabra como fecha
    Route::get('/diario/estadisticas/{dias}', [DiarioController::class, 'getEstadisticas']);
    Route::post('/diario', [DiarioController::class, 'store']);
    Route::get('/diario/{fecha}', [DiarioController::class, 'getPorFecha']);
    Route::put('/diario/{id}', [DiarioController::class, 'update']);
    Route::delete('/diario/{id}', [DiarioController::class, 'destroy']);

    Route::middleware('is_admin')->group(function () {
        Route::get('/admin/usuarios', [AdminController::class, 'index']);
        Route::delete('/admin/usuarios/{id}', [AdminController::class, 'destroy']);
    });

});
