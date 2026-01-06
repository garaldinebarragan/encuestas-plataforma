<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'usuario',
        'email',
        'area',
        'contraseña',
        'rol',
        'estado',
    ];

    protected $hidden = [
        'contraseña',
        'remember_token', // Laravel lo usa si activas "recordar sesión"
    ];

    /**
     * Indicamos a Laravel que el campo de contraseña se llama 'contraseña'
     */
    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    /**
     * Encriptar automáticamente la contraseña al asignarla
     */
    public function setContraseñaAttribute($value)
    {
        // Evita re-encriptar si ya viene hasheada (por ejemplo, al actualizar)
        if (!empty($value) && !str_starts_with($value, '$2y$')) {
            $this->attributes['contraseña'] = bcrypt($value);
        } else {
            $this->attributes['contraseña'] = $value;
        }
    }
}
