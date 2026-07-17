<?php

use App\Http\Controllers\DocenteController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EstudianteController;
use Illuminate\Support\Facades\Route;

Route::apiResource('docentes', DocenteController::class);
Route::apiResource('cursos', CursoController::class);
Route::apiResource('estudiantes', EstudianteController::class);