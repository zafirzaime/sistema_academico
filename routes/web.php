<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/docentes', function () {
    return view('docentes.index');
})->name('docentes.index');

Route::get('/cursos', function () {
    return view('cursos.index');
})->name('cursos.index');

Route::get('/estudiantes', function () {
    return view('estudiantes.index');
})->name('estudiantes.index');