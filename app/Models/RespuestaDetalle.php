<?php

// app/Models/RespuestaDetalle.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RespuestaDetalle extends Model
{
    use HasFactory;

    protected $fillable = [
        'respuesta_id',
        'pregunta_id',
        'tipo_pregunta',
        'respuesta'
    ];

    protected $casts = [
        'respuesta' => 'array' // Para guardar arrays como JSON
    ];

    // Relación con la respuesta
    public function respuesta(): BelongsTo
    {
        return $this->belongsTo(Respuesta::class);
    }

    // Relación con la pregunta
    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(Pregunta::class);
    }

    // Método para formatear la respuesta según el tipo
    public function getRespuestaFormateadaAttribute()
    {
        $respuesta = $this->respuesta;

        if ($this->tipo_pregunta === 'opcion_multiple') {
            return is_array($respuesta) ? implode(', ', $respuesta) : $respuesta;
        }

        return $respuesta;
    }
}
