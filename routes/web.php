<?php

use App\Http\Controllers\AutenticacionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});


Route::middleware('guest')->group(function(){

    Route::get('/iniciar-sesion',[
        AutenticacionController::class,
        'mostrarLogin'
    ])->name('login');

    Route::post('/iniciar-sesion', [
        AutenticacionController::class,
        'iniciarSesion'
    ])->name('login.iniciar');
});

Route::middleware('auth')->group(function(){

    Route::get('/panel', function(){
        return view('panel.index');
    })->name('dashboard');

    Route::post('/cerrar-sesion', [
        AutenticacionController::class,
        'cerrarSesion'
    ])->name('logout');
});