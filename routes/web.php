<?php

use App\Http\Controllers\AgendaAlumnoController;
use App\Http\Controllers\AgendaProfesorController;
use App\Http\Controllers\AlumnoAdminController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\CanchaProfesorController;
use App\Http\Controllers\ClaseController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\MovimientoProfesorController;
use App\Http\Controllers\PagoAlumnoController;
use App\Http\Controllers\PagoCanchaController;
use App\Http\Controllers\ProfesorAdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RolAdminController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SuscripcionController;
use App\Http\Controllers\TurnoDisponibleController;
use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    return view('welcome');
});

// Dashboard Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Perfil de usuario Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Panel y gestión PROFESOR
Route::middleware(['auth', 'role:profesor'])->prefix('profesor')->name('profesor.')->group(function () {
    Route::get('/panel', function () {
        return view('profesor.panel');

    })->name('panel');
    Route::resource('clases', AgendaProfesorController::class);
    Route::patch('/clases/{id}/ausencia', [ClaseController::class, 'marcarAusencia'])->name('clases.ausencia');
    Route::post('/clases/{id}/reprogramar', [ClaseController::class, 'reprogramar'])->name('clases.reprogramar');
    Route::resource('alumnos', AlumnoController::class)->except(['show']);
    Route::patch('/alumnos/{id}/desactivar', [AlumnoController::class, 'desactivar'])->name('alumnos.desactivar');
    // Gestión de Pistas
    Route::resource('canchas', CanchaProfesorController::class)->except(['show', 'create']);
    // Ingresos y Egresos
    Route::resource('movimientos', MovimientoProfesorController::class)->except(['show']);
    // Gestión de turnos
    Route::get('/turnos', [TurnoDisponibleController::class, 'index'])->name('turnos.index');
    Route::post('/turnos', [TurnoDisponibleController::class, 'store'])->name('turnos.store');
    Route::delete('/turnos/{id}', [TurnoDisponibleController::class, 'destroy'])->name('turnos.destroy');
    // Gestión de Pagos
    Route::resource('pagos', PagoAlumnoController::class)->except(['show']);
    Route::resource('pagos-cancha', PagoCanchaController::class)->except(['show']);
    Route::patch('/pagos-cancha/{id}/pagado', [PagoCanchaController::class, 'marcarPagado'])->name('pagos-cancha.pagado');
});

// Panel y gestión ALUMNO
Route::middleware(['auth', 'role:alumno'])->prefix('alumno')->name('alumno.')->group(function () {
    Route::get('/panel', function () {
        return view('alumno.panel');
    })->name('panel');
    Route::get('/agenda', [AgendaAlumnoController::class, 'index'])->name('agenda');
    Route::patch('/agenda/{id}/cancelar', [AgendaAlumnoController::class, 'cancelar'])->name('agenda.cancelar');
});

// Panel y gestión SUPERADMIN
Route::middleware(['auth', 'role:superAdmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/panel', [SuperAdminController::class, 'panel'])->name('panel');
    Route::resource('profesores', ProfesorAdminController::class)->names('profesores');
    Route::resource('alumnos', AlumnoAdminController::class)->names('alumnos');
    Route::get('/roles', [RolAdminController::class, 'index'])->name('roles.index');
    Route::post('/roles/assign', [RolAdminController::class, 'assign'])->name('roles.assign');
    Route::resource('suscripciones', SuscripcionController::class)->except(['show']);
    Route::get('suscripciones/activas', [SuscripcionController::class, 'activas'])->name('suscripciones.activas');
    Route::post('movimientos/pago-suscripcion', [MovimientoController::class, 'pagoSuscripcion'])->name('movimientos.pago-suscripcion');
    Route::resource('movimientos', MovimientoController::class)->except(['show']);
});

// Hora del servidor (Paraguay)
Route::middleware('auth')->get('/server-time', function () {
    return response()->json([
        'datetime' => now()->format('Y-m-d\TH:i:s'),
        'formatted' => now()->format('H:i'),
        'date' => now()->format('d/m/Y'),
    ]);
})->name('server.time');

// Rutas de autenticación Breeze
require __DIR__.'/auth.php';
