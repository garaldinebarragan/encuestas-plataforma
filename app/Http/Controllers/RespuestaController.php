<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Encuesta;
use App\Models\Respuesta;
use App\Models\RespuestaDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Usuario;



class RespuestaController extends Controller
{
    public function index(Request $request, $encuestaId)
    {
        try {
            $encuesta = Encuesta::with('preguntas.opciones')->findOrFail($encuestaId);

            // Iniciar query base
            $query = Respuesta::with('detalles.pregunta', 'usuario')
                ->where('encuesta_id', $encuestaId);

            // Aplicar filtro por área
            if ($request->has('area') && $request->area) {
                $query->where('area', 'like', '%' . $request->area . '%');
            }

            // Aplicar filtro por fecha
            if ($request->has('fecha') && $request->fecha) {
                $query->whereDate('created_at', $request->fecha);
            }

            $respuestas = $query->orderBy('created_at', 'desc')->paginate(20);

            // Contar total de respuestas (sin paginación y sin filtros para estadísticas)
            $totalRespuestasSinFiltro = Respuesta::where('encuesta_id', $encuestaId)->count();

            // Obtener áreas únicas para el filtro
            $areas = Respuesta::where('encuesta_id', $encuestaId)
                ->whereNotNull('area')
                ->distinct()
                ->pluck('area')
                ->toArray();

            return response()->json([
                'success' => true,
                'data' => [
                    'encuesta' => $encuesta,
                    'respuestas' => $respuestas,
                    'areas' => $areas,
                    'estadisticas' => [
                        'total_respuestas' => $totalRespuestasSinFiltro,
                        'areas' => $this->obtenerEstadisticasAreas($encuestaId),
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar respuestas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'encuesta_id' => 'required|exists:encuestas,id',
            'respuestas' => 'required|array|min:1',
            'respuestas.*.pregunta_id' => 'required|exists:preguntas,id',
            'respuestas.*.tipo' => 'required|in:opcion_unica,opcion_multiple,texto_libre,escala',
            'respuestas.*.respuesta' => 'required'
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

            $encuesta = Encuesta::with('preguntas')->findOrFail($request->encuesta_id);

            if ($encuesta->estado !== 'activa') {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta encuesta no está disponible para responder'
                ], 400);
            }

            $hoy = now();
            if ($encuesta->fecha_inicio && $hoy < $encuesta->fecha_inicio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta encuesta aún no está disponible'
                ], 400);
            }

            if ($encuesta->fecha_fin && $hoy > $encuesta->fecha_fin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta encuesta ha finalizado'
                ], 400);
            }

