<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\MermaController;
use App\Http\Controllers\AnaliticaController;
use App\Models\Producto;

Route::get('/', function () {
    $productos = Producto::all();
    return view('welcome', compact('productos'));
});

// Rutas públicas de autenticación (Sprint 1 - HU-05 y HU-07)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/forgot-password', [AuthController::class, 'showForgot']);
Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Rutas protegidas por sesión
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    
    // Gestión de usuarios (Sprint 1 - HU-06 y HU-08)
    Route::get('/usuarios', [AuthController::class, 'indexUsers']);
    Route::post('/usuarios', [AuthController::class, 'storeUser']);
    Route::patch('/usuarios/{id}/toggle', [AuthController::class, 'toggleUser']);

    // Catálogo y movimientos de stock (Sprint 2 - HU-09 y HU-02)
    Route::get('/inventario', [ProductoController::class, 'index']);
    Route::post('/inventario', [ProductoController::class, 'store']);
    Route::post('/inventario/{id}/movimiento', [ProductoController::class, 'registrarMovimiento']);

    // Reservas y bloqueo temporal de 10 minutos (Sprint 3 - HU-01 y HU-10)
    Route::get('/reservas', [ReservaController::class, 'index']);
    Route::post('/reservas', [ReservaController::class, 'store']);
    Route::patch('/reservas/{id}/confirmar', [ReservaController::class, 'confirmar']);
    Route::patch('/reservas/{id}/cancelar', [ReservaController::class, 'cancelar']);

    // Mermas, devoluciones, reportes y alertas (Sprint 4 - HU-11, HU-03 y HU-04)
    Route::get('/mermas', [MermaController::class, 'index']);
    Route::post('/mermas', [MermaController::class, 'store']);

    // Módulo Analítico / IA Experimental (Sprint 5 - HU-12)
    Route::get('/analitica', [AnaliticaController::class, 'index']);
});
