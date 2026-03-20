<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpcionExamen extends Model
{
    use HasFactory;

    protected $table = 'opciones_pregunta';

    protected $fillable = [
        'pregunta_id',
        'texto',
        'correcta',
        'orden',
        'imagen_url',
        'emparejamiento_id',
        'explicacion'
    ];

    protected $casts = [
        'correcta' => 'boolean',
        'orden' => 'integer'
    ];

    // Relación con la pregunta
    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(PreguntaExamen::class, 'pregunta_id');
    }

    // Relación con respuestas de usuario
    public function respuestasUsuario()
    {
        return $this->hasMany(RespuestaUsuario::class, 'opcion_id');
    }

    // Relación con opción de emparejamiento (para preguntas de emparejamiento)
    public function pareja()
    {
        return $this->belongsTo(OpcionExamen::class, 'emparejamiento_id');
    }

    // Scope para opciones correctas
    public function scopeCorrectas($query)
    {
        return $query->where('correcta', true);
    }

    // Scope para opciones incorrectas
    public function scopeIncorrectas($query)
    {
        return $query->where('correcta', false);
    }

    // Método para verificar si es correcta
    public function getEsCorrectaAttribute()
    {
        return $this->correcta;
    }

    // Formatear texto para display
    public function getTextoFormateadoAttribute()
    {
        return htmlspecialchars($this->texto);
    }
}
