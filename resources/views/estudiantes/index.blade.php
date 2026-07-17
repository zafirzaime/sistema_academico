@extends('layouts.app')

@section('title', 'Estudiantes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Estudiantes</h1>
        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#estudianteModal" onclick="nuevoEstudiante()">
            <i class="bi bi-plus-lg"></i> Nuevo Estudiante
        </button>
    </div>

    @include('estudiantes.tabla')
    @include('estudiantes.modal')
@endsection

@section('scripts')
    @include('estudiantes.scripts')
@endsection