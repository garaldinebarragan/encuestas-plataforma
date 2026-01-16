<?php

namespace App\Http\Controllers;

use App\Models\Examen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExamenController extends Controller
{
    // Listar todos los exámenes
    public function index(Request $request)
    {
        $query = Examen::with('usuarioCreador');

        // Filtros
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->has('usuario_creador_id')) {
            $query->where('usuario_creador_id', $request->usuario_creador_id);
        }

        if ($request->has('anonima')) {
            $query->where('anonima', filter_var($request->anonima, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->has('search')) {
            $query->where('titulo', 'like', '%' . $request->search . '%');
        }

        // Ordenar
        $orden = $request->get('orden', 'desc');
        $query->orderBy('created_at', $orden);

        // Paginar
        $examenes = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $examenes
        ]);
    }

    // Mostrar un examen específico
    public function show($id)
    {
        $examen = Examen::with(['usuarioCreador', 'preguntas'])->find($id);

        if (!$examen) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $examen
        ]);
    }

    // Crear un nuevo examen
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'instrucciones' => 'nullable|string',
            'tipo' => 'required|in:conocimientos,psicometrico,tecnico,idiomas,practico',
            'estado' => 'required|in:borrador,activo,finalizado',
            'puntaje_minimo' => 'required|integer|min:0|max:100',
            'duracion_minutos' => 'nullable|integer|min:1',
            'intentos_permitidos' => 'required|integer|min:1',
            'anonima' => 'boolean',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'aleatorizar_preguntas' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $examen = Examen::create([
            'titulo' => $request->titulo,
            'instrucciones' => $request->instrucciones,
            'tipo' => $request->tipo,
            'estado' => $request->estado,
            'puntaje_minimo' => $request->puntaje_minimo,
            'duracion_minutos' => $request->duracion_minutos,
            'intentos_permitidos' => $request->intentos_permitidos,
            'anonima' => $request->anonima ?? false,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'aleatorizar_preguntas' => $request->aleatorizar_preguntas ?? false,
            'usuario_creador_id' => $request->user()->id
        ]);

        return response()->json([
            'success' => true,
            'data' => $examen,
            'message' => 'Examen creado exitosamente'
        ], 201);
    }

    // Actualizar examen
    public function update(Request $request, $id)
    {
        $examen = Examen::find($id);

        if (!$examen) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no encontrado'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'titulo' => 'sometimes|required|string|max:255',
            'instrucciones' => 'nullable|string',
            'estado' => 'sometimes|in:borrador,activo,finalizado',
            'puntaje_minimo' => 'sometimes|required|integer|min:0|max:100',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $examen->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $examen,
            'message' => 'Examen actualizado exitosamente'
        ]);
    }

    // Eliminar examen (soft delete)
    public function destroy($id)
    {
        $examen = Examen::find($id);

        if (!$examen) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no encontrado'
            ], 404);
        }

        $examen->delete();

        return response()->json([
            'success' => true,
            'message' => 'Examen eliminado exitosamente'
        ]);
    }

    // Obtener estadísticas del examen
    public function estadisticas($id)
    {
        $examen = Examen::with('resultados')->find($id);

        if (!$examen) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no encontrado'
            ], 404);
        }

        $estadisticas = $examen->estadisticas();

        return response()->json([
            'success' => true,
            'data' => [
                'examen' => $examen->only(['id', 'titulo', 'tipo', 'puntaje_minimo']),
                'estadisticas' => $estadisticas
            ]
        ]);
    }

    // Iniciar examen para un usuario
    public function iniciar(Request $request, $id)
    {
        $examen = Examen::with('preguntas')->find($id);

        if (!$examen) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no encontrado'
            ], 404);
        }

        if (!$examen->esta_disponible) {
            return response()->json([
                'success' => false,
                'message' => 'El examen no está disponible'
            ], 400);
        }

        // Verificar si el usuario puede intentar (si no es anónimo)
        $usuarioId = $request->user()->id ?? null;

        if (!$examen->anonima && !$examen->puedeIntentar($usuarioId)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes intentos disponibles para este examen'
            ], 400);
        }

        // Preparar preguntas
        $preguntas = $examen->preguntas;
        if ($examen->aleatorizar_preguntas) {
            $preguntas = $preguntas->shuffle();
        }

        // Si es anónimo, generar un token temporal
        $token = null;
        if ($examen->anonima) {
            $token = md5(uniqid() . time());
        }

        return response()->json([
            'success' => true,
            'data' => [
                'examen' => $examen->only(['id', 'titulo', 'instrucciones', 'duracion_minutos', 'anonima']),
                'preguntas' => $preguntas,
                'tiempo_limite_segundos' => $examen->duracion_segundos,
                'token_anonimo' => $token
            ]
        ]);
    }

    // Verificar si un examen está disponible
    public function verificarDisponibilidad($id)
    {
        $examen = Examen::find($id);

        if (!$examen) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'disponible' => $examen->esta_disponible,
                'examen' => $examen->only(['id', 'titulo', 'estado', 'fecha_inicio', 'fecha_fin'])
            ]
        ]);
    }

    // Restaurar examen eliminado
    public function restaurar($id)
    {
        $examen = Examen::withTrashed()->find($id);

        if (!$examen) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no encontrado'
            ], 404);
        }

        if (!$examen->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'El examen no está eliminado'
            ], 400);
        }

        $examen->restore();

        return response()->json([
            'success' => true,
            'data' => $examen,
            'message' => 'Examen restaurado exitosamente'
        ]);
    }

    // Listar exámenes eliminados
    public function eliminados(Request $request)
    {
        $examenes = Examen::onlyTrashed()
            ->with('usuarioCreador')
            ->orderBy('deleted_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $examenes
        ]);
    }

    // Obtener exámenes disponibles públicamente
    public function disponiblesPublicos()
    {
        $examenes = Examen::where('anonima', true)
            ->where('estado', 'activo')
            ->where(function ($query) {
                $now = now();
                $query->whereNull('fecha_inicio')
                    ->orWhere('fecha_inicio', '<=', $now);
            })
            ->where(function ($query) {
                $now = now();
                $query->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', $now);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $examenes
        ]);
    }
}
