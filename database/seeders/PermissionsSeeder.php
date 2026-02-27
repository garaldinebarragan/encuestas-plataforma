<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionsSeeder extends Seeder
{
    public function run()
    {
        // Lista de permisos según tu tabla
        $permisos = [
            // Dashboard
            'ver dashboard',

            // Encuestas
            'ver encuestas',
            'crear encuestas',
            'editar encuestas',
            'eliminar encuestas',

            // Exámenes
            'ver examenes',
            'crear examenes',
            'editar examenes',
            'eliminar examenes',

            // Usuarios
            'ver usuarios',
            'crear usuarios',
            'editar usuarios',
            'eliminar usuarios',

            // Reportes
            'ver reportes',
            'exportar reportes',

            // Permisos
            'gestionar permisos',
        ];

        // Crear permisos
        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // Obtener rol Administrador (asegúrate de que existe)
        $adminRole = Role::firstOrCreate(['name' => 'Administrador']);

        // Asignar todos los permisos al Administrador
        $adminRole->givePermissionTo($permisos);

        // Si tienes otros roles, asígnales permisos específicos
        // Por ejemplo:
        $coordinadorRole = Role::firstOrCreate(['name' => 'Coordinador']);
        $coordinadorRole->givePermissionTo([
            'ver dashboard',
            'ver encuestas',
            'crear encuestas',
            'editar encuestas',
            'ver examenes',
            'crear examenes',
            'editar examenes',
            'ver reportes',
        ]);

        $usuarioRole = Role::firstOrCreate(['name' => 'Usuario']);
        $usuarioRole->givePermissionTo([
            'ver dashboard',
            'ver encuestas',
            'ver examenes',
        ]);

        $candidatoRole = Role::firstOrCreate(['name' => 'Candidato']);
        $candidatoRole->givePermissionTo([
            'ver dashboard',
            'ver examenes',
            // posiblemente solo ver algunas cosas
        ]);
    }
}
