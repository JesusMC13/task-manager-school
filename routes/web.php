<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\RecordatorioController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MateriaController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', function() { return redirect()->route('home'); })->name('dashboard');

// Tareas
Route::resource('tareas', TareaController::class);
Route::post('/tareas/{tarea}/completar', [TareaController::class, 'completar'])->name('tareas.completar');
Route::post('/tareas/{tarea}/toggle-recordatorio', [TareaController::class, 'toggleRecordatorio'])->name('tareas.toggle-recordatorio');
Route::get('/tareas/buscar/avanzada', [TareaController::class, 'buscar'])->name('tareas.buscar');

// Materias
Route::resource('materias', MateriaController::class);
Route::get('/estadisticas-materias', [MateriaController::class, 'estadisticas'])->name('materias.estadisticas');

// Recordatorios
Route::prefix('recordatorios')->name('recordatorios.')->group(function () {
    Route::get('/', [RecordatorioController::class, 'index'])->name('index');
    Route::post('/guardar', [RecordatorioController::class, 'update'])->name('update');
    Route::post('/activar-masivo', [RecordatorioController::class, 'activarMasivo'])->name('activar-masivo');
    Route::post('/programar-rapido', [RecordatorioController::class, 'programarRapido'])->name('programar-rapido');
});
