<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DocenteController extends Controller
{
    public function index(): JsonResponse
    {
        $docentes = Docente::with('cursos')->get();
        return response()->json($docentes);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'especialidad' => 'required|string|max:255',
            'email' => 'required|email|unique:docentes,email',
        ]);

        $docente = Docente::create($validated);
        return response()->json($docente, 201);
    }

    public function show(Docente $docente): JsonResponse
    {
        $docente->load('cursos');
        return response()->json($docente);
    }

    public function update(Request $request, Docente $docente): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'apellido' => 'sometimes|required|string|max:255',
            'especialidad' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:docentes,email,' . $docente->id,
        ]);

        $docente->update($validated);
        return response()->json($docente);
    }

    public function destroy(Docente $docente): JsonResponse
    {
        $docente->delete();
        return response()->json(null, 204);
    }
}