<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    use HasFactory;

    // Especificar explícitamente el nombre de la tabla existente
    protected $table = 'preguntas';

    protected $fillable = [
        'encuesta_id',
        'texto',
        'tipo',
        'obligatoria',
        'orden'
    ];

    protected $casts = [
        'obligatoria' => 'boolean',
        'orden' => 'integer'
    ];

    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }

    public function opciones()
    {
        return $this->hasMany(OpcionPregunta::class, 'pregunta_id')->orderBy('orden');
    }
}
