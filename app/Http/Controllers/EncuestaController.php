<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Pregunta;
use App\Models\OpcionPregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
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

    // API: Crear encuesta con preguntas
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            Log::info('Datos recibidos para crear encuesta:', $request->all());

            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'clasificacion' => 'required|in:onboarding,evaluacion_jerarquica_90,clima_laboral,evaluacion_desempeno',
                'descripcion' => 'nullable|string',
                'estado' => 'required|in:activa,inactiva,borrador',
                'fecha_inicio' => 'nullable|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
                'limite_respuestas' => 'nullable|integer|min:1',
                'anonima' => 'boolean',
                'preguntas' => 'nullable'
            ]);

            $usuarioId = Auth::id();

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

            $preguntasData = [];
            if ($request->has('preguntas')) {
                $raw = $request->input('preguntas');

                if (is_string($raw)) {
                    $decoded = json_decode($raw, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $preguntasData = $decoded;
                    } else {
                        throw new \Exception('Formato de preguntas inválido (JSON mal formado)');
                    }
                } elseif (is_array($raw)) {
                    $preguntasData = $raw;
                }

                Log::info('Preguntas recibidas (parseadas):', ['count' => count($preguntasData)]);

                foreach ($preguntasData as $index => $preguntaData) {
                    if (empty(trim($preguntaData['texto']))) {
                        throw new \Exception('El texto de la pregunta no puede estar vacío');
                    }

                    $pregunta = Pregunta::create([
                        'encuesta_id' => $encuesta->id,
                        'texto' => trim($preguntaData['texto']),
                        'tipo' => $preguntaData['tipo'],
                        'obligatoria' => $preguntaData['obligatoria'] ?? false,
                        'orden' => $index + 1,
                        'configuracion' => []
                    ]);

                    if (
                        $preguntaData['tipo'] !== 'texto_libre' &&
                        isset($preguntaData['opciones']) &&
                        is_array($preguntaData['opciones'])
                    ) {
                        $opcionesCreadas = 0;

                        foreach ($preguntaData['opciones'] as $opcionIndex => $opcion) {
                            $texto = is_array($opcion) ? ($opcion['texto'] ?? '') : $opcion;
                            if (!empty(trim($texto))) {
                                OpcionPregunta::create([
                                    'pregunta_id' => $pregunta->id,
                                    'texto' => trim($texto),
                                    'valor' => trim($texto),
                                    'orden' => $opcionIndex + 1,
                                    'configuracion' => []
                                ]);
                                $opcionesCreadas++;
                            }
                        }

                        if ($opcionesCreadas < 2) {
                            throw new \Exception("La pregunta '{$preguntaData['texto']}' debe tener al menos 2 opciones válidas");
                        }
                    }
                }
            }

            DB::commit();

            $encuesta->load(['preguntas.opciones']);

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

    // API: Obtener datos para editar encuesta
    public function edit($id)
    {
        try {
            $encuesta = Encuesta::with([
                'preguntas' => function ($query) {
                    $query->orderBy('orden', 'asc');
                },
                'preguntas.opciones' => function ($query) {
                    $query->orderBy('orden', 'asc');
                },
                'usuario'
            ])->find($id);

            if (!$encuesta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Encuesta no encontrada'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $encuesta,
                'message' => 'Datos de encuesta cargados para edición'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar encuesta para edición: ' . $e->getMessage()
            ], 500);
        }
    }

    // API: Actualizar encuesta
    public function update(Request $request, $id)
    {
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

            // Procesar preguntas si se enviaron
            if ($request->has('preguntas')) {
                $raw = $request->input('preguntas');

                if (is_string($raw)) {
                    $decoded = json_decode($raw, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $preguntasData = $decoded;
                    } else {
                        throw new \Exception('Formato de preguntas inválido (JSON mal formado)');
                    }
                } elseif (is_array($raw)) {
                    $preguntasData = $raw;
                } else {
                    $preguntasData = [];
                }

                // Eliminar preguntas existentes que no están en la nueva lista
                $preguntaIdsNuevos = array_filter(array_column($preguntasData, 'id'));
                $encuesta->preguntas()->whereNotIn('id', $preguntaIdsNuevos)->delete();

                foreach ($preguntasData as $index => $preguntaData) {
                    if (empty(trim($preguntaData['texto']))) {
                        throw new \Exception('El texto de la pregunta no puede estar vacío');
                    }

                    if (isset($preguntaData['id']) && $preguntaData['id']) {
                        // Actualizar pregunta existente
                        $pregunta = Pregunta::find($preguntaData['id']);
                        if ($pregunta) {
                            $pregunta->update([
                                'texto' => trim($preguntaData['texto']),
                                'tipo' => $preguntaData['tipo'],
                                'obligatoria' => $preguntaData['obligatoria'] ?? false,
                                'orden' => $index + 1
                            ]);

                            // Procesar opciones
                            if ($preguntaData['tipo'] !== 'texto_libre' && isset($preguntaData['opciones']) && is_array($preguntaData['opciones'])) {
                                // Eliminar opciones existentes que no están en la nueva lista
                                $opcionesIdsNuevos = [];
                                foreach ($preguntaData['opciones'] as $opcion) {
                                    if (is_array($opcion) && isset($opcion['id']) && $opcion['id']) {
                                        $opcionesIdsNuevos[] = $opcion['id'];
                                    }
                                }
                                if (!empty($opcionesIdsNuevos)) {
                                    $pregunta->opciones()->whereNotIn('id', $opcionesIdsNuevos)->delete();
                                } else {
                                    $pregunta->opciones()->delete();
                                }

                                $opcionesCreadas = 0;
                                foreach ($preguntaData['opciones'] as $opcionIndex => $opcion) {
                                    // Manejar tanto arrays como strings
                                    if (is_array($opcion)) {
                                        $texto = $opcion['texto'] ?? '';
                                        $opcionId = $opcion['id'] ?? null;
                                    } else {
                                        $texto = $opcion;
                                        $opcionId = null;
                                    }

                                    $texto = is_string($texto) ? trim($texto) : '';

                                    if (!empty($texto)) {
                                        if ($opcionId) {
                                            // Actualizar opción existente
                                            OpcionPregunta::where('id', $opcionId)->update([
                                                'texto' => $texto,
                                                'valor' => $texto,
                                                'orden' => $opcionIndex + 1
                                            ]);
                                        } else {
                                            // Crear nueva opción
                                            OpcionPregunta::create([
                                                'pregunta_id' => $pregunta->id,
                                                'texto' => $texto,
                                                'valor' => $texto,
                                                'orden' => $opcionIndex + 1,
                                                'configuracion' => []
                                            ]);
                                        }
                                        $opcionesCreadas++;
                                    }
                                }

                                if ($opcionesCreadas < 2) {
                                    throw new \Exception("La pregunta '{$preguntaData['texto']}' debe tener al menos 2 opciones válidas");
                                }
                            }
                        }
                    } else {
                        // Crear nueva pregunta
                        $pregunta = Pregunta::create([
                            'encuesta_id' => $encuesta->id,
                            'texto' => trim($preguntaData['texto']),
                            'tipo' => $preguntaData['tipo'],
                            'obligatoria' => $preguntaData['obligatoria'] ?? false,
                            'orden' => $index + 1,
                            'configuracion' => []
                        ]);

                        if ($preguntaData['tipo'] !== 'texto_libre' && isset($preguntaData['opciones']) && is_array($preguntaData['opciones'])) {
                            $opcionesCreadas = 0;
                            foreach ($preguntaData['opciones'] as $opcionIndex => $opcion) {
                                // Manejar tanto arrays como strings
                                if (is_array($opcion)) {
                                    $texto = $opcion['texto'] ?? '';
                                } else {
                                    $texto = $opcion;
                                }

                                $texto = is_string($texto) ? trim($texto) : '';

                                if (!empty($texto)) {
                                    OpcionPregunta::create([
                                        'pregunta_id' => $pregunta->id,
                                        'texto' => $texto,
                                        'valor' => $texto,
                                        'orden' => $opcionIndex + 1,
                                        'configuracion' => []
                                    ]);
                                    $opcionesCreadas++;
                                }
                            }

                            if ($opcionesCreadas < 2) {
                                throw new \Exception("La pregunta '{$preguntaData['texto']}' debe tener al menos 2 opciones válidas");
                            }
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Encuesta actualizada correctamente',
                'data' => $encuesta->load(['preguntas.opciones'])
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
