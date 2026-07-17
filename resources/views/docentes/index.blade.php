@extends('layouts.app')

@section('title', 'Docentes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Docentes</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#docenteModal" onclick="nuevoDocente()">
            <i class="bi bi-plus-lg"></i> Nuevo Docente
        </button>
    </div>

    @include('docentes.tabla')
    @include('docentes.modal')
@endsection

@section('scripts')
    @include('docentes.scripts')
@endsection