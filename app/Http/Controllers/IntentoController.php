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

        DB::beginTransaction();
        try {
            $resultado = ResultadoExamen::find($intentoId);
            if (!$resultado) {
                return response()->json(['success' => false, 'message' => 'Intento no encontrado'], 404);
            }

            if ($resultado->usuario_id !== $usuarioId) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para modificar este intento'
                ], 403);
            }

            if ($resultado->estado === 'completado') {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pueden modificar respuestas de un examen ya completado'
                ], 400);
            }

            $respuestas = $request->input('respuestas', []);
            $esBorrador = $request->boolean('es_borrador', true);

            $resultado->respuestas = json_encode($respuestas);
            $resultado->estado = $esBorrador ? 'en_progreso' : 'completado';
            $resultado->save();

            foreach ($respuestas as $r) {
                $preguntaId = $r['pregunta_id'] ?? null;
                $resp = $r['respuesta'] ?? null;
                $tiempoRespuesta = $r['tiempo_respuesta'] ?? 0;

                if (!$preguntaId) continue;

                $pregunta = PreguntaExamen::find($preguntaId);
                if (!$pregunta) continue;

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

                switch ($pregunta->tipo) {
                    case 'opcion_unica':
                        $dataRespuesta['opcion_id'] = is_numeric($resp) ? (int)$resp : null;
                        $dataRespuesta['respuesta_texto'] = is_string($resp) ? $resp : null;
                        $dataRespuesta['respuesta_json'] = $resp;
                        break;
                    case 'opcion_multiple':
                        $dataRespuesta['respuesta_json'] = is_array($resp) ? json_encode($resp) : $resp;
                        break;
                    default:
                        $dataRespuesta['respuesta_texto'] = (string)$resp;
                        $dataRespuesta['respuesta_json'] = $resp;
                }

                RespuestaUsuario::updateOrCreate(
                    ['resultado_id' => $resultado->id, 'pregunta_id' => $preguntaId],
                    $dataRespuesta
                );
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
            'tiempo_utilizado' => 'nullable|integer',
            'forzar_finalizacion' => 'boolean'
        ]);

        DB::beginTransaction();
        try {
            $resultado = ResultadoExamen::with('examen')->findOrFail($intentoId);

            if ($resultado->usuario_id !== $usuarioId) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para finalizar este intento'
                ], 403);
            }

            if ($resultado->estado === 'completado' && !$request->boolean('forzar_finalizacion')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este examen ya ha sido completado'
                ], 400);
            }

            $tiempoUtilizado = $request->input('tiempo_utilizado', $resultado->tiempo_utilizado);
            $respuestas = json_decode($resultado->respuestas, true) ?? [];

            $puntajeObtenido = 0;
            $puntajeTotalPosible = 0;
            $detalles = [];

            foreach ($respuestas as $r) {
                $preguntaId = $r['pregunta_id'] ?? null;
                $resp = $r['respuesta'] ?? null;

                if (!$preguntaId) continue;

                $pregunta = PreguntaExamen::with('opciones')->find($preguntaId);
                if (!$pregunta) continue;

                $esCorrecta = $pregunta->verificarRespuesta($resp);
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

                RespuestaUsuario::where('resultado_id', $resultado->id)
                    ->where('pregunta_id', $preguntaId)
                    ->update([
                        'puntaje_obtenido' => $puntos,
                        'correcta' => (bool)$esCorrecta
                    ]);
            }

            $porcentaje = $puntajeTotalPosible > 0 ? round(($puntajeObtenido / $puntajeTotalPosible) * 100, 2) : 0;
            $aprobado = $porcentaje >= ($resultado->examen->puntaje_minimo ?? 70);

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

    /**
     * Mostrar un intento específico
     */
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
                'respuestasUsuario.pregunta',
                'respuestasUsuario.pregunta.opciones',
                'respuestasUsuario.opcion'
            ])->findOrFail($intentoId);

            $esPropietario = $resultado->usuario_id === $usuario->id;
            $esAdminOCoord = $this->userHasAnyRole(['Administrador', 'Coordinador']);

            if (!$esPropietario && !$esAdminOCoord) {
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
