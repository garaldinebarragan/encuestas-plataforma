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
        'tiempo_respuesta',
        'pendiente_revision',    // 👈 agregar esto
        'comentario_evaluador',  // 👈 agregar esto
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
    // Obtener respuesta formateada
    public function getRespuestaFormateadaAttribute()
    {
        // Opción única/V-F: mostrar texto de la opción relacionada
        if ($this->opcion) {
            return $this->opcion->texto;
        }

        // Opción múltiple: respuesta_json tiene array de IDs
        // respuesta_texto ya tiene los textos concatenados
        if ($this->respuesta_texto) {
            return $this->respuesta_texto;
        }

        // Texto libre
        if ($this->respuesta_json) {
            return is_array($this->respuesta_json)
                ? implode(', ', $this->respuesta_json)
                : $this->respuesta_json;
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
