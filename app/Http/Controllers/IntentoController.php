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
    // Método auxiliar para obtener el ID de usuario
    private function getUsuarioId(Request $request)
    {
        $usuarioId = Auth::id();

        if (!$usuarioId && session()->has('usuario_id')) {
            $usuarioId = session('usuario_id');
        }

        if (!$usuarioId && $request->user()) {
            $usuarioId = $request->user()->id;
        }

        return $usuarioId;
    }

    // Crear un intento para un examen
    public function store(Request $request, $examenId)
    {
        try {
            // Obtener ID de usuario autenticado
            $usuarioId = $this->getUsuarioId($request);

            if (!$usuarioId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado. Por favor, inicie sesión.'
                ], 401);
            }

            $examen = Examen::findOrFail($examenId);
            $limiteIntentos = $examen->intentos_permitidos;

            // Contar intentos COMPLETADOS del usuario para este examen
            $intentosCompletados = ResultadoExamen::where('examen_id', $examenId)
                ->where('usuario_id', $usuarioId)
                ->where('estado', 'completado')
                ->count();

            // Validar límite (solo si hay un límite definido)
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

            // Verificar si ya existe un intento en progreso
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

            // Calcular número de intento
            $intentoNumero = ResultadoExamen::where('examen_id', $examenId)
                ->where('usuario_id', $usuarioId)
                ->count() + 1;

            // Crear nuevo intento
            $resultado = ResultadoExamen::create([
                'examen_id' => $examenId,
                'usuario_id' => $usuarioId,
                'estado' => 'en_progreso',
                'fecha_inicio' => now(),
                'fecha_fin' => now(),
                'intento_numero' => $intentoNumero,
                'respuestas' => [], // JSON vacío inicial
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

    // Guardar respuestas (en AMBAS tablas)
    public function guardarRespuestas(Request $request, $intentoId)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'respuestas' => 'required|array',
            'respuestas.*.pregunta_id' => 'required|integer',
            'respuestas.*.respuesta' => 'required',
            'es_borrador' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error en validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();

        DB::beginTransaction();
        try {
            // Log inicial para diagnosticar problemas de guardado
            Log::info('guardarRespuestas llamado', ['intento_id' => $intentoId, 'request_payload_keys' => array_keys($request->all())]);

            $resultado = ResultadoExamen::find($intentoId);
            if (! $resultado) {
                Log::error('guardarRespuestas: ResultadoExamen no encontrado', ['intento_id' => $intentoId]);

                return response()->json([
                    'success' => false,
                    'message' => 'Intento no encontrado'
                ], 404);
            }

            // Obtener ID de usuario
            $usuarioId = $this->getUsuarioId($request);
            Log::info('guardarRespuestas: verificación de usuario', ['usuario_id_obtenido' => $usuarioId, 'resultado_usuario_id' => $resultado->usuario_id]);

            // Verificar que el intento pertenece al usuario autenticado
            if ($resultado->usuario_id !== $usuarioId) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para modificar este intento'
                ], 403);
            }

            // Verificar que el intento no esté completado
            if ($resultado->estado === 'completado') {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pueden modificar respuestas de un examen ya completado'
                ], 400);
            }

            $respuestas = $data['respuestas'] ?? [];
            Log::debug('guardarRespuestas: respuestas recibidas', ['count' => count($respuestas), 'first' => $respuestas[0] ?? null]);
            $esBorrador = $data['es_borrador'] ?? true;

            // ==============================================
            // 1. GUARDAR EN resultados_examen (JSON completo)
            // ==============================================
            $resultado->respuestas = json_encode($respuestas);
            $resultado->estado = $esBorrador ? 'en_progreso' : 'completado';
            $resultado->save();

            // ==============================================
            // 2. GUARDAR EN respuestas_usuario (por pregunta)
            // ==============================================
            foreach ($respuestas as $r) {
                $preguntaId = $r['pregunta_id'] ?? null;
                $resp = $r['respuesta'] ?? null;
                $tiempoRespuesta = $r['tiempo_respuesta'] ?? 0;

                if (!$preguntaId) continue;

                $pregunta = PreguntaExamen::find($preguntaId);
                if (!$pregunta) continue;

                // Preparar datos para respuestas_usuario
                $dataRespuesta = [
                    'resultado_id' => $resultado->id,
                    'pregunta_id' => $preguntaId,
                    'tiempo_respuesta' => (int)$tiempoRespuesta,
                    'opcion_id' => null,
                    'respuesta_texto' => null,
                    'respuesta_json' => null,
                    'puntaje_obtenido' => 0,
                    'correcta' => false
                ];

                // Formatear respuesta según tipo
                switch ($pregunta->tipo) {
                    case 'opcion_unica':
                        if (is_numeric($resp)) {
                            $dataRespuesta['opcion_id'] = (int)$resp;
                        } else {
                            $dataRespuesta['respuesta_texto'] = (string)$resp;
                        }
                        // También guardar en respuesta_json para consistencia
                        $dataRespuesta['respuesta_json'] = $resp;
                        break;

                    case 'opcion_multiple':
                        if (is_array($resp)) {
                            $dataRespuesta['respuesta_json'] = json_encode($resp);
                        } elseif (is_string($resp) && strpos($resp, ',') !== false) {
                            $ids = array_map('intval', explode(',', $resp));
                            $dataRespuesta['respuesta_json'] = json_encode($ids);
                        } else {
                            $dataRespuesta['respuesta_texto'] = (string)$resp;
                            $dataRespuesta['respuesta_json'] = $resp;
                        }
                        break;

                    case 'verdadero_falso':
                        $dataRespuesta['respuesta_texto'] = (string)$resp;
                        $dataRespuesta['respuesta_json'] = $resp;
                        break;

                    case 'texto_corto':
                    case 'texto_largo':
                        $dataRespuesta['respuesta_texto'] = (string)$resp;
                        $dataRespuesta['respuesta_json'] = $resp;
                        break;

                    case 'emparejamiento':
                        if (is_array($resp)) {
                            $dataRespuesta['respuesta_json'] = json_encode($resp);
                        } else {
                            $dataRespuesta['respuesta_texto'] = (string)$resp;
                            $dataRespuesta['respuesta_json'] = $resp;
                        }
                        break;

                    default:
                        $dataRespuesta['respuesta_texto'] = (string)$resp;
                        $dataRespuesta['respuesta_json'] = $resp;
                        break;
                }

                // Buscar respuesta existente
                $respuestaUsuario = RespuestaUsuario::where('resultado_id', $resultado->id)
                    ->where('pregunta_id', $preguntaId)
                    ->first();

                if ($respuestaUsuario) {
                    $respuestaUsuario->update($dataRespuesta);
                } else {
                    RespuestaUsuario::create($dataRespuesta);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $esBorrador ? 'Borrador guardado' : 'Examen completado y enviado',
                'data' => [
                    'id' => $resultado->id,
                    'estado' => $resultado->estado,
                    'total_respuestas' => count($respuestas)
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

    // Finalizar intento y calificar (actualizar AMBAS tablas)
    public function finalizar(Request $request, $intentoId)
    {
        $request->validate([
            'tiempo_utilizado' => 'nullable|integer',
            'forzar_finalizacion' => 'boolean'
        ]);

        $data = $request->all();

        DB::beginTransaction();
        try {
            $resultado = ResultadoExamen::with('examen')->findOrFail($intentoId);

            // Obtener ID de usuario
            $usuarioId = $this->getUsuarioId($request);

            // Verificar que el intento pertenece al usuario autenticado
            if ($resultado->usuario_id !== $usuarioId) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para finalizar este intento'
                ], 403);
            }

            // Verificar que no esté ya completado
            if ($resultado->estado === 'completado' && !($data['forzar_finalizacion'] ?? false)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este examen ya ha sido completado'
                ], 400);
            }

            $tiempoUtilizado = $data['tiempo_utilizado'] ?? $resultado->tiempo_utilizado;
            $respuestas = json_decode($resultado->respuestas, true) ?? [];

            // Calificar
            $puntajeObtenido = 0;
            $puntajeTotalPosible = 0;
            $detalles = [];

            foreach ($respuestas as $r) {
                $preguntaId = $r['pregunta_id'] ?? null;
                $resp = $r['respuesta'] ?? null;

                if (!$preguntaId) continue;

                $pregunta = PreguntaExamen::with('opciones')->find($preguntaId);
                if (!$pregunta) continue;

                // Formatear respuesta para verificación
                $valorVerificacion = $resp;

                if (is_string($valorVerificacion) && strpos($valorVerificacion, ',') !== false) {
                    $valorVerificacion = array_map('intval', explode(',', $valorVerificacion));
                } elseif (is_string($valorVerificacion) && ctype_digit($valorVerificacion)) {
                    $valorVerificacion = (int)$valorVerificacion;
                }

                // Verificar respuesta
                $esCorrecta = $pregunta->verificarRespuesta($valorVerificacion);
                $puntos = $esCorrecta ? ($pregunta->puntaje ?? 1) : 0;

                $puntajeObtenido += $puntos;
                $puntajeTotalPosible += $pregunta->puntaje ?? 1;

                $detalles[] = [
                    'pregunta_id' => $preguntaId,
                    'respuesta_usuario' => $resp,
                    'correcta' => (bool)$esCorrecta,
                    'puntos_obtenidos' => $puntos,
                    'puntos_totales' => $pregunta->puntaje ?? 1
                ];

                // ✅ ACTUALIZAR respuestas_usuario con calificación
                $respuestaUsuario = RespuestaUsuario::where('resultado_id', $resultado->id)
                    ->where('pregunta_id', $preguntaId)
                    ->first();

                if ($respuestaUsuario) {
                    $respuestaUsuario->update([
                        'puntaje_obtenido' => $puntos,
                        'correcta' => (bool)$esCorrecta
                    ]);
                }
            }

            // Calcular porcentaje
            $porcentaje = $puntajeTotalPosible > 0
                ? round(($puntajeObtenido / $puntajeTotalPosible) * 100, 2)
                : 0;

            // Determinar si aprobó basado en el puntaje mínimo del examen
            $aprobado = $porcentaje >= ($resultado->examen->puntaje_minimo ?? 70);

            // ✅ ACTUALIZAR resultados_examen
            $resultado->detalles_calificacion = json_encode($detalles);
            $resultado->puntaje_obtenido = $puntajeObtenido;
            $resultado->porcentaje = $porcentaje;
            $resultado->aprobado = $aprobado;
            $resultado->tiempo_utilizado = $tiempoUtilizado;
            $resultado->fecha_fin = now();
            $resultado->estado = 'completado';
            $resultado->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Examen completado exitosamente',
                'data' => [
                    'puntaje_obtenido' => $puntajeObtenido,
                    'puntaje_total_posible' => $puntajeTotalPosible,
                    'porcentaje' => $porcentaje,
                    'aprobado' => $aprobado,
                    'detalles' => $detalles,
                    'tiempo_utilizado' => $tiempoUtilizado
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al finalizar intento: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al finalizar intento'
            ], 500);
        }
    }

    // Obtener intento específico (consulta AMBAS tablas)
    public function show($intentoId)
    {
        try {
            $resultado = ResultadoExamen::with([
                'examen',
                'usuario',
                'respuestasUsuario.pregunta',
                'respuestasUsuario.pregunta.opciones',
                'respuestasUsuario.opcion'
            ])->findOrFail($intentoId);

            // Obtener ID de usuario
            $usuarioId = $this->getUsuarioId(request());

            // Verificar permisos - el dueño puede ver su intento.
            // Administradores y Coordinadores también pueden ver cualquier intento.
            $rolSession = session('usuario_rol');
            $user = request()->user();
            $rolUser = $user->rol ?? null;

            $esPropietario = $resultado->usuario_id === $usuarioId;
            $esAdminOCoord = in_array($rolSession, ['Administrador', 'Coordinador']) || in_array($rolUser, ['Administrador', 'Coordinador']);

            if (! $esPropietario && ! $esAdminOCoord) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para ver este intento'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => $resultado
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener intento: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener intento'
            ], 500);
        }
    }



    // Obtener intentos del usuario para un examen
    public function index($examenId)
    {
        try {
            // Obtener ID de usuario
            $usuarioId = $this->getUsuarioId(request());

            if (!$usuarioId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ], 401);
            }

            $intentos = ResultadoExamen::with('usuario')
                ->where('usuario_id', $usuarioId)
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

    // Obtener todos los intentos para un examen (solo administradores/coordinadores)
    public function todosLosIntentos($examenId)
    {
        try {
            // Verificar rol desde sesión o usuario autenticado
            $rolSession = session('usuario_rol');
            $user = request()->user();
            $rolUser = $user->rol ?? null;

            if (!in_array($rolSession, ['Administrador', 'Coordinador']) && !in_array($rolUser, ['Administrador', 'Coordinador'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autorizado para ver todos los intentos'
                ], 403);
            }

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
