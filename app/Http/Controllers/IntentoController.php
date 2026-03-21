<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResultadoExamen;
use App\Models\PreguntaExamen;
use App\Models\RespuestaUsuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Examen;


class IntentoController extends Controller
{
    /**
     * Verifica si el usuario autenticado tiene alguno de los roles dados.
     * Intenta usar Spatie; si no, usa el campo 'rol' de la BD.
     */
    private function userHasAnyRole(array $roles): bool
    {
        $user = Auth::user();
        if (!$user) return false;

        // Intentar con Spatie
        if (method_exists($user, 'hasAnyRole')) {
            return $user->hasAnyRole($roles);
        }

        // Fallback al campo 'rol'
        return in_array($user->rol, $roles);
    }

    /**
     * Convierte la respuesta (ID o array de IDs) a texto legible para mostrar
     */
    private function getRespuestaTexto($resp, $pregunta)
    {
        if (is_numeric($resp)) {
            $opcion = $pregunta->opciones()->find($resp);
            return $opcion ? $opcion->texto : $resp;
        } elseif (is_array($resp)) {
            $textos = [];
            foreach ($resp as $id) {
                if (is_numeric($id)) {
                    $opcion = $pregunta->opciones()->find($id);
                    if ($opcion) $textos[] = $opcion->texto;
                } else {
                    $textos[] = $id;
                }
            }
            return $textos;
        } else {
            return $resp;
        }
    }

