<?php

namespace App\Http\Controllers;

use App\Models\Examen;
use App\Models\PreguntaExamen;
use App\Models\ResultadoExamen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ExamenController extends Controller
{
    // Listar todos los exámenes
    public function index(Request $request)
    {
        $query = Examen::with(['usuario', 'preguntas']);

        // Filtros
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('tipo')) {
            $query->where('tipo_examen', $request->tipo);
        }

        if ($request->has('dificultad')) {
            $query->where('dificultad', $request->dificultad);
        }

        if ($request->has('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        // Ordenar
        $query->orderBy('created_at', 'desc');

        // Paginar
        $examenes = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $examenes,
            'message' => 'Exámenes obtenidos exitosamente'
        ]);
    }

    // Obtener estadísticas
    public function stats()
    {
        $total = Examen::count();
        $activos = Examen::where('estado', 'activo')->count();
        $borradores = Examen::where('estado', 'borrador')->count();
        $finalizados = Examen::where('estado', 'finalizado')->count();
        $inactivos = Examen::where('estado', 'inactivo')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $total,
                'activos' => $activos,
                'borradores' => $borradores,
                'finalizados' => $finalizados,
                'inactivos' => $inactivos
            ]
        ]);
    }

    // Mostrar un examen específico
    public function show($id)
    {
        $examen = Examen::with([
            'usuario',
            'preguntas' => function ($query) {
                $query->orderBy('orden');
            },
            'preguntas.opciones' => function ($query) {
                $query->orderBy('orden');
            }
        ])->find($id);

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
            'descripcion' => 'nullable|string',
            'tipo_examen' => 'required|in:evaluacion_conocimientos,certificacion,practico,teorico,habilidades',
            'dificultad' => 'required|in:basico,intermedio,avanzado',
            'estado' => 'required|in:activo,inactivo,borrador,finalizado',
            'puntaje_minimo' => 'required|integer|min:0|max:100',
            'duracion_minutos' => 'required|integer|min:1',
            'intentos_permitidos' => 'required|integer|min:1',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'mostrar_resultados' => 'boolean',
            'aleatorizar_preguntas' => 'boolean',
            'preguntas' => 'required|array|min:1',
            'preguntas.*.texto' => 'required|string',
            'preguntas.*.tipo' => 'required|in:opcion_unica,opcion_multiple,verdadero_falso,texto_corto,texto_largo,emparejamiento',
            'preguntas.*.puntaje' => 'required|integer|min:1',
            'preguntas.*.explicacion' => 'nullable|string',
            'preguntas.*.categoria' => 'nullable|string',
            'preguntas.*.opciones' => 'required_if:preguntas.*.tipo,opcion_unica,opcion_multiple,verdadero_falso,emparejamiento|array',
            'preguntas.*.opciones.*.texto' => 'required|string',
            'preguntas.*.opciones.*.correcta' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Calcular puntaje total
            $puntajeTotal = collect($request->preguntas)->sum('puntaje');

            // Crear examen
            $examen = Examen::create([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'tipo_examen' => $request->tipo_examen,
                'dificultad' => $request->dificultad,
                'estado' => $request->estado,
                'puntaje_minimo' => $request->puntaje_minimo,
                'puntaje_total' => $puntajeTotal,
                'duracion_minutos' => $request->duracion_minutos,
                'intentos_permitidos' => $request->intentos_permitidos,
                'fecha_inicio' => $request->fecha_inicio,
                'fecha_fin' => $request->fecha_fin,
                'mostrar_resultados' => $request->mostrar_resultados ?? true,
                'aleatorizar_preguntas' => $request->aleatorizar_preguntas ?? false,
                'usuario_id' => $request->user()->id ?? $request->usuario_id,
                'configuracion' => $request->configuracion ?? []
            ]);

            // Crear preguntas
            foreach ($request->preguntas as $index => $preguntaData) {
                $pregunta = PreguntaExamen::create([
                    'examen_id' => $examen->id,
                    'texto' => $preguntaData['texto'],
                    'tipo' => $preguntaData['tipo'],
                    'puntaje' => $preguntaData['puntaje'],
                    'explicacion' => $preguntaData['explicacion'] ?? null,
                    'categoria' => $preguntaData['categoria'] ?? null,
                    'orden' => $index + 1
                ]);

                // Crear opciones si aplica
                if (
                    in_array($preguntaData['tipo'], ['opcion_unica', 'opcion_multiple', 'verdadero_falso', 'emparejamiento'])
                    && isset($preguntaData['opciones'])
                ) {

                    foreach ($preguntaData['opciones'] as $opcionIndex => $opcionData) {
                        $pregunta->opciones()->create([
                            'texto' => $opcionData['texto'],
                            'correcta' => $opcionData['correcta'] ?? false,
                            'orden' => $opcionIndex + 1
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'data' => $examen->load('preguntas.opciones'),
                'message' => 'Examen creado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear examen: ' . $e->getMessage()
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
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|required|in:activo,inactivo,borrador,finalizado',
            'puntaje_minimo' => 'sometimes|required|integer|min:0|max:100',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'preguntas' => 'sometimes|array|min:1',
            'preguntas.*.texto' => 'required|string',
            'preguntas.*.tipo' => 'required|in:opcion_unica,opcion_multiple,verdadero_falso,texto_corto,texto_largo,emparejamiento',
            'preguntas.*.puntaje' => 'required|integer|min:1',
            'preguntas.*.explicacion' => 'nullable|string',
            'preguntas.*.categoria' => 'nullable|string',
            'preguntas.*.opciones' => 'required_if:preguntas.*.tipo,opcion_unica,opcion_multiple,verdadero_falso,emparejamiento|array',
            'preguntas.*.opciones.*.texto' => 'required|string',
            'preguntas.*.opciones.*.correcta' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Actualizar examen
            $examen->update($request->only([
                'titulo',
                'descripcion',
                'estado',
                'puntaje_minimo',
                'fecha_inicio',
                'fecha_fin',
                'mostrar_resultados',
                'aleatorizar_preguntas',
                'configuracion'
            ]));

            // Actualizar preguntas si se proporcionan
            if ($request->has('preguntas')) {
                // Eliminar preguntas existentes
                $examen->preguntas()->delete();

                // Calcular nuevo puntaje total
                $puntajeTotal = collect($request->preguntas)->sum('puntaje');
                $examen->update(['puntaje_total' => $puntajeTotal]);

                // Crear nuevas preguntas
                foreach ($request->preguntas as $index => $preguntaData) {
                    $pregunta = PreguntaExamen::create([
                        'examen_id' => $examen->id,
                        'texto' => $preguntaData['texto'],
                        'tipo' => $preguntaData['tipo'],
                        'puntaje' => $preguntaData['puntaje'],
                        'explicacion' => $preguntaData['explicacion'] ?? null,
                        'categoria' => $preguntaData['categoria'] ?? null,
                        'orden' => $index + 1
                    ]);

                    // Crear opciones si aplica
                    if (
                        in_array($preguntaData['tipo'], ['opcion_unica', 'opcion_multiple', 'verdadero_falso', 'emparejamiento'])
                        && isset($preguntaData['opciones'])
                    ) {

                        foreach ($preguntaData['opciones'] as $opcionIndex => $opcionData) {
                            $pregunta->opciones()->create([
                                'texto' => $opcionData['texto'],
                                'correcta' => $opcionData['correcta'] ?? false,
                                'orden' => $opcionIndex + 1
                            ]);
                        }
                    }
                }
            }

            return response()->json([
                'success' => true,
                'data' => $examen->load('preguntas.opciones'),
                'message' => 'Examen actualizado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar examen: ' . $e->getMessage()
            ], 500);
        }
    }

    // Eliminar examen
    public function destroy($id)
    {
        $examen = Examen::find($id);

        if (!$examen) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no encontrado'
            ], 404);
        }

        try {
            $examen->delete();

            return response()->json([
                'success' => true,
                'message' => 'Examen eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar examen: ' . $e->getMessage()
            ], 500);
        }
    }

    // Obtener resultados de un examen
    public function resultados($id)
    {
        $examen = Examen::with(['resultados.usuario'])->find($id);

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
                'examen' => $examen,
                'resultados' => $examen->resultados()->paginate(20),
                'estadisticas' => $estadisticas
            ]
        ]);
    }

    // Iniciar examen para un usuario
    public function iniciar(Request $request, $id)
    {
        $examen = Examen::find($id);

        if (!$examen || !$examen->estaDisponible()) {
            return response()->json([
                'success' => false,
                'message' => 'Examen no disponible'
            ], 400);
        }

        $usuarioId = $request->user()->id ?? $request->usuario_id;

        if (!$examen->puedeIntentar($usuarioId)) {
            return response()->json([
                'success' => false,
                'message' => 'No tiene intentos disponibles'
            ], 400);
        }

        // Verificar tiempo entre intentos
        $tiempoRestante = $examen->tiempoRestanteParaUsuario($usuarioId);
        if ($tiempoRestante > 0) {
            return response()->json([
                'success' => false,
                'message' => "Debe esperar {$tiempoRestante} minutos antes de intentar nuevamente",
                'tiempo_restante' => $tiempoRestante
            ], 400);
        }

        // Obtener número de intento
        $intentoNumero = ResultadoExamen::where('examen_id', $id)
            ->where('usuario_id', $usuarioId)
            ->count() + 1;

        // Crear resultado inicial
        $resultado = ResultadoExamen::create([
            'examen_id' => $id,
            'usuario_id' => $usuarioId,
            'intento_numero' => $intentoNumero,
            'fecha_inicio' => now(),
            'estado' => 'en_progreso',
            'respuestas' => []
        ]);

        // Obtener preguntas (aleatorizadas si está configurado)
        $preguntas = $examen->preguntas;

        return response()->json([
            'success' => true,
            'data' => [
                'examen' => $examen,
                'resultado_id' => $resultado->id,
                'preguntas' => $preguntas,
                'tiempo_limite_segundos' => $examen->duracion_segundos,
                'fecha_inicio' => $resultado->fecha_inicio
            ]
        ]);
    }

    // Enviar respuestas y calificar
    public function calificar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'resultado_id' => 'required|exists:resultados_examen,id',
            'respuestas' => 'required|array',
            'tiempo_utilizado' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $resultado = ResultadoExamen::find($request->resultado_id);
        $examen = $resultado->examen;

        if (!$resultado || $resultado->estado !== 'en_progreso') {
            return response()->json([
                'success' => false,
                'message' => 'Resultado no válido o ya finalizado'
            ], 400);
        }

        try {
            $puntajeTotal = 0;
            $detallesCalificacion = [];

            // Calificar cada respuesta
            foreach ($request->respuestas as $preguntaId => $respuestaUsuario) {
                $pregunta = PreguntaExamen::with('opciones')->find($preguntaId);

                if (!$pregunta) {
                    continue;
                }

                $esCorrecta = $pregunta->verificarRespuesta($respuestaUsuario);
                $puntajePregunta = $esCorrecta ? $pregunta->puntaje : 0;
                $puntajeTotal += $puntajePregunta;

                $detallesCalificacion[] = [
                    'pregunta_id' => $preguntaId,
                    'pregunta_texto' => $pregunta->texto,
                    'respuesta_usuario' => $respuestaUsuario,
                    'correcta' => $esCorrecta,
                    'puntaje_obtenido' => $puntajePregunta,
                    'puntaje_maximo' => $pregunta->puntaje,
                    'retroalimentacion' => $pregunta->retroalimentacion
                ];
            }

            // Calcular porcentaje
            $porcentaje = $examen->puntaje_total > 0
                ? round(($puntajeTotal / $examen->puntaje_total) * 100, 2)
                : 0;

            $aprobado = $examen->esAprobado($puntajeTotal);

            // Actualizar resultado
            $resultado->update([
                'puntaje_obtenido' => $puntajeTotal,
                'porcentaje' => $porcentaje,
                'aprobado' => $aprobado,
                'tiempo_utilizado' => $request->tiempo_utilizado,
                'fecha_fin' => now(),
                'respuestas' => $request->respuestas,
                'detalles_calificacion' => $detallesCalificacion,
                'estado' => 'completado'
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'resultado' => $resultado,
                    'resumen' => [
                        'puntaje_total' => $puntajeTotal,
                        'porcentaje' => $porcentaje,
                        'aprobado' => $aprobado,
                        'puntaje_minimo_requerido' => $examen->puntaje_minimo,
                        'puntaje_maximo_posible' => $examen->puntaje_total,
                        'tiempo_utilizado' => $request->tiempo_utilizado,
                        'detalles' => $detallesCalificacion
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al calificar examen: ' . $e->getMessage()
            ], 500);
        }
    }
}
