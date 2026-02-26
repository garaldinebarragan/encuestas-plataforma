<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // <-- Importar el trait

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // <-- Agregar HasRoles

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'usuario',
        'email',
        'area',
        'contraseña',
        'rol',
        'estado',
        'permisos',
    ];

    protected $hidden = [
        'contraseña',
        'remember_token',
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
        if (!empty($value) && !str_starts_with($value, '$2y$')) {
            $this->attributes['contraseña'] = bcrypt($value);
        } else {
            $this->attributes['contraseña'] = $value;
        }
    }
}
