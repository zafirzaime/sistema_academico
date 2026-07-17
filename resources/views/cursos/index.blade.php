@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Cursos</h1>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#cursoModal" onclick="nuevoCurso()">
            <i class="bi bi-plus-lg"></i> Nuevo Curso
        </button>
    </div>

    @include('cursos.tabla')
    @include('cursos.modal')
@endsection

@section('scripts')
    @include('cursos.scripts')
@endsection