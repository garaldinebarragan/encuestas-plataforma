<?php

namespace App\Http\Controllers;

use App\Models\Examen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PreguntaExamen;
use App\Models\OpcionExamen;
use Illuminate\Support\Facades\Auth;

class ExamenController extends Controller
{
    // Listar todos los exámenes
    public function index(Request $request)
    {
        $query = Examen::with(['usuarioCreador', 'preguntas']); // Agregar relaciones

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
        try {
            $examen = Examen::with(['usuarioCreador', 'preguntas.opciones'])->find($id);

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

        } catch (\Exception $e) {
            Log::error('Error en ExamenController@show: ' . $e->getMessage(), [
                'id'    => $id,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener examen',
                'debug'   => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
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
            'aleatorizar_preguntas' => 'boolean',
            'preguntas' => 'required|array|min:1', // Agregar validación de preguntas
            'preguntas.*.texto' => 'required|string',
            'preguntas.*.tipo' => 'required|in:opcion_unica,opcion_multiple,verdadero_falso,texto_libre,emparejamiento',
            'preguntas.*.puntaje' => 'required|integer|min:1',
            'preguntas.*.explicacion' => 'nullable|string',
            'preguntas.*.categoria' => 'nullable|string',
            'preguntas.*.orden' => 'required|integer',
            'preguntas.*.opciones' => 'sometimes|array',
            'preguntas.*.opciones.*.texto' => 'required_if:preguntas.*.tipo,opcion_unica,opcion_multiple,verdadero_falso,emparejamiento|string',
            'preguntas.*.opciones.*.correcta' => 'sometimes|boolean',
            'preguntas.*.opciones.*.orden' => 'sometimes|integer',
            'preguntas.*.opciones.*.emparejamiento_id' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        $usuarioId = Auth::id();

        try {
            // Crear examen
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
                'usuario_creador_id' => $usuarioId
            ]);

            // Crear preguntas y opciones
            if ($request->has('preguntas')) {
                foreach ($request->preguntas as $preguntaData) {
                    $pregunta = $examen->preguntas()->create([
                        'texto' => $preguntaData['texto'],
                        'tipo' => $preguntaData['tipo'],
                        'puntaje' => $preguntaData['puntaje'],
                        'explicacion' => $preguntaData['explicacion'] ?? null,
                        'categoria' => $preguntaData['categoria'] ?? null,
                        'orden' => $preguntaData['orden']
                    ]);

                    // Crear opciones si existen
                    if (isset($preguntaData['opciones']) && is_array($preguntaData['opciones'])) {
                        foreach ($preguntaData['opciones'] as $opcionData) {
                            $pregunta->opciones()->create([
                                'texto' => $opcionData['texto'],
                                'correcta' => $opcionData['correcta'] ?? false,
                                'orden' => $opcionData['orden'] ?? 1,
                                'emparejamiento_id' => $opcionData['emparejamiento_id'] ?? null
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $examen->load(['preguntas', 'preguntas.opciones']),
                'message' => 'Examen creado exitosamente'
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el examen: ' . $e->getMessage()
            ], 500);
        }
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
            'tipo' => 'sometimes|in:conocimientos,psicometrico,tecnico,idiomas,practico',
            'estado' => 'sometimes|in:borrador,activo,finalizado',
            'puntaje_minimo' => 'sometimes|required|integer|min:0|max:100',
            'duracion_minutos' => 'nullable|integer|min:1',
            'intentos_permitidos' => 'sometimes|integer|min:1',
            'anonima' => 'sometimes|boolean',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'aleatorizar_preguntas' => 'sometimes|boolean',
            'mostrar_resultados' => 'sometimes|boolean',
            'preguntas' => 'sometimes|array',
            'preguntas.*.id' => 'nullable|integer',
            'preguntas.*.texto' => 'required|string',
            'preguntas.*.tipo' => 'required|in:opcion_unica,opcion_multiple,verdadero_falso,texto_libre,emparejamiento',
            'preguntas.*.puntaje' => 'required|integer|min:1',
            'preguntas.*.explicacion' => 'nullable|string',
            'preguntas.*.orden' => 'required|integer',
            'preguntas.*.opciones' => 'sometimes|array',
            'preguntas.*.opciones.*.id' => 'nullable|integer',
            'preguntas.*.opciones.*.texto' => 'required|string',
            'preguntas.*.opciones.*.correcta' => 'sometimes|boolean',
            'preguntas.*.opciones.*.orden' => 'sometimes|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Actualizar datos básicos del examen
            $datosExamen = $request->except(['preguntas', '_token']);
            $examen->update($datosExamen);

            // Procesar preguntas si se incluyen en la solicitud
            if ($request->has('preguntas') && is_array($request->get('preguntas'))) {
                $preguntasIds = [];

                foreach ($request->get('preguntas') as $preguntaData) {
                    $preguntaId = $preguntaData['id'] ?? null;

                    if ($preguntaId) {
                        // Actualizar pregunta existente
                        $pregunta = PreguntaExamen::find($preguntaId);
                        if ($pregunta) {
                            $pregunta->update([
                                'texto' => $preguntaData['texto'],
                                'tipo' => $preguntaData['tipo'],
                                'puntaje' => $preguntaData['puntaje'],
                                'explicacion' => $preguntaData['explicacion'] ?? null,
                                'orden' => $preguntaData['orden']
                            ]);
                            $preguntasIds[] = $preguntaId;
                        }
                    } else {
                        // Crear nueva pregunta
                        $pregunta = PreguntaExamen::create([
                            'examen_id' => $examen->id,
                            'texto' => $preguntaData['texto'],
                            'tipo' => $preguntaData['tipo'],
                            'puntaje' => $preguntaData['puntaje'],
                            'explicacion' => $preguntaData['explicacion'] ?? null,
                            'orden' => $preguntaData['orden']
                        ]);
                        $preguntasIds[] = $pregunta->id;
                    }

                    // Procesar opciones si existen
                    if (isset($preguntaData['opciones']) && is_array($preguntaData['opciones'])) {
                        $opcionesIds = [];

                        foreach ($preguntaData['opciones'] as $opcionData) {
                            $opcionId = $opcionData['id'] ?? null;

                            if ($opcionId) {
                                // Actualizar opción existente
                                $opcion = OpcionExamen::find($opcionId);
                                if ($opcion) {
                                    $opcion->update([
                                        'texto' => $opcionData['texto'],
                                        'correcta' => $opcionData['correcta'] ?? false,
                                        'orden' => $opcionData['orden'] ?? 1
                                    ]);
                                    $opcionesIds[] = $opcionId;
                                }
                            } else {
                                // Crear nueva opción
                                $opcion = OpcionExamen::create([
                                    'pregunta_id' => $pregunta->id,
                                    'texto' => $opcionData['texto'],
                                    'correcta' => $opcionData['correcta'] ?? false,
                                    'orden' => $opcionData['orden'] ?? 1
                                ]);
                                $opcionesIds[] = $opcion->id;
                            }
                        }

                        // Eliminar opciones que no estén en la solicitud y que no tengan respuestas
                        $opcionesAEliminar = OpcionExamen::where('pregunta_id', $pregunta->id)
                            ->whereNotIn('id', $opcionesIds)
                            ->whereDoesntHave('respuestasUsuario')
                            ->pluck('id');

                        if ($opcionesAEliminar->isNotEmpty()) {
                            OpcionExamen::whereIn('id', $opcionesAEliminar)->delete();
                        }
                    }
                }

                // Eliminar preguntas que no estén en la solicitud y que no tengan respuestas
                $preguntasAEliminar = PreguntaExamen::where('examen_id', $examen->id)
                    ->whereNotIn('id', $preguntasIds)
                    ->whereDoesntHave('respuestasUsuario')
                    ->pluck('id');

                if ($preguntasAEliminar->isNotEmpty()) {
                    PreguntaExamen::whereIn('id', $preguntasAEliminar)->delete();
                }
            }

            DB::commit();

            // Cargar el examen actualizado con sus relaciones
            $examenActualizado = Examen::with(['usuarioCreador', 'preguntas.opciones'])->find($examen->id);

            return response()->json([
                'success' => true,
                'data' => $examenActualizado,
                'message' => 'Examen actualizado exitosamente'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el examen: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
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

    public function preguntas($id)
    {
        try {
            // Verificar que el examen existe
            $examen = Examen::find($id);

            if (!$examen) {
                return response()->json([
                    'success' => false,
                    'message' => 'Examen no encontrado'
                ], 404);
            }

            // Obtener preguntas con sus opciones, ordenadas
            $preguntas = PreguntaExamen::where('examen_id', $id)
                ->orderBy('orden', 'asc')
                ->with(['opciones' => function ($query) {
                    $query->orderBy('orden', 'asc');
                }])
                ->get();

            return response()->json([
                'success' => true,
                'data' => $preguntas
            ]);
        } catch (\Exception $e) {
            Log::error('Error en ExamenController@preguntas: ' . $e->getMessage(), [
                'examen_id' => $id,
                'exception' => $e
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor al obtener preguntas'
            ], 500);
        }
    }
}