            $usuarioId = Auth::id();
            if ($usuarioId) {
                $yaRespondio = Respuesta::where('encuesta_id', $encuesta->id)
                    ->where('usuario_id', $usuarioId)
                    ->exists();

                if ($yaRespondio) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ya has respondido esta encuesta'
                    ], 400);
                }
            }

            $preguntasValidas = $encuesta->preguntas->pluck('id')->map(fn($id) => (int)$id)->toArray();
            foreach ($request->respuestas as $respuestaData) {
                if (!in_array((int)$respuestaData['pregunta_id'], $preguntasValidas)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Una o más preguntas no pertenecen a esta encuesta'
                    ], 400);
                }
            }


            if (!$usuarioId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado. Por favor, inicia sesión.'
                ], 401);
            }

            $usuario = Usuario::find($usuarioId);

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado en la base de datos.'
                ], 404);
            }

            $respuesta = Respuesta::create([
                'encuesta_id' => $encuesta->id,
                'usuario_id' => $usuario->id, // ← De la sesión
                'nombre' => $usuario->nombre, // ← Del modelo Usuario
                'area' => $usuario->area ?? 'No especificado' // ← Del modelo Usuario
            ]);


            foreach ($request->respuestas as $respuestaData) {
                $respuestaValor = $respuestaData['respuesta'];
                $tipo = $respuestaData['tipo'];

                $detalleData = [

                    'respuesta_id' => $respuesta->id,
                    'pregunta_id' => $respuestaData['pregunta_id'],
                    'tipo_pregunta' => $tipo,
                ];

                switch ($tipo) {
                    case 'texto_libre':
                        $detalleData['respuesta'] = is_array($respuestaValor) ?
                            json_encode($respuestaValor, JSON_UNESCAPED_UNICODE) :
                            $respuestaValor;
                        break;

                    case 'escala':
                        $detalleData['valor'] = (int)$respuestaValor;
                        $detalleData['respuesta'] = (string)$respuestaValor;
                        break;

                    case 'opcion_unica':
                        $detalleData['opcion'] = $respuestaValor;
                        $detalleData['respuesta'] = $respuestaValor;
                        break;

                    case 'opcion_multiple':
                        if (is_array($respuestaValor)) {
                            $detalleData['respuesta'] = json_encode($respuestaValor, JSON_UNESCAPED_UNICODE);
                            $detalleData['opcion'] = !empty($respuestaValor) ? $respuestaValor[0] : null;
                        } else {
                            $detalleData['respuesta'] = $respuestaValor;
                        }
                        break;
                }

                RespuestaDetalle::create($detalleData);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Respuesta guardada correctamente',
                'data' => [
                    'respuesta_id' => $respuesta->id,
                    'encuesta_id' => $encuesta->id
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la respuesta: ' . $e->getMessage()
            ], 500);
        }
    }

    private function obtenerEstadisticas($encuestaId)
    {
        $totalRespuestas = Respuesta::where('encuesta_id', $encuestaId)->count();

        $encuesta = Encuesta::with('preguntas.opciones')->find($encuestaId);
        $estadisticasPreguntas = [];

        foreach ($encuesta->preguntas as $pregunta) {
            if (in_array($pregunta->tipo, ['opcion_unica', 'opcion_multiple'])) {
                $detalles = RespuestaDetalle::where('pregunta_id', $pregunta->id)
                    ->whereHas('respuesta', function ($query) use ($encuestaId) {
                        $query->where('encuesta_id', $encuestaId);
                    })
                    ->get();

                $conteoOpciones = [];

                foreach ($detalles as $detalle) {
                    if (!empty($detalle->opcion)) {
                        $respuesta = $detalle->opcion;
                    } else {
                        $respuesta = json_decode($detalle->respuesta, true) ?? $detalle->respuesta;
                    }

                    if (is_array($respuesta)) {
                        foreach ($respuesta as $opcion) {
                            $conteoOpciones[$opcion] = ($conteoOpciones[$opcion] ?? 0) + 1;
                        }
                    } else if ($respuesta !== null) {
                        $conteoOpciones[$respuesta] = ($conteoOpciones[$respuesta] ?? 0) + 1;
                    }
                }

                $estadisticasPreguntas[$pregunta->id] = [
                    'tipo' => $pregunta->tipo,
                    'total' => $detalles->count(),
                    'conteo' => $conteoOpciones,
                    'porcentajes' => array_map(function ($count) use ($detalles) {
                        $totalPregunta = $detalles->count();
                        return $totalPregunta > 0 ? round(($count / $totalPregunta) * 100, 2) : 0;
                    }, $conteoOpciones)
                ];
            } else if ($pregunta->tipo === 'escala') {
                $detalles = RespuestaDetalle::where('pregunta_id', $pregunta->id)
                    ->whereHas('respuesta', function ($query) use ($encuestaId) {
                        $query->where('encuesta_id', $encuestaId);
                    })
                    ->get();

                $valores = $detalles->pluck('valor')->filter()->toArray();

                $estadisticasPreguntas[$pregunta->id] = [
                    'tipo' => 'escala',
                    'total' => count($valores),
                    'promedio' => !empty($valores) ? round(array_sum($valores) / count($valores), 2) : 0,
                    'minimo' => !empty($valores) ? min($valores) : 0,
                    'maximo' => !empty($valores) ? max($valores) : 0,
                    'distribucion' => !empty($valores) ? array_count_values($valores) : []
                ];
            } else if ($pregunta->tipo === 'texto_libre') {
                $detalles = RespuestaDetalle::where('pregunta_id', $pregunta->id)
                    ->whereHas('respuesta', function ($query) use ($encuestaId) {
                        $query->where('encuesta_id', $encuestaId);
                    })
                    ->get();

                $respuestas = $detalles->map(function ($detalle) {
                    return [
                        'texto' => $detalle->respuesta,
                        'respuesta_id' => $detalle->respuesta_id
                    ];
                })->toArray();

                $estadisticasPreguntas[$pregunta->id] = [
                    'tipo' => 'texto_libre',
                    'respuestas' => $respuestas,
                    'total' => count($respuestas)
                ];
            }
        }

        return [
            'total_respuestas' => $totalRespuestas,
            'por_pregunta' => $estadisticasPreguntas
        ];
    }

    public function show($id)
    {
        $respuesta = Respuesta::with(['encuesta', 'detalles.pregunta', 'usuario'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $respuesta
        ]);
    }

    // En RespuestaController.php
    public function estadisticas($encuestaId)
    {
        try {
            $encuesta = Encuesta::with('preguntas.opciones')->findOrFail($encuestaId);

            $estadisticas = [
                'total_respuestas' => Respuesta::where('encuesta_id', $encuestaId)->count(),
                'areas' => $this->obtenerEstadisticasAreas($encuestaId),
                'por_pregunta' => $this->obtenerEstadisticasPreguntas($encuestaId),
                'resumen' => $this->obtenerResumenGeneral($encuestaId)
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'encuesta' => $encuesta,
                    'estadisticas' => $estadisticas
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    private function obtenerEstadisticasAreas($encuestaId)
    {
        return Respuesta::where('encuesta_id', $encuestaId)
            ->whereNotNull('area')
            ->select('area', DB::raw('COUNT(*) as total'))
            ->groupBy('area')
            ->orderByDesc('total')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->area => $item->total];
            })->toArray();
    }

    private function obtenerEstadisticasPreguntas($encuestaId)
    {
        $encuesta = Encuesta::with('preguntas')->find($encuestaId);
        $estadisticas = [];

        foreach ($encuesta->preguntas as $pregunta) {
            $detalles = RespuestaDetalle::where('pregunta_id', $pregunta->id)
                ->whereHas('respuesta', function ($query) use ($encuestaId) {
                    $query->where('encuesta_id', $encuestaId);
                })
                ->get();

            switch ($pregunta->tipo) {
                case 'opcion_unica':
                    $estadisticas[$pregunta->id] = $this->estadisticasOpcionUnica($detalles);
                    break;

                case 'opcion_multiple':
                    $estadisticas[$pregunta->id] = $this->estadisticasOpcionMultiple($detalles);
                    break;

                case 'escala':
                    $estadisticas[$pregunta->id] = $this->estadisticasEscala($detalles);
                    break;

                case 'texto_libre':
                    $estadisticas[$pregunta->id] = $this->estadisticasTextoLibre($detalles);
                    break;
            }

            $estadisticas[$pregunta->id]['total'] = $detalles->count();
        }

        return $estadisticas;
    }

    private function estadisticasOpcionUnica($detalles)
    {
        $conteo = [];

        foreach ($detalles as $detalle) {
            $opcion = $detalle->opcion ?? $detalle->respuesta;
            if ($opcion) {
                $conteo[$opcion] = ($conteo[$opcion] ?? 0) + 1;
            }
        }

        $total = array_sum($conteo);
        $porcentajes = array_map(function ($count) use ($total) {
            return $total > 0 ? round(($count / $total) * 100, 2) : 0;
        }, $conteo);

        return [
            'tipo' => 'opcion_unica',
            'conteo' => $conteo,
            'porcentajes' => $porcentajes,
            'total' => $total
        ];
    }

    private function estadisticasOpcionMultiple($detalles)
    {
        $conteo = [];

        foreach ($detalles as $detalle) {
            $respuesta = $detalle->respuesta;

            if (is_string($respuesta) && strpos($respuesta, '[') === 0) {
                $opciones = json_decode($respuesta, true) ?? [$respuesta];
            } else {
                $opciones = [$respuesta];
            }

            foreach ($opciones as $opcion) {
                if ($opcion) {
                    $conteo[$opcion] = ($conteo[$opcion] ?? 0) + 1;
                }
            }
        }

        $totalRespuestas = $detalles->count();
        $porcentajes = array_map(function ($count) use ($totalRespuestas) {
            return $totalRespuestas > 0 ? round(($count / $totalRespuestas) * 100, 2) : 0;
        }, $conteo);

        return [
            'tipo' => 'opcion_multiple',
            'conteo' => $conteo,
            'porcentajes' => $porcentajes
        ];
    }

    private function estadisticasEscala($detalles)
    {
        // Intentar con columna 'valor' primero, si no con 'respuesta'
        $valores = $detalles->map(function ($detalle) {
            if (!is_null($detalle->valor)) {
                return (int) $detalle->valor;
            }
            if (!is_null($detalle->respuesta)) {
                return (int) $detalle->respuesta;
            }
            return null;
        })->filter()->values()->toArray();

        if (empty($valores)) {
            return [
                'tipo' => 'escala',
                'promedio' => 0,
                'minimo' => 0,
                'maximo' => 0,
                'distribucion' => [],
                'conteo' => [],   // ← clave que espera el JS
                'total' => 0
            ];
        }

        $distribucion = array_count_values($valores);
        ksort($distribucion);

        // Convertir claves a string para que JS las maneje bien
        $distribucionStr = [];
        foreach ($distribucion as $k => $v) {
            $distribucionStr[(string)$k] = $v;
        }

        return [
            'tipo'         => 'escala',
            'promedio'     => round(array_sum($valores) / count($valores), 2),
            'minimo'       => min($valores),
            'maximo'       => max($valores),
            'distribucion' => $distribucionStr,
            'conteo'       => $distribucionStr,  // ← alias que espera el JS
            'total'        => count($valores)
        ];
    }

    private function estadisticasTextoLibre($detalles)
    {
        $respuestas = $detalles->map(function ($detalle) {
            return [
                'texto' => $detalle->respuesta,
                'respuesta_id' => $detalle->respuesta_id
            ];
        })->toArray();

        return [
            'tipo' => 'texto_libre',
            'respuestas' => $respuestas,
            'total' => count($respuestas)
        ];
    }

    private function obtenerResumenGeneral($encuestaId)
    {
        return [
            'primera_respuesta' => Respuesta::where('encuesta_id', $encuestaId)
                ->orderBy('created_at', 'asc')
                ->value('created_at'),
            'ultima_respuesta' => Respuesta::where('encuesta_id', $encuestaId)
                ->orderBy('created_at', 'desc')
                ->value('created_at'),
            'respuestas_hoy' => Respuesta::where('encuesta_id', $encuestaId)
                ->whereDate('created_at', today())
                ->count(),
            'respuestas_semana' => Respuesta::where('encuesta_id', $encuestaId)
                ->where('created_at', '>=', now()->subWeek())
                ->count()
        ];
    }

    public function destroy($id)
    {
        $respuesta = Respuesta::findOrFail($id);
        $respuesta->delete();

        return response()->json([
            'success' => true,
            'message' => 'Respuesta eliminada correctamente'
        ]);
    }
}
