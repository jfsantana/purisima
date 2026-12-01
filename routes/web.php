<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmpresaController;
use App\Http\Controllers\Admin\EventoController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\PuestoController as AdminPuestoController;
use App\Http\Controllers\Admin\UsuarioController;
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

    Route::get('/caja', [CajaController::class, 'index'])
        ->middleware('rol:caja,admin')
        ->name('caja.index');

    Route::get('/puesto', [PuestoController::class, 'index'])
        ->middleware('rol:puesto,admin')
        ->name('puesto.index');

    Route::prefix('admin')->name('admin.')->middleware('rol:admin,superadmin')->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::resource('empresas', EmpresaController::class)->only(['index', 'edit', 'update'])
            ->whereNumber('empresa');

        Route::middleware('rol:superadmin')->group(function () {
            Route::resource('empresas', EmpresaController::class)->only(['create', 'store', 'destroy'])
                ->whereNumber('empresa');
            Route::post('empresas/{empresa}/seleccionar', [EmpresaController::class, 'seleccionar'])
                ->whereNumber('empresa')->name('empresas.seleccionar');
        });

        // Todo lo siguiente opera únicamente dentro de la empresa de trabajo.
        Route::middleware('empresa')->group(function () {
            Route::resource('eventos', EventoController::class)->except('show')->whereNumber('evento');
            Route::post('eventos/{evento}/activar', [EventoController::class, 'activar'])
                ->whereNumber('evento')->name('eventos.activar');
            Route::post('eventos/{evento}/desactivar', [EventoController::class, 'desactivar'])
                ->whereNumber('evento')->name('eventos.desactivar');

            Route::resource('puestos', AdminPuestoController::class)->except('show')->whereNumber('puesto');
            Route::resource('productos', ProductoController::class)->except('show')->whereNumber('producto');
            Route::resource('usuarios', UsuarioController::class)->except('show')->whereNumber('usuario');
        });
    });
});
