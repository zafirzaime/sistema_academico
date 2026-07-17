<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EstudianteController extends Controller
{
    public function index(): JsonResponse
    {
        $estudiantes = Estudiante::with('cursos')->get();
        return response()->json($estudiantes);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'codigo' => 'required|string|unique:estudiantes,codigo',
            'email' => 'required|email|unique:estudiantes,email',
        ]);

        $estudiante = Estudiante::create($validated);
        return response()->json($estudiante, 201);
    }

    public function show(Estudiante $estudiante): JsonResponse
    {
        $estudiante->load('cursos');
        return response()->json($estudiante);
    }

    public function update(Request $request, Estudiante $estudiante): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'apellido' => 'sometimes|required|string|max:255',
            'codigo' => 'sometimes|required|string|unique:estudiantes,codigo,' . $estudiante->id,
            'email' => 'sometimes|required|email|unique:estudiantes,email,' . $estudiante->id,
        ]);

        $estudiante->update($validated);
        return response()->json($estudiante);
    }

    public function destroy(Estudiante $estudiante): JsonResponse
    {
        $estudiante->delete();
        return response()->json(null, 204);
    }
}
