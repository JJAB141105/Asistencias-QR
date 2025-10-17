<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmpleadoController;
use App\Http\Controllers\Api\AsistenciaController;
use App\Http\Controllers\ComentarioController;
use Inertia\Inertia;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/empleados', [EmpleadoController::class, 'index']);
    Route::post('/empleados', [EmpleadoController::class, 'store']);
    Route::post('/comentarios', [ComentarioController::class, 'store']);
    Route::get('/comentarios', [ComentarioController::class, 'index']);
    Route::post('/asistencia', [AsistenciaController::class, 'registrar']);
    Route::get('/user', fn (Request $request) => $request->user());
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', fn () => Inertia::render('Admin/Dashboard'));
});

Route::middleware(['auth:sanctum', 'role:supervisor'])->group(function () {
    Route::get('/supervisor/dashboard', fn () => Inertia::render('Supervisor/Dashboard'));
});