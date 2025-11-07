<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    // API: Obtener todas las encuestas
    public function index()
    {
        try {
            $encuestas = Encuesta::with('usuario')->latest()->get();

            return response()->json([
                'success' => true,
                'data' => $encuestas,
                'message' => 'Encuestas cargadas correctamente',
                'count' => $encuestas->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar encuestas: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    // API: Estadísticas de encuestas
    public function stats()
    {
        try {
            $total = Encuesta::count();
            $activas = Encuesta::where('estado', 'activa')->count();
            $inactivas = Encuesta::where('estado', 'inactiva')->count();
            $borradores = Encuesta::where('estado', 'borrador')->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'activas' => $activas,
                    'inactivas' => $inactivas,
                    'borradores' => $borradores,
                    'porcentaje_activas' => $total > 0 ? round(($activas / $total) * 100) : 0,
                    'porcentaje_inactivas' => $total > 0 ? round(($inactivas / $total) * 100) : 0,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar estadísticas'
            ], 500);
        }
    }

    // API: Crear encuesta
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'descripcion' => 'nullable|string',
                'estado' => 'required|in:activa,inactiva,borrador',
                'fecha_inicio' => 'nullable|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
                'limite_respuestas' => 'nullable|integer|min:1',
                'anonima' => 'boolean'
            ]);

            $encuesta = Encuesta::create([
                ...$validated,
                'usuario_id' => session('usuario_id') // O auth()->id() si usas Auth de Laravel
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Encuesta creada correctamente',
                'data' => $encuesta
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear encuesta: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Actualizar encuesta
    public function update(Request $request, $id)
    {
        try {
            $encuesta = Encuesta::find($id);

            if (!$encuesta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Encuesta no encontrada'
                ], 404);
            }

            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'descripcion' => 'nullable|string',
                'estado' => 'required|in:activa,inactiva,borrador',
                'fecha_inicio' => 'nullable|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
                'limite_respuestas' => 'nullable|integer|min:1',
                'anonima' => 'boolean'
            ]);

            $encuesta->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Encuesta actualizada correctamente',
                'data' => $encuesta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar encuesta: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Eliminar encuesta
    public function destroy($id)
    {
        try {
            $encuesta = Encuesta::find($id);

            if (!$encuesta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Encuesta no encontrada'
                ], 404);
            }

            $encuesta->delete();

            return response()->json([
                'success' => true,
                'message' => 'Encuesta eliminada correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar encuesta: ' . $e->getMessage()
            ], 500);
        }
    }
}
