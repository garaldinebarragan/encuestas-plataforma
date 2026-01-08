<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Examen extends Model
{
    use HasFactory;

    protected $table = 'examenes';

    protected $fillable = [
        'titulo',
        'descripcion',
        'tipo_examen',
        'dificultad',
        'estado',
        'puntaje_minimo',
        'puntaje_total',
        'duracion_minutos',
        'intentos_permitidos',
        'fecha_inicio',
        'fecha_fin',
        'mostrar_resultados',
        'aleatorizar_preguntas',
        'mostrar_respuestas_correctas',
        'tiempo_entre_intentos',
        'instrucciones',
        'configuracion',
        'usuario_id'
    ];

    protected $casts = [
        'configuracion' => 'array',
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'mostrar_resultados' => 'boolean',
        'aleatorizar_preguntas' => 'boolean',
        'mostrar_respuestas_correctas' => 'boolean',
        'puntaje_minimo' => 'integer',
        'puntaje_total' => 'integer',
        'duracion_minutos' => 'integer',
        'intentos_permitidos' => 'integer',
        'tiempo_entre_intentos' => 'integer'
    ];

    // Relación con el usuario creador
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Relación con preguntas
    public function preguntas(): HasMany
    {
        $query = $this->hasMany(PreguntaExamen::class)->orderBy('orden');

        if ($this->aleatorizar_preguntas) {
            $query->inRandomOrder();
        }

        return $query;
    }

    // Relación con resultados
    public function resultados(): HasMany
    {
        return $this->hasMany(ResultadoExamen::class);
    }

    // Relación con usuarios asignados (si es necesario)
    public function usuariosAsignados()
    {
        return $this->belongsToMany(Usuario::class, 'examen_usuario')
            ->withPivot(['fecha_asignacion', 'fecha_limite', 'intento_actual'])
            ->withTimestamps();
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_examen', $tipo);
    }

    public function scopePorDificultad($query, $dificultad)
    {
        return $query->where('dificultad', $dificultad);
    }

    public function scopeDisponibles($query)
    {
        $now = now();
        return $query->where('estado', 'activo')
            ->where(function ($q) use ($now) {
                $q->whereNull('fecha_inicio')
                    ->orWhere('fecha_inicio', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', $now);
            });
    }

    // Verificar si el examen está disponible
    public function estaDisponible()
    {
        $now = now();

        return $this->estado === 'activo' &&
            (!$this->fecha_inicio || $this->fecha_inicio <= $now) &&
            (!$this->fecha_fin || $this->fecha_fin >= $now);
    }

    // Verificar si el usuario puede intentar el examen
    public function puedeIntentar($usuarioId = null)
    {
        if (!$this->estaDisponible()) {
            return false;
        }

        if ($usuarioId) {
            $resultadosUsuario = $this->resultados()
                ->where('usuario_id', $usuarioId)
                ->count();

            return $resultadosUsuario < $this->intentos_permitidos;
        }

        return true;
    }

    // Calcular tiempo restante para un usuario
    public function tiempoRestanteParaUsuario($usuarioId)
    {
        $ultimoIntento = $this->resultados()
            ->where('usuario_id', $usuarioId)
            ->latest()
            ->first();

        if ($ultimoIntento && $this->tiempo_entre_intentos > 0) {
            $fechaPermitida = $ultimoIntento->created_at->addMinutes($this->tiempo_entre_intentos);
            $tiempoRestante = now()->diffInMinutes($fechaPermitida, false);

            return max(0, $tiempoRestante);
        }

        return 0;
    }

    // Estadísticas del examen
    public function estadisticas()
    {
        return [
            'total_resultados' => $this->resultados()->count(),
            'resultados_aprobados' => $this->resultados()->where('aprobado', true)->count(),
            'resultados_reprobados' => $this->resultados()->where('aprobado', false)->count(),
            'promedio_puntaje' => $this->resultados()->avg('puntaje_obtenido'),
            'mejor_puntaje' => $this->resultados()->max('puntaje_obtenido'),
            'peor_puntaje' => $this->resultados()->min('puntaje_obtenido'),
        ];
    }

    // Método para verificar aprobación
    public function esAprobado($puntaje)
    {
        $porcentaje = ($puntaje / $this->puntaje_total) * 100;
        return $porcentaje >= $this->puntaje_minimo;
    }

    // Método para obtener tiempo límite en segundos
    public function getDuracionSegundosAttribute()
    {
        return $this->duracion_minutos * 60;
    }
}
