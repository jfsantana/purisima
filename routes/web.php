<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\SesionController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\PuestoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return redirect()->route($request->user()?->rutaInicio() ?? 'login');
})->name('inicio');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])->name('login');
    Route::post('/login', [SesionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');

    Route::get('/admin/dashboard', DashboardController::class)
        ->middleware('rol:admin,superadmin')
        ->name('admin.dashboard');

    Route::get('/caja', [CajaController::class, 'index'])
        ->middleware('rol:caja,admin')
        ->name('caja.index');

    Route::get('/puesto', [PuestoController::class, 'index'])
        ->middleware('rol:puesto,admin')
        ->name('puesto.index');
});
