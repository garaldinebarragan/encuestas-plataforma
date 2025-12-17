<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
