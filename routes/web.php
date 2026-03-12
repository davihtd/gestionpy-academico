<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\InscripcionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $stats = [
        'profesores_activos' => \App\Models\Profesor::where('estado', 'activo')->count(),
        'alumnos_activos' => \App\Models\Alumno::where('estado', 'activo')->count(),
        'cursos_disponibles' => \App\Models\Curso::where('estado', 'disponible')->count(),
        'inscripciones_hoy' => \App\Models\Inscripcion::whereDate('created_at', today())->count(),
    ];
    return view('dashboard.index', compact('stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profesores
    Route::resource('profesores', ProfesorController::class);
    Route::patch('profesores/{profesor}/cambiar-estado', [ProfesorController::class, 'cambiarEstado'])
         ->name('profesores.cambiarEstado');

    // Alumnos
    Route::resource('alumnos', AlumnoController::class);
    Route::patch('alumnos/{alumno}/cambiar-estado', [AlumnoController::class, 'cambiarEstado'])
         ->name('alumnos.cambiarEstado');

    // Cursos
    Route::resource('cursos', CursoController::class);

    // Inscripciones
    Route::resource('inscripciones', InscripcionController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('inscripciones/{inscripcion}/confirmar', [InscripcionController::class, 'confirmar'])
         ->name('inscripciones.confirmar');
    Route::patch('inscripciones/{inscripcion}/anular', [InscripcionController::class, 'anular'])
         ->name('inscripciones.anular');
    Route::post('inscripciones/verificar-cupos', [InscripcionController::class, 'verificarCupos'])
         ->name('inscripciones.verificarCupos');
});

require __DIR__ . '/auth.php';
