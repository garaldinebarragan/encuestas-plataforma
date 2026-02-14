<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResultadoExamen extends Model
{
    use HasFactory;
    protected $table = 'resultados_examen';

    protected $fillable = [
        'examen_id',
        'usuario_id',
        'puntaje_obtenido',
        'porcentaje',
        'aprobado',
        'tiempo_utilizado',
        'intento_numero',
        'fecha_inicio',
        'fecha_fin',
        'respuestas',
        'detalles_calificacion',
        'estado'
    ];

    protected $casts = [
        'respuestas' => 'array',
        'detalles_calificacion' => 'array',
        'puntaje_obtenido' => 'integer',
        'porcentaje' => 'decimal:2',
        'aprobado' => 'boolean',
        'tiempo_utilizado' => 'integer',
        'intento_numero' => 'integer',
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime'
    ];

    // Atributos virtuales que deben incluirse en la serialización
    protected $appends = [
        'puntaje_maximo'
    ];

    // Relación con el examen
    public function examen(): BelongsTo
    {
        return $this->belongsTo(Examen::class);
    }

    // Relación con el usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    // Relación con respuestas detalladas
    public function respuestasDetalladas(): HasMany
    {
        return $this->hasMany(RespuestaUsuario::class);
    }

    // Alias para compatibilidad con código existente (antes se usaba 'respuestasUsuario')
    public function respuestasUsuario(): HasMany
    {
        return $this->hasMany(RespuestaUsuario::class, 'resultado_id');
    }

    // Scopes
    public function scopeAprobados($query)
    {
        return $query->where('aprobado', true);
    }

    public function scopeReprobados($query)
    {
        return $query->where('aprobado', false);
    }

    public function scopePorUsuario($query, $usuarioId)
    {
        return $query->where('usuario_id', $usuarioId);
    }

    public function scopePorExamen($query, $examenId)
    {
        return $query->where('examen_id', $examenId);
    }

    // Calcular tiempo promedio por pregunta
    public function getTiempoPromedioPorPreguntaAttribute()
    {
        if (!$this->examen || $this->examen->preguntas->isEmpty()) {
            return 0;
        }

        $totalPreguntas = $this->examen->preguntas->count();
        return $totalPreguntas > 0 ? round($this->tiempo_utilizado / $totalPreguntas) : 0;
    }

    // Obtener preguntas correctas e incorrectas
    public function getPreguntasCorrectasAttribute()
    {
        if (!$this->detalles_calificacion) {
            return 0;
        }

        return collect($this->detalles_calificacion)
            ->where('correcta', true)
            ->count();
    }

    public function getPreguntasIncorrectasAttribute()
    {
        if (!$this->detalles_calificacion) {
            return 0;
        }

        return collect($this->detalles_calificacion)
            ->where('correcta', false)
            ->count();
    }

    public function getPreguntasSinResponderAttribute()
    {
        if (!$this->examen) {
            return 0;
        }

        $totalPreguntas = $this->examen->preguntas->count();
        $respondidas = $this->preguntas_correctas + $this->preguntas_incorrectas;

        return max(0, $totalPreguntas - $respondidas);
    }

    // Calcular eficiencia (puntaje por minuto)
    public function getEficienciaAttribute()
    {
        if ($this->tiempo_utilizado <= 0) {
            return 0;
        }

        return round($this->puntaje_obtenido / ($this->tiempo_utilizado / 60), 2);
    }

    // Obtener calificación en letra (si aplica)
    public function getCalificacionLetraAttribute()
    {
        $porcentaje = $this->porcentaje;

        if ($porcentaje >= 90) return 'A';
        if ($porcentaje >= 80) return 'B';
        if ($porcentaje >= 70) return 'C';
        if ($porcentaje >= 60) return 'D';
        return 'F';
    }

    // Método para ver si es el mejor intento del usuario
    public function esMejorIntento()
    {
        $mejorIntento = self::where('examen_id', $this->examen_id)
            ->where('usuario_id', $this->usuario_id)
            ->orderBy('puntaje_obtenido', 'desc')
            ->first();

        return $mejorIntento && $mejorIntento->id === $this->id;
    }

    // Método para comparar con promedio del examen
    public function compararConPromedio()
    {
        $promedio = self::where('examen_id', $this->examen_id)
            ->avg('puntaje_obtenido');

        return [
            'puntaje_usuario' => $this->puntaje_obtenido,
            'promedio_examen' => round($promedio),
            'diferencia' => $this->puntaje_obtenido - $promedio,
            'sobre_promedio' => $this->puntaje_obtenido > $promedio
        ];
    }

    // Calcular puntaje máximo posible para este intento
    public function getPuntajeMaximoAttribute()
    {
        // 1) Si detalles_calificacion existe, sumar puntos_totales
        if ($this->detalles_calificacion && is_array($this->detalles_calificacion) && count($this->detalles_calificacion) > 0) {
            return array_reduce($this->detalles_calificacion, function ($carry, $item) {
                $carry += $item['puntos_totales'] ?? 0;
                return $carry;
            }, 0);
        }

        // 2) Si tenemos el examen cargado, sumar puntaje de preguntas
        if ($this->relationLoaded('examen') && $this->examen && method_exists($this->examen, 'preguntas')) {
            $preguntas = $this->examen->preguntas;
            if ($preguntas && $preguntas->count() > 0) {
                return $preguntas->sum('puntaje');
            }
        }

        // 3) Intentar cargar preguntas si no están cargadas
        if ($this->examen_id) {
            try {
                $examen = $this->examen()->with('preguntas')->first();
                if ($examen && $examen->preguntas && $examen->preguntas->count() > 0) {
                    return $examen->preguntas->sum('puntaje');
                }
            } catch (\Exception $e) {
                // ignore and fallback
            }
        }

        // 4) Fallback por defecto
        return 0;
    }
}
