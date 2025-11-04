<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios'; // Nombre de la tabla en la BD

    protected $fillable = [
        'nombre',
        'usuario',
        'email',
        'contraseña',
        'rol',
        'estado',
        'fecha_creacion',
        'fecha_ultimo_cambio',
    ];

    protected $hidden = [
        'contraseña',
        'remember_token',
    ];

    /**
     * Laravel por defecto busca una columna 'password', 
     * así que aquí indicamos que nuestro campo se llama 'contraseña'.
     */
    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    /**
     * Si quieres que se conviertan automáticamente a formato datetime.
     */
    protected $casts = [
        'fecha_creacion' => 'datetime',
        'fecha_ultimo_cambio' => 'datetime',
    ];
}
