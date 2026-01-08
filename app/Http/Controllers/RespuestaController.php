<?php

// app/Http/Controllers/RespuestaController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Encuesta;
use App\Models\Respuesta;
use App\Models\RespuestaDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RespuestaController extends Controller
{
    /**
     * Obtener todas las respuestas de una encuesta
     */
    public function index($encuestaId)
    {
        $encuesta = Encuesta::with('preguntas.opciones')->findOrFail($encuestaId);

        // Verificar permisos (ajusta según tu sistema de autenticación)
        // if (!auth()->user()->can('view-respuestas', $encuesta)) {
        //     return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        // }

        $respuestas = Respuesta::with('detalles.pregunta')
            ->where('encuesta_id', $encuestaId)
            ->where('estado', 'completada')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => [
                'encuesta' => $encuesta,
                'respuestas' => $respuestas,
                'estadisticas' => $this->obtenerEstadisticas($encuestaId)
            ]
        ]);
    }

    /**
     * Guardar una respuesta
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'encuesta_id' => 'required|exists:encuestas,id',
            'respuestas' => 'required|array|min:1',
            'respuestas.*.pregunta_id' => 'required|exists:preguntas,id',
            'respuestas.*.tipo' => 'required|in:opcion_unica,opcion_multiple,texto_libre,escala',
            'respuestas.*.respuesta' => 'required',
            'nombre_respondente' => 'nullable|string|max:255',
            'email_respondente' => 'nullable|email',
            'departamento' => 'nullable|string|max:255',
            'cargo' => 'nullable|string|max:255',
            'tiempo_completado' => 'nullable|integer',
            'estado' => 'nullable|in:completada,borrador'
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

            // Obtener la encuesta
            $encuesta = Encuesta::findOrFail($request->encuesta_id);

            // Verificar si la encuesta está activa
            if ($encuesta->estado !== 'activa') {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta encuesta no está disponible para responder'
                ], 400);
            }

            // Verificar fechas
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

            // Validar información del respondente si no es anónima
            if (!$encuesta->anonima) {
                if (!$request->filled('nombre_respondente')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'El nombre del respondente es requerido para esta encuesta'
                    ], 422);
                }
            }

            // Verificar si ya respondió (si no es anónima)
            if (!$encuesta->anonima) {
                $email = $request->email_respondente;
                $userId = session('usuario_id'); // Si tienes autenticación

                if (Respuesta::usuarioYaRespondio($encuesta->id, $userId, $email)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ya has respondido esta encuesta'
                    ], 400);
                }
            }

            // Crear la respuesta principal
            $respuesta = Respuesta::create([
                'encuesta_id' => $encuesta->id,
                'user_id' => session('usuario_id'), // Si tienes autenticación
                'nombre_respondente' => $encuesta->anonima ? null : $request->nombre_respondente,
                'email_respondente' => $encuesta->anonima ? null : $request->email_respondente,
                'departamento' => $encuesta->anonima ? null : $request->departamento,
                'cargo' => $encuesta->anonima ? null : $request->cargo,
                'tiempo_completado' => $request->tiempo_completado,
                'estado' => $request->estado ?? 'completada',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Guardar los detalles de cada respuesta
            foreach ($request->respuestas as $respuestaData) {
                RespuestaDetalle::create([
                    'respuesta_id' => $respuesta->id,
                    'pregunta_id' => $respuestaData['pregunta_id'],
                    'tipo_pregunta' => $respuestaData['tipo'],
                    'respuesta' => is_array($respuestaData['respuesta'])
                        ? json_encode($respuestaData['respuesta'])
                        : $respuestaData['respuesta']
                ]);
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

    /**
     * Obtener estadísticas de respuestas
     */
    private function obtenerEstadisticas($encuestaId)
    {
        $totalRespuestas = Respuesta::where('encuesta_id', $encuestaId)
            ->where('estado', 'completada')
            ->count();

        // Estadísticas por pregunta (para opciones únicas/múltiples)
        $encuesta = Encuesta::with('preguntas.opciones')->find($encuestaId);
        $estadisticasPreguntas = [];

        foreach ($encuesta->preguntas as $pregunta) {
            if (in_array($pregunta->tipo, ['opcion_unica', 'opcion_multiple'])) {
                $detalles = RespuestaDetalle::where('pregunta_id', $pregunta->id)
                    ->get();

                $conteoOpciones = [];

                foreach ($detalles as $detalle) {
                    $respuesta = json_decode($detalle->respuesta, true) ?? $detalle->respuesta;

                    if (is_array($respuesta)) {
                        foreach ($respuesta as $opcion) {
                            $conteoOpciones[$opcion] = ($conteoOpciones[$opcion] ?? 0) + 1;
                        }
                    } else {
                        $conteoOpciones[$respuesta] = ($conteoOpciones[$respuesta] ?? 0) + 1;
                    }
                }

                $estadisticasPreguntas[$pregunta->id] = [
                    'total' => $detalles->count(),
                    'conteo_opciones' => $conteoOpciones,
                    'porcentajes' => array_map(function ($count) use ($totalRespuestas) {
                        return $totalRespuestas > 0 ? round(($count / $totalRespuestas) * 100, 2) : 0;
                    }, $conteoOpciones)
                ];
            }
        }

        return [
            'total_respuestas' => $totalRespuestas,
            'por_pregunta' => $estadisticasPreguntas
        ];
    }

    /**
     * Obtener una respuesta específica
     */
    public function show($id)
    {
        $respuesta = Respuesta::with(['encuesta', 'detalles.pregunta'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $respuesta
        ]);
    }

    /**
     * Eliminar una respuesta
     */
    public function destroy($id)
    {
        $respuesta = Respuesta::findOrFail($id);

        // Verificar permisos
        // if (!auth()->user()->can('delete', $respuesta)) {
        //     return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        // }

        $respuesta->delete();

        return response()->json([
            'success' => true,
            'message' => 'Respuesta eliminada correctamente'
        ]);
    }
}