    /**
     * Crear un intento para un examen
     */
    public function store(Request $request, $examenId)
    {
        $usuarioId = Auth::id();
        if (!$usuarioId) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no autenticado. Por favor, inicie sesión.'
            ], 401);
        }

        try {
            $examen = Examen::findOrFail($examenId);
            $limiteIntentos = $examen->intentos_permitidos;

            $intentosCompletados = ResultadoExamen::where('examen_id', $examenId)
                ->where('usuario_id', $usuarioId)
                ->where('estado', 'completado')
                ->count();

            if ($limiteIntentos !== null && $limiteIntentos > 0 && $intentosCompletados >= $limiteIntentos) {
                return response()->json([
                    'success' => false,
                    'message' => "Has alcanzado el número máximo de intentos permitidos ({$limiteIntentos}).",
                    'data' => [
                        'limite' => $limiteIntentos,
                        'intentos_realizados' => $intentosCompletados
                    ]
                ], 403);
            }

            $intentoExistente = ResultadoExamen::where('examen_id', $examenId)
                ->where('usuario_id', $usuarioId)
                ->where('estado', 'en_progreso')
                ->first();

            if ($intentoExistente) {
                return response()->json([
                    'success' => true,
                    'data' => ['id' => $intentoExistente->id],
                    'message' => 'Se encontró un intento existente'
                ]);
            }

            $intentoNumero = ResultadoExamen::where('examen_id', $examenId)
                ->where('usuario_id', $usuarioId)
                ->count() + 1;

            $resultado = ResultadoExamen::create([
                'examen_id' => $examenId,
                'usuario_id' => $usuarioId,
                'estado' => 'en_progreso',
                'fecha_inicio' => now(),
                'fecha_fin' => now(),
                'intento_numero' => $intentoNumero,
                'respuestas' => [],
                'puntaje_obtenido' => 0,
                'porcentaje' => 0.00,
                'aprobado' => false,
                'tiempo_utilizado' => 0,
                'detalles_calificacion' => null
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $resultado->id,
                    'intento_numero' => $intentoNumero
                ],
                'message' => 'Intento creado exitosamente'
            ]);
        } catch (\Exception $e) {
            Log::error('Error al crear intento: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear intento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Guardar respuestas (en AMBAS tablas)
     */
    public function guardarRespuestas(Request $request, $intentoId)
    {
        $usuarioId = Auth::id();
        if (!$usuarioId) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'respuestas'               => 'required|array',
            'respuestas.*.pregunta_id' => 'required|integer',
            'respuestas.*.respuesta'   => 'nullable',
            'es_borrador'              => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error en validación',
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $resultado = ResultadoExamen::find($intentoId);
            if (!$resultado) {
                return response()->json(['success' => false, 'message' => 'Intento no encontrado'], 404);
            }

            if ($resultado->usuario_id !== $usuarioId) {
                return response()->json(['success' => false, 'message' => 'Sin permiso'], 403);
            }

            if ($resultado->estado === 'completado') {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pueden modificar respuestas de un examen ya completado'
                ], 400);
            }

            $respuestas  = $request->input('respuestas', []);
            $esBorrador  = $request->boolean('es_borrador', true);

            // Actualizar snapshot en resultados_examen
            $resultado->respuestas = $respuestas; // requiere cast 'array' en el modelo
            $resultado->estado     = 'en_progreso';
            $resultado->save();

            // Guardar detalle en respuestas_usuario
            foreach ($respuestas as $r) {
                $preguntaId      = $r['pregunta_id'] ?? null;
                $resp            = $r['respuesta'] ?? null;
                $tiempoRespuesta = $r['tiempo_respuesta'] ?? 0;

                if (!$preguntaId) continue;

                // Cargar pregunta con sus opciones en memoria (evita N+1)
                $pregunta = PreguntaExamen::with('opciones')->find($preguntaId);
                if (!$pregunta) continue;

                // Valores por defecto para esta fila
                $opcionId       = null;
                $respuestaTexto = null;
                $respuestaJson  = null;

                switch ($pregunta->tipo) {

                    case 'opcion_unica':
                    case 'verdadero_falso':
                        if ($resp !== null) {
                            $opcion = $pregunta->opciones->firstWhere('id', (int) $resp);

                            if (!$opcion) {
                                // Fallback: el frontend mandó texto en lugar de ID
                                $opcion = $pregunta->opciones->firstWhere('texto', $resp);
                            }

                            if ($opcion) {
                                $opcionId       = $opcion->id;
                                $respuestaTexto = $opcion->texto;
                                $respuestaJson  = ['opcion_id' => $opcion->id]; // ✅ array, compatible con cast
                            }
                        }
                        break;

                    case 'opcion_multiple':
                        $items         = is_array($resp) ? $resp : [$resp];
                        $idsValidos    = [];
                        $textosValidos = [];

                        foreach ($items as $item) {
                            $opcion = is_numeric($item)
                                ? $pregunta->opciones->firstWhere('id', (int) $item)
                                : $pregunta->opciones->firstWhere('texto', $item);

                            if ($opcion) {
                                $idsValidos[]    = $opcion->id;
                                $textosValidos[] = $opcion->texto;
                            }
                        }

                        $opcionId       = $idsValidos[0] ?? null;
                        $respuestaTexto = implode(', ', $textosValidos);
                        $respuestaJson  = $idsValidos; // ✅ ya es array
                        break;

                    default:
                        // texto_corto, texto_largo, etc.
                        $respuestaTexto = (string) ($resp ?? '');
                        $respuestaJson  = null; // ✅ no forzar un string dentro de cast array
                        break;
                }

                RespuestaUsuario::updateOrCreate(
                    [
                        'resultado_id' => $resultado->id,
                        'pregunta_id'  => $preguntaId,
                    ],
                    [
                        'opcion_id'        => $opcionId,
                        'respuesta_texto'  => $respuestaTexto,
                        'respuesta_json'   => $respuestaJson,  // array o null, nunca string/int suelto
                        'tiempo_respuesta' => (int) $tiempoRespuesta,
                        'puntaje_obtenido' => 0,
                        'correcta'         => false,
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $esBorrador ? 'Borrador guardado' : 'Respuestas guardadas',
                'data'    => [
                    'id'               => $resultado->id,
                    'estado'           => $resultado->estado,
                    'total_respuestas' => count($respuestas),
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al guardar respuestas: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar respuestas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Finalizar intento y calificar
     */
    public function finalizar(Request $request, $intentoId)
    {
        $usuarioId = Auth::id();
        if (!$usuarioId) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        $request->validate([
            'tiempo_utilizado'    => 'nullable|integer',
            'forzar_finalizacion' => 'boolean'
        ]);

        DB::beginTransaction();
        try {
            $resultado = ResultadoExamen::with('examen')->findOrFail($intentoId);

            if ($resultado->usuario_id !== $usuarioId) {
                return response()->json(['success' => false, 'message' => 'Sin permiso'], 403);
            }

            if ($resultado->estado === 'completado' && !$request->boolean('forzar_finalizacion')) {
                return response()->json(['success' => false, 'message' => 'Ya completado'], 400);
            }

            $tiempoUtilizado     = $request->input('tiempo_utilizado', $resultado->tiempo_utilizado);

            // ✅ Fix: manejar el cast array correctamente
            $respuestas = is_array($resultado->respuestas)
                ? $resultado->respuestas
                : (json_decode($resultado->respuestas, true) ?? []);

            $puntajeObtenido     = 0;
            $puntajeTotalPosible = 0;
            $detalles            = [];

            foreach ($respuestas as $r) {
                $preguntaId = $r['pregunta_id'] ?? null;
                $resp       = $r['respuesta'] ?? null;

                if (!$preguntaId) continue;

                $pregunta = PreguntaExamen::with('opciones')->find($preguntaId);
                if (!$pregunta) continue;

                $esCorrecta = $pregunta->verificarRespuesta($resp);
                $puntos     = $esCorrecta ? ($pregunta->puntaje ?? 1) : 0;

                $puntajeObtenido     += $puntos;
                $puntajeTotalPosible += ($pregunta->puntaje ?? 1);

                $detalles[] = [
                    'pregunta_id'      => $preguntaId,
                    'respuesta_usuario' => $this->getRespuestaTexto($resp, $pregunta),
                    'correcta'         => (bool) $esCorrecta,
                    'puntos_obtenidos' => $puntos,
                    'puntos_totales'   => $pregunta->puntaje ?? 1,
                ];

                // ✅ Actualizar respuestas_usuario con resultado de calificación
                RespuestaUsuario::where('resultado_id', $resultado->id)
                    ->where('pregunta_id', $preguntaId)
                    ->update([
                        'puntaje_obtenido' => $puntos,
                        'correcta'         => (bool) $esCorrecta,
                    ]);
            }

            $porcentaje = $puntajeTotalPosible > 0
                ? round(($puntajeObtenido / $puntajeTotalPosible) * 100, 2)
                : 0;

            $aprobado = $porcentaje >= ($resultado->examen->puntaje_minimo ?? 70);

            // Detectar si necesita revisión manual (texto_libre)
            $requiereRevisionManual = false;
            $tieneTextoLibre = false;

            // Verificar si alguna respuesta es texto_libre
            foreach ($respuestas as $r) {
                $preguntaId = $r['pregunta_id'] ?? null;
                if ($preguntaId) {
                    $pregunta = PreguntaExamen::find($preguntaId);
                    if ($pregunta && in_array($pregunta->tipo, ['texto_libre', 'texto_corto', 'texto_largo'])) {
                        $tieneTextoLibre = true;
                        break;
                    }
                }
            }

            // Marcar respuestas texto_libre como pendiente_revision
            if ($tieneTextoLibre) {
                RespuestaUsuario::where('resultado_id', $intentoId)
                    ->whereHas('pregunta', function ($q) {
                        $q->whereIn('tipo', ['texto_libre', 'texto_corto', 'texto_largo']);
                    })
                    ->update([
                        'pendiente_revision' => true,
                        'puntaje_obtenido' => 0,
                        'correcta' => false
                    ]);

                $requiereRevisionManual = true;
                $resultado->estado = 'pendiente_revision';
            }

            $resultado->detalles_calificacion = $detalles;
            $resultado->puntaje_obtenido      = $puntajeObtenido;
            $resultado->porcentaje            = $porcentaje;
            $resultado->aprobado              = $aprobado && !$requiereRevisionManual;
            $resultado->tiempo_utilizado      = $tiempoUtilizado;
            $resultado->fecha_fin             = now();
            $resultado->estado                = $requiereRevisionManual ? 'pendiente_revision' : 'completado';
            $resultado->save();

            // Añadir info en respuesta
            $responseData = [
                'puntaje_obtenido'      => $puntajeObtenido,
                'puntaje_total_posible' => $puntajeTotalPosible,
                'porcentaje'            => $porcentaje,
                'aprobado'              => $aprobado && !$requiereRevisionManual,
                'detalles'              => $detalles,
                'tiempo_utilizado'      => $tiempoUtilizado,
                'requiere_revision_manual' => $requiereRevisionManual,
            ];

            if ($requiereRevisionManual) {
                $responseData['message_revision'] = 'Tu examen contiene respuestas de texto libre que requieren revisión manual. Recibirás tu calificación final cuando el evaluador las revise.';
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Examen completado exitosamente',
                'data'    => [
                    'puntaje_obtenido'      => $puntajeObtenido,
                    'puntaje_total_posible' => $puntajeTotalPosible,
                    'porcentaje'            => $porcentaje,
                    'aprobado'              => $aprobado,
                    'detalles'              => $detalles,
                    'tiempo_utilizado'      => $tiempoUtilizado,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al finalizar intento: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al finalizar'], 500);
        }
    }

    // Ejemplo en Laravel
    /**
     * Calificar manualmente respuestas de texto libre
     * Solo administradores y coordinadores
     */
    public function calificarManual(Request $request, $intentoId)
    {
        $usuario = Auth::user();
        if (!$usuario) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        if (!$this->userHasAnyRole(['Administrador', 'Coordinador'])) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $request->validate([
            'calificaciones'                  => 'required|array|min:1',
            'calificaciones.*.respuesta_id'   => 'required|integer',
            'calificaciones.*.puntaje_obtenido' => 'required|numeric|min:0',
            'calificaciones.*.comentario'     => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $resultado = ResultadoExamen::with('examen')->findOrFail($intentoId);

            if (!in_array($resultado->estado, ['pendiente_revision', 'completado'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'El intento no está en un estado válido para calificar'
                ], 400);
            }

            foreach ($request->calificaciones as $cal) {
                $respuesta = RespuestaUsuario::where('id', $cal['respuesta_id'])
                    ->where('resultado_id', $intentoId)
                    ->firstOrFail();

                // Verificar que el puntaje no supere el máximo de la pregunta
                $pregunta = PreguntaExamen::findOrFail($respuesta->pregunta_id);
                $puntajeMaximo = $pregunta->puntaje ?? 1;

                if ($cal['puntaje_obtenido'] > $puntajeMaximo) {
                    return response()->json([
                        'success' => false,
                        'message' => "El puntaje para la pregunta '{$pregunta->texto}' supera el máximo permitido ({$puntajeMaximo})"
                    ], 422);
                }

                $respuesta->update([
                    'puntaje_obtenido'   => $cal['puntaje_obtenido'],
                    'correcta'           => $cal['puntaje_obtenido'] > 0,
                    'pendiente_revision' => false,
                    'comentario_evaluador' => $cal['comentario'] ?? null,
                ]);
            }

            // Verificar si quedan respuestas pendientes
            $pendientesRestantes = RespuestaUsuario::where('resultado_id', $intentoId)
                ->where('pendiente_revision', true)
                ->count();

            if ($pendientesRestantes === 0) {
                // Recalcular puntaje total sumando TODAS las respuestas
                $puntajeTotal = RespuestaUsuario::where('resultado_id', $intentoId)
                    ->sum('puntaje_obtenido');

                $puntajeMaximoTotal = PreguntaExamen::whereIn(
                    'id',
                    RespuestaUsuario::where('resultado_id', $intentoId)->pluck('pregunta_id')
                )->sum('puntaje');

                $porcentaje = $puntajeMaximoTotal > 0
                    ? round(($puntajeTotal / $puntajeMaximoTotal) * 100, 2)
                    : 0;

                $aprobado = $porcentaje >= ($resultado->examen->puntaje_minimo ?? 70);

                $resultado->update([
                    'puntaje_obtenido' => $puntajeTotal,
                    'porcentaje'       => $porcentaje,
                    'aprobado'         => $aprobado,
                    'estado'           => 'completado',
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $pendientesRestantes === 0
                    ? 'Calificación completada. El intento ha sido marcado como completado.'
                    : "Calificación guardada. Quedan {$pendientesRestantes} respuestas pendientes.",
                'data' => [
                    'pendientes_restantes' => $pendientesRestantes,
                    'estado_intento'       => $pendientesRestantes === 0 ? 'completado' : 'pendiente_revision',
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en calificación manual: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la calificación: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar un intento específico
     */
    // IntentoController.php - método show()
    public function show($intentoId)
    {
        $usuario = Auth::user();
        if (!$usuario) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        try {
            $resultado = ResultadoExamen::with([
                'examen',
                'usuario',
                'respuestasUsuario.pregunta.opciones', // todas las opciones de la pregunta
                'respuestasUsuario.opcion',             // la opción elegida por el usuario
            ])->findOrFail($intentoId);

            $esPropietario  = $resultado->usuario_id === $usuario->id;
            $esAdminOCoord  = $this->userHasAnyRole(['Administrador', 'Coordinador']);

            if (!$esPropietario && !$esAdminOCoord) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para ver este intento'
                ], 403);
            }

            // Transformar para el frontend de forma explícita
            $data = $resultado->toArray();

            // Enriquecer cada respuesta_usuario con datos legibles
            $data['respuestas_usuario'] = $resultado->respuestasUsuario->map(function ($ru) {
                $pregunta = $ru->pregunta;

                return [
                    'id'               => $ru->id,
                    'pregunta_id'      => $ru->pregunta_id,
                    'opcion_id'        => $ru->opcion_id,
                    'respuesta_texto'  => $ru->respuesta_texto,
                    'respuesta_json'   => $ru->respuesta_json,
                    'puntaje_obtenido' => $ru->puntaje_obtenido,
                    'correcta'         => $ru->correcta,
                    'tiempo_respuesta' => $ru->tiempo_respuesta,

                    // Texto legible de lo que respondió el usuario
                    'respuesta_formateada' => $ru->respuesta_formateada,

                    // Datos de la pregunta para mostrar en el modal
                    'pregunta' => $pregunta ? [
                        'id'          => $pregunta->id,
                        'texto'       => $pregunta->texto,
                        'tipo'        => $pregunta->tipo,
                        'puntaje'     => $pregunta->puntaje,
                        'explicacion' => $pregunta->explicacion,
                        'opciones'    => $pregunta->opciones->map(fn($op) => [
                            'id'       => $op->id,
                            'texto'    => $op->texto,
                            'correcta' => $op->correcta,
                        ]),
                    ] : null,

                    // Opción elegida (para opción única/V-F)
                    'opcion' => $ru->opcion ? [
                        'id'       => $ru->opcion->id,
                        'texto'    => $ru->opcion->texto,
                        'correcta' => $ru->opcion->correcta,
                    ] : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener intento: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener intento'
            ], 500);
        }
    }

    /**
     * Listar intentos del usuario para un examen
     */
    public function index($examenId)
    {
        $usuarioId = Auth::id();
        if (!$usuarioId) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        try {
            $intentos = ResultadoExamen::with('usuario')
                ->where('usuario_id', $usuarioId)
                ->where('examen_id', $examenId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $intentos
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener intentos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener intentos'
            ], 500);
        }
    }

    /**
     * Obtener todos los intentos de un examen (solo administradores/coordinadores)
     */
    public function todosLosIntentos($examenId)
    {
        $usuario = Auth::user();
        if (!$usuario) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        if (!$this->userHasAnyRole(['Administrador', 'Coordinador'])) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado para ver todos los intentos'
            ], 403);
        }

        try {
            $intentos = ResultadoExamen::with(['usuario', 'respuestasUsuario.pregunta', 'respuestasUsuario.pregunta.opciones', 'respuestasUsuario.opcion'])
                ->where('examen_id', $examenId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $intentos
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener todos los intentos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener todos los intentos'
            ], 500);
        }
    }
}
