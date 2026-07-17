<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CursoController extends Controller
{
    public function index(): JsonResponse
    {
        $cursos = Curso::with(['docente', 'estudiantes'])->get();
        return response()->json($cursos);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:cursos,codigo',
            'creditos' => 'required|integer|min:1',
            'horas' => 'required|integer|min:1',
            'docente_id' => 'required|exists:docentes,id',
        ]);

        $curso = Curso::create($validated);
        $curso->load(['docente', 'estudiantes']);
        return response()->json($curso, 201);
    }

    public function show(Curso $curso): JsonResponse
    {
        $curso->load(['docente', 'estudiantes']);
        return response()->json($curso);
    }

    public function update(Request $request, Curso $curso): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'codigo' => 'sometimes|required|string|unique:cursos,codigo,' . $curso->id,
            'creditos' => 'sometimes|required|integer|min:1',
            'horas' => 'sometimes|required|integer|min:1',
            'docente_id' => 'sometimes|required|exists:docentes,id',
        ]);

        $curso->update($validated);
        $curso->load(['docente', 'estudiantes']);
        return response()->json($curso);
    }

    public function destroy(Curso $curso): JsonResponse
    {
        $curso->delete();
        return response()->json(null, 204);
    }
}