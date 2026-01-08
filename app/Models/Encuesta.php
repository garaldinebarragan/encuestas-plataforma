<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Encuesta extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'clasificacion',
        'descripcion',
        'estado',
        'fecha_inicio',
        'fecha_fin',
        'limite_respuestas',
        'anonima',
        'configuracion',
        'usuario_id'
    ];

    protected $casts = [
        'configuracion' => 'array',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    // Relación con el usuario creador
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
    // Relación con preguntas
    public function preguntas()
    {
        return $this->hasMany(Pregunta::class)->orderBy('orden');
    }
    // Scope para encuestas activas
    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }

    public function scopePorClasificacion($query, $clasificacion)
    {
        return $query->where('clasificacion', $clasificacion);
    }

    // Verificar si la encuesta está activa
    public function estaActiva()
    {
        return $this->estado === 'activa' &&
            (!$this->fecha_inicio || $this->fecha_inicio <= now()) &&
            (!$this->fecha_fin || $this->fecha_fin >= now());
    }


    public function respuestas(): HasMany
    {
        return $this->hasMany(Respuesta::class);
    }

    public function respuestasCompletadas(): HasMany
    {
        return $this->respuestas()->where('estado', 'completada');
    }

    public function getTotalRespuestasAttribute()
    {
        return $this->respuestasCompletadas()->count();
    }

    public function getPorcentajeCompletadoAttribute()
    {
        $totalUsuarios = 100; // Esto debería venir de tu sistema de usuarios
        if ($totalUsuarios === 0) return 0;

        return round(($this->total_respuestas / $totalUsuarios) * 100, 2);
    }
}
