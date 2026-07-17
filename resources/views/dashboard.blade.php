@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="mb-4">Bienvenido al Sistema Académico</h1>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-person-badge fs-1 text-primary"></i>
                    <h5 class="card-title mt-2">Docentes</h5>
                    <p class="card-text">Gestiona los docentes del sistema.</p>
                    <a href="{{ url('/docentes') }}" class="btn btn-primary">Ver Docentes</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-journal-bookmark fs-1 text-success"></i>
                    <h5 class="card-title mt-2">Cursos</h5>
                    <p class="card-text">Gestiona los cursos disponibles.</p>
                    <a href="{{ url('/cursos') }}" class="btn btn-success">Ver Cursos</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-mortarboard fs-1 text-warning"></i>
                    <h5 class="card-title mt-2">Estudiantes</h5>
                    <p class="card-text">Gestiona los estudiantes matriculados.</p>
                    <a href="{{ url('/estudiantes') }}" class="btn btn-warning">Ver Estudiantes</a>
                </div>
            </div>
        </div>
    </div>
@endsection