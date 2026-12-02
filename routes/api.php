<?php

use App\Http\Controllers\api\ApiConfigAlerta;
use App\Http\Controllers\api\ApiRegistrosAlerta;
use App\Http\Controllers\api\ApiUsuario;
use App\http\controllers\api\ApiControl;
use Illuminate\Support\Facades\Route;

Route::post('/apiLogin', [ApiUsuario::class, 'login'])->name('api.login');//login
Route::post('/apiLogin/store', [ApiUsuario::class, 'store'])->name('api.login.store');//registro
Route::post('/apiLogout', [ApiUsuario::class, 'logout'])->name('api.logout');//logout

Route::get('/apiRegistros', [ApiRegistrosAlerta::class, 'index'])->name('api.registros');
Route::post('/apiRegistros', [ApiRegistrosAlerta::class, 'store'])->name('api.registros.store');
Route::delete('/apiRegistros/{id}', [ApiRegistrosAlerta::class, 'destroy'])->name('api.registros.destroy');

Route::get('/apiConfiguracion', [ApiConfigAlerta::class, 'index'])->name('api.configuracion');
Route::post('/apiConfiguracion', [ApiConfigAlerta::class, 'store'])->name('api.configuracion.store');
Route::delete('/apiConfiguracion/{id}', [ApiConfigAlerta::class, 'destroy'])->name('api.configuracion.destroy');
Route::put('/apiConfiguracion/{id}', [ApiConfigAlerta::class, 'update'])->name('api.configuracion.update');

Route::post('/control/{accion}', [ApiControl::class, 'show'])->name('control.accion');



