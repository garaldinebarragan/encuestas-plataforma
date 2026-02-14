<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RespuestaUsuario extends Model
{
    use HasFactory;
    protected $table = 'respuestas_usuario';


    protected $fillable = [
        'resultado_id',
        'pregunta_id',
        'opcion_id',
        'respuesta_texto',
        'respuesta_json',
        'puntaje_obtenido',
        'correcta',
        'tiempo_respuesta'
    ];

    protected $casts = [
        'respuesta_json' => 'array',
        'puntaje_obtenido' => 'integer',
        'correcta' => 'boolean',
        'tiempo_respuesta' => 'integer'
    ];

    // Relación con resultado
    public function resultado(): BelongsTo
    {
        return $this->belongsTo(ResultadoExamen::class, 'resultado_id');
    }

    // Relación con pregunta
    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(PreguntaExamen::class, 'pregunta_id');
    }

    // Relación con opción (si aplica)
    public function opcion(): BelongsTo
    {
        return $this->belongsTo(OpcionExamen::class, 'opcion_id');
    }

    // Obtener respuesta formateada
    public function getRespuestaFormateadaAttribute()
    {
        if ($this->respuesta_texto) {
            return $this->respuesta_texto;
        }

        if ($this->opcion) {
            return $this->opcion->texto;
        }

        if ($this->respuesta_json) {
            return json_encode($this->respuesta_json, JSON_PRETTY_PRINT);
        }

        return 'Sin respuesta';
    }

    // Verificar si la pregunta fue respondida
    public function getFueRespondidaAttribute()
    {
        return !empty($this->respuesta_texto) ||
            !empty($this->opcion_id) ||
            !empty($this->respuesta_json);
    }
}
