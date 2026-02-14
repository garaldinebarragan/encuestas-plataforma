<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Examen extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'examenes';

    protected $fillable = [
        'titulo',
        'instrucciones',
        'tipo',
        'estado',
        'puntaje_minimo',
        'duracion_minutos',
        'intentos_permitidos',
        'anonima',
        'fecha_inicio',
        'fecha_fin',
        'aleatorizar_preguntas',
        'usuario_creador_id'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'aleatorizar_preguntas' => 'boolean',
        'anonima' => 'boolean',
        'puntaje_minimo' => 'integer',
        'duracion_minutos' => 'integer',
        'intentos_permitidos' => 'integer'
    ];

    // Relación con el usuario creador
    public function usuarioCreador()
    {
        return $this->belongsTo(Usuario::class, 'usuario_creador_id');
    }

    // Relación con preguntas (asumiendo que existe un modelo Pregunta)
    public function preguntas()
    {
        return $this->hasMany(PreguntaExamen::class, 'examen_id');
    }

    // Relación con resultados (asumiendo que existe un modelo ResultadoExamen)
    public function resultados()
    {
        return $this->hasMany(ResultadoExamen::class, 'examen_id');
    }

    // Scope para exámenes activos
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    // Scope para exámenes disponibles (activos y dentro de fechas)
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
    public function getEstaDisponibleAttribute()
    {
        $now = now();

        return $this->estado === 'activo' &&
            (!$this->fecha_inicio || $this->fecha_inicio <= $now) &&
            (!$this->fecha_fin || $this->fecha_fin >= $now);
    }

    // Verificar si un usuario puede intentar el examen
    public function puedeIntentar($usuarioId = null)
    {
        if (!$this->esta_disponible) {
            return false;
        }

        if ($usuarioId && !$this->anonima) {
            $intentosUsuario = $this->resultados()
                ->where('usuario_id', $usuarioId)
                ->count();

            return $intentosUsuario < $this->intentos_permitidos;
        }

        return true;
    }

    // Convertir duración a segundos
    public function getDuracionSegundosAttribute()
    {
        return $this->duracion_minutos ? $this->duracion_minutos * 60 : null;
    }

    // Obtener estadísticas básicas
    public function estadisticas()
    {
        $resultados = $this->resultados()->get();

        return [
            'total_resultados' => $resultados->count(),
            'promedio_puntaje' => $resultados->avg('puntaje_obtenido'),
            'mejor_puntaje' => $resultados->max('puntaje_obtenido'),
            'peor_puntaje' => $resultados->min('puntaje_obtenido'),
        ];
    }
}
