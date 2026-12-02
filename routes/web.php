<?php

use App\Http\Controllers\ConfigAlertaController;
use App\Http\Controllers\ControlAlarma;
use App\Http\Controllers\RegistroAlertaController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/login', [UsuarioController::class, 'index'])->name('login');
Route::post('/login', [UsuarioController::class, 'login'])->name('login.login');
Route::post('/login/store', [UsuarioController::class, 'store'])->name('login.store');
Route::post('/logout', [UsuarioController::class, 'logout'])->name('logout');

Route::get('/control', [ControlAlarma::class, 'index'])->name('control');

Route::get('/registros', [RegistroAlertaController::class, 'index'])->name('registros');
Route::delete('/registros/{id}', [RegistroAlertaController::class, 'destroy'])->name('registros.delete');

Route::get('/configuracion', [ConfigAlertaController::class, 'index'])->name('configuracion');
Route::get('/configuracion/create', [ConfigAlertaController::class, 'create'])->name('configuracion.create');
Route::get('/configuracion/editar/{configAlerta}', [ConfigAlertaController::class, 'edit'])->name('configuracion.editar');
Route::put('/configuracion/{configAlerta}', [ConfigAlertaController::class, 'update'])->name('configuracion.update');
Route::delete('/configuracion/{configAlerta}', [ConfigAlertaController::class, 'destroy'])->name('configuracion.destroy');
Route::post('/configuracion/store', [ConfigAlertaController::class, 'store'])->name('configuracion.store');



