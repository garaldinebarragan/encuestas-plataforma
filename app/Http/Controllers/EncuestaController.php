<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Pregunta;
use App\Models\OpcionPregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class EncuestaController extends Controller
{
    // API: Obtener todas las encuestas con relaciones
    public function index()
    {
        try {
            $encuestas = Encuesta::with(['usuario', 'preguntas.opciones'])
                ->latest()
                ->get();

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
                    'porcentaje_borradores' => $total > 0 ? round(($borradores / $total) * 100) : 0,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Crear encuesta con preguntas - CORREGIDO
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            Log::info('Datos recibidos para crear encuesta:', $request->all());

            // Validar datos de la encuesta
            // Nota: el frontend envía `preguntas` como JSON string dentro de FormData.
            // Para evitar fallo de validación cuando llega como string, no forzamos 'array' aquí
            // y parseamos explícitamente más abajo.
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'clasificacion' => 'required|in:onboarding,evaluacion_jerarquica_90,clima_laboral,evaluacion_desempeno',
                'descripcion' => 'nullable|string',
                'estado' => 'required|in:activa,inactiva,borrador',
                'fecha_inicio' => 'nullable|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
                'limite_respuestas' => 'nullable|integer|min:1',
                'anonima' => 'boolean',
                'preguntas' => 'nullable' // puede venir como array o como JSON string
            ]);

            // Usuario ID temporal
            $usuarioId = session('usuario_id');

            // Crear la encuesta
            $encuesta = Encuesta::create([
                'titulo' => $validated['titulo'],
                'clasificacion' => $validated['clasificacion'],
                'descripcion' => $validated['descripcion'] ?? null,
                'estado' => $validated['estado'],
                'fecha_inicio' => $validated['fecha_inicio'] ?? null,
                'fecha_fin' => $validated['fecha_fin'] ?? null,
                'limite_respuestas' => $validated['limite_respuestas'] ?? null,
                'anonima' => $request->boolean('anonima'),
                'configuracion' => [],
                'usuario_id' => $usuarioId
            ]);

            Log::info('Encuesta creada:', ['id' => $encuesta->id]);

            // Procesar preguntas si existen (aceptar array o JSON string enviado desde FormData)
            $preguntasData = [];
            if ($request->has('preguntas')) {
                $raw = $request->input('preguntas');

                if (is_string($raw)) {
                    $decoded = json_decode($raw, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $preguntasData = $decoded;
                    } else {
                        // si no se pudo decodificar, lanzar excepción para evitar datos inconsistentes
                        throw new \Exception('Formato de preguntas inválido (JSON mal formado)');
                    }
                } elseif (is_array($raw)) {
                    $preguntasData = $raw;
                }

                Log::info('Preguntas recibidas (parseadas):', ['count' => count($preguntasData)]);

                foreach ($preguntasData as $index => $preguntaData) {
                    // Validar datos de la pregunta
                    if (empty(trim($preguntaData['texto']))) {
                        throw new \Exception('El texto de la pregunta no puede estar vacío');
                    }

                    // Crear la pregunta
                    $pregunta = Pregunta::create([
                        'encuesta_id' => $encuesta->id,
                        'texto' => trim($preguntaData['texto']),
                        'tipo' => $preguntaData['tipo'],
                        'obligatoria' => $preguntaData['obligatoria'] ?? false,
                        'orden' => $index + 1,
                        'configuracion' => []
                    ]);

                    Log::info('Pregunta creada:', [
                        'id' => $pregunta->id,
                        'texto' => $pregunta->texto,
                        'encuesta_id' => $pregunta->encuesta_id
                    ]);

                    // Crear opciones si no es texto libre y hay opciones
                    if (
                        $preguntaData['tipo'] !== 'texto_libre' &&
                        isset($preguntaData['opciones']) &&
                        is_array($preguntaData['opciones'])
                    ) {

                        $opcionesCreadas = 0;

                        foreach ($preguntaData['opciones'] as $opcionIndex => $opcionTexto) {
                            if (!empty(trim($opcionTexto))) {
                                OpcionPregunta::create([
                                    'pregunta_id' => $pregunta->id,
                                    'texto' => trim($opcionTexto),
                                    'valor' => trim($opcionTexto),
                                    'orden' => $opcionIndex + 1,
                                    'configuracion' => []
                                ]);
                                $opcionesCreadas++;
                                Log::info('Opción creada:', [
                                    'pregunta_id' => $pregunta->id,
                                    'texto' => $opcionTexto
                                ]);
                            }
                        }

                        // Validar que preguntas de selección tengan al menos 2 opciones
                        if ($opcionesCreadas < 2) {
                            throw new \Exception("La pregunta '{$preguntaData['texto']}' debe tener al menos 2 opciones válidas");
                        }
                    }
                }
            }

            DB::commit();

            // Recargar la encuesta con las relaciones frescas
            $encuesta->load(['preguntas.opciones']);

            Log::info('Encuesta final con preguntas:', [
                'encuesta_id' => $encuesta->id,
                'preguntas_count' => $encuesta->preguntas->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Encuesta creada correctamente',
                'data' => $encuesta
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear encuesta:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al crear encuesta: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Obtener una encuesta específica
    public function show($id)
    {
        /** @var int $id */
        try {
            $encuesta = Encuesta::with(['preguntas.opciones'])->find($id);

            if (!$encuesta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Encuesta no encontrada'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $encuesta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar encuesta: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Actualizar encuesta
    public function update(Request $request, $id)
    {
        /** @var Request $request */
        /** @var int $id */
        DB::beginTransaction();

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
                'clasificacion' => 'required|in:onboarding,evaluacion_jerarquica_90,clima_laboral,evaluacion_desempeno',
                'descripcion' => 'nullable|string',
                'estado' => 'required|in:activa,inactiva,borrador',
                'fecha_inicio' => 'nullable|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
                'limite_respuestas' => 'nullable|integer|min:1',
                'anonima' => 'boolean'
            ]);

            $encuesta->update([
                'titulo' => $validated['titulo'],
                'clasificacion' => $validated['clasificacion'],
                'descripcion' => $validated['descripcion'] ?? null,
                'estado' => $validated['estado'],
                'fecha_inicio' => $validated['fecha_inicio'] ?? null,
                'fecha_fin' => $validated['fecha_fin'] ?? null,
                'limite_respuestas' => $validated['limite_respuestas'] ?? null,
                'anonima' => $request->boolean('anonima')
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Encuesta actualizada correctamente',
                'data' => $encuesta
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar encuesta: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Eliminar encuesta
    public function destroy($id)
    {
        /** @var int $id */
        DB::beginTransaction();

        try {
            $encuesta = Encuesta::find($id);

            if (!$encuesta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Encuesta no encontrada'
                ], 404);
            }

            $encuesta->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Encuesta eliminada correctamente'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar encuesta: ' . $e->getMessage()
            ], 500);
        }
    }
}
