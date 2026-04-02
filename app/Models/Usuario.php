<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre', 'usuario', 'email', 'area', 'contraseña', 'estado'
        // 'rol' y 'permisos' ya no son necesarios
    ];

    protected $hidden = ['contraseña', 'remember_token'];

    public function getAuthPassword()
    {
        return $this->contraseña;
    }
}