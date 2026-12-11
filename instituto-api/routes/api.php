<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\MatriculaController;

// RUTAS DE ESTUDIANTES
Route::get('/estudiantes', [EstudianteController::class, 'listarEstudiantes']);
Route::post('/estudiantes', [EstudianteController::class, 'crearEstudiante']);
Route::get('/estudiantes/{id}', [EstudianteController::class, 'mostrarEstudiante']);
Route::put('/estudiantes/{id}', [EstudianteController::class, 'editarEstudiante']);
Route::delete('/estudiantes/{id}', [EstudianteController::class, 'eliminarEstudiante']);

// RUTAS DE MATRICULAS
Route::get('/matriculas', [MatriculaController::class, 'listarMatriculas']);
Route::post('/matriculas', [MatriculaController::class, 'crearMatricula']);
Route::get('/matriculas/{id}', [MatriculaController::class, 'mostrarMatricula']);
Route::put('/matriculas/{id}', [MatriculaController::class, 'editarMatricula']);
Route::delete('/matriculas/{id}', [MatriculaController::class, 'eliminarMatricula']);