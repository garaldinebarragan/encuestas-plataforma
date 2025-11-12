<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpcionPregunta extends Model
{
    use HasFactory;

    // Especificar explícitamente el nombre de la tabla existente
    protected $table = 'opcion_preguntas';

    protected $fillable = [
        'pregunta_id',
        'texto',
        'valor',
        'orden'
    ];

    protected $casts = [
        'orden' => 'integer'
    ];

    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'pregunta_id');
    }
}
