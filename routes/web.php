<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumnosController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\SeccionController;
use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (solo usuarios autenticados y verificados)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas de perfil (solo usuarios autenticados)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// CRUD de Alumnos (solo usuarios logueados)
Route::middleware('auth')->group(function () {
    Route::resource('alumnos', AlumnosController::class);
});

Route::resource('secciones', SeccionController::class)->middleware('auth');
Route::post('secciones/{seccion}/inscribir', [SeccionController::class, 'inscribir'])->name('secciones.inscribir')->middleware('auth');

// CRUD de Tareas
Route::get('tareas', [TareaController::class, 'index'])->name('tareas.index');
Route::get('tareas/{tarea}', [TareaController::class, 'show'])->name('tareas.show');
Route::get('tareas/create', [TareaController::class, 'create'])->name('tareas.create');

// Crear, editar, eliminar → autenticadas
Route::middleware('auth')->group(function () {
     
    Route::post('tareas', [TareaController::class, 'store'])->name('tareas.store');
    Route::get('tareas/{tarea}/edit', [TareaController::class, 'edit'])->name('tareas.edit');
    Route::put('tareas/{tarea}', [TareaController::class, 'update'])->name('tareas.update');
    Route::delete('tareas/{tarea}', [TareaController::class, 'destroy'])->name('tareas.destroy');
});

// Rutas de autenticación de Breeze
require __DIR__.'/auth.php';
