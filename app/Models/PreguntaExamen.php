<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class PreguntaExamen extends Model
{
    use HasFactory;
    protected $table = 'preguntas_examen';

    protected $fillable = [
        'examen_id',
        'texto',
        'tipo',
        'puntaje',
        'explicacion',
        'orden',
        'imagen_url',
        'configuracion'
    ];

    protected $casts = [
        'configuracion' => 'array',
        'puntaje' => 'integer',
        'orden' => 'integer'
    ];

    // Relación con el examen
    public function examen(): BelongsTo
    {
        return $this->belongsTo(Examen::class);
    }

    // Relación con opciones
    public function opciones(): HasMany
    {

        return $this->hasMany(OpcionExamen::class, 'pregunta_id')->orderBy('orden');
    }

    // Relación con respuestas de usuarios
    public function respuestasUsuario()
    {
        return $this->hasMany(RespuestaUsuario::class, 'pregunta_id');
    }

    // Scope por tipo
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    // Métodos para manejar tipos de pregunta
    public function esOpcionUnica()
    {
        return $this->tipo === 'opcion_unica';
    }

    public function esOpcionMultiple()
    {
        return $this->tipo === 'opcion_multiple';
    }

    public function esVerdaderoFalso()
    {
        return $this->tipo === 'verdadero_falso';
    }

    public function esTexto()
    {
        return $this->tipo === 'texto_libre';
    }

    public function esEmparejamiento()
    {
        return $this->tipo === 'emparejamiento';
    }

    // Obtener opciones correctas
    public function getOpcionesCorrectasAttribute()
    {
        return $this->opciones()->where('correcta', true)->get();
    }

    // Verificar respuesta
    public function verificarRespuesta($respuestaUsuario)
    {
        switch ($this->tipo) {
            case 'opcion_unica':
                return $this->verificarOpcionUnica($respuestaUsuario);
            case 'opcion_multiple':
                return $this->verificarOpcionMultiple($respuestaUsuario);
            case 'verdadero_falso':
                return $this->verificarVerdaderoFalso($respuestaUsuario);
            case 'texto_corto':
            case 'texto_largo':
                return $this->verificarTexto($respuestaUsuario);
            case 'emparejamiento':
                return $this->verificarEmparejamiento($respuestaUsuario);
            default:
                return false;
        }
    }

    private function verificarOpcionUnica($respuestaUsuario)
    {
        $opcionCorrecta = $this->opciones()->where('correcta', true)->first();
        if (!$opcionCorrecta) return false;

        if (is_numeric($respuestaUsuario)) {
            return $opcionCorrecta->id == $respuestaUsuario;
        } elseif (is_string($respuestaUsuario)) {
            return $opcionCorrecta->texto == $respuestaUsuario;
        }

        return false;
    }

    private function verificarOpcionMultiple($respuestaUsuario)
    {
        if (!is_array($respuestaUsuario)) {
            return false;
        }

        $opcionesCorrectas = $this->opciones()->where('correcta', true)->get();
        $respuestasIds = [];

        foreach ($respuestaUsuario as $item) {
            if (is_numeric($item)) {
                $respuestasIds[] = (int)$item;
            } elseif (is_string($item)) {
                $opcion = $this->opciones()->where('texto', $item)->first();
                if ($opcion) {
                    $respuestasIds[] = $opcion->id;
                }
            }
        }

        $opcionesCorrectasIds = $opcionesCorrectas->pluck('id')->toArray();

        sort($opcionesCorrectasIds);
        sort($respuestasIds);

        return $opcionesCorrectasIds === $respuestasIds;
    }

    private function verificarVerdaderoFalso($respuestaUsuario)
    {
        $opcionCorrecta = $this->opciones()->where('correcta', true)->first();
        if (!$opcionCorrecta) return false;

        if (is_numeric($respuestaUsuario)) {
            return $opcionCorrecta->id == $respuestaUsuario;
        } elseif (is_string($respuestaUsuario)) {
            return $opcionCorrecta->texto == $respuestaUsuario;
        }

        return false;
    }

    private function verificarTexto($respuestaUsuario)
    {
        // Para preguntas de texto, podrías necesitar un sistema más complejo
        // Esto es un ejemplo básico
        if (!is_string($respuestaUsuario)) {
            return false;
        }

        $respuestaCorrecta = $this->opciones()->where('correcta', true)->first();
        if (!$respuestaCorrecta) {
            return false;
        }

        // Comparación básica (podrías usar algoritmos más avanzados)
        return strtolower(trim($respuestaUsuario)) === strtolower(trim($respuestaCorrecta->texto));
    }

    private function verificarEmparejamiento($respuestaUsuario)
    {
        // Implementación para emparejamiento
        if (!is_array($respuestaUsuario)) {
            return false;
        }

        // Asumiendo que $respuestaUsuario es un array de pares [item => match]
        $emparejamientosCorrectos = $this->opciones()
            ->whereNotNull('emparejamiento_id')
            ->get()
            ->pluck('emparejamiento_id', 'id')
            ->toArray();

        foreach ($respuestaUsuario as $itemId => $matchId) {
            if (
                !isset($emparejamientosCorrectos[$itemId]) ||
                $emparejamientosCorrectos[$itemId] != $matchId
            ) {
                return false;
            }
        }

        return true;
    }

    // Obtener retroalimentación
    public function getRetroalimentacionAttribute()
    {
        if ($this->explicacion) {
            return $this->explicacion;
        }

        $opcionesCorrectas = $this->opcionesCorrectas;

        if ($opcionesCorrectas->isNotEmpty()) {
            if ($this->esOpcionUnica() || $this->esVerdaderoFalso()) {
                return "La respuesta correcta es: " . $opcionesCorrectas->first()->texto;
            } elseif ($this->esOpcionMultiple()) {
                $correctas = $opcionesCorrectas->pluck('texto')->implode(', ');
                return "Las respuestas correctas son: " . $correctas;
            }
        }

        return "Revisa los conceptos relacionados con esta pregunta.";
    }
}
