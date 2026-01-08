<?php

// app/Models/Respuesta.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Respuesta extends Model
{
    use HasFactory;

    protected $fillable = [
        'encuesta_id',
        'user_id',
        'nombre_respondente',
        'email_respondente',
        'departamento',
        'cargo',
        'tiempo_completado',
        'estado',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relación con la encuesta
    public function encuesta(): BelongsTo
    {
        return $this->belongsTo(Encuesta::class);
    }

    // Relación con el usuario (si no es anónima)
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Detalles de la respuesta
    public function detalles(): HasMany
    {
        return $this->hasMany(RespuestaDetalle::class);
    }

    // Método para obtener respuestas en formato JSON
    public function getRespuestasAttribute()
    {
        return $this->detalles->mapWithKeys(function ($detalle) {
            return [
                $detalle->pregunta_id => [
                    'tipo' => $detalle->tipo_pregunta,
                    'respuesta' => json_decode($detalle->respuesta, true) ?? $detalle->respuesta
                ]
            ];
        });
    }

    // Método para verificar si el usuario ya respondió
    public static function usuarioYaRespondio($encuestaId, $userId = null, $email = null)
    {
        $query = self::where('encuesta_id', $encuestaId);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($email) {
            $query->where('email_respondente', $email);
        }

        return $query->exists();
    }
}
