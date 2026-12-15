<?php

use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});


Route::middleware('guest')->group(function () {

    Route::get('/iniciar-sesion', [
        AutenticacionController::class,
        'mostrarLogin'
    ])->name('login');

    Route::post('/iniciar-sesion', [
        AutenticacionController::class,
        'iniciarSesion'
    ])->name('login.iniciar');
});

Route::middleware('auth')->group(function () {

    Route::get('/panel', [
        PanelController::class,
        'index'
    ])->name('dashboard');

    Route::post('/cerrar-sesion', [
        AutenticacionController::class,
        'cerrarSesion'
    ])->name('logout');

    Route::get('/prueba/administrador', function () {
        return 'Acceso autorizado: Administrador';
    })->middleware('rol:administrador');

    Route::get('/prueba/tecnico', function () {
        return 'Acceso autorizado: Técnico';
    })->middleware('rol:tecnico');

    Route::get('/prueba/empleado', function () {
        return 'Acceso autorizado: Empleado';
    })->middleware('rol:empleado');

    Route::get('/prueba/soporte', function () {
        return 'Acceso autorizado: Personal de soporte';
    })->middleware('rol:administrador,tecnico');
});
