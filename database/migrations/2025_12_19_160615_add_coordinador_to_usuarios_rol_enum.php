<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Agregar 'Coordinador' al enum de la columna 'rol'
        DB::statement("ALTER TABLE usuarios MODIFY COLUMN rol ENUM('Administrador', 'Usuario', 'Candidato', 'Coordinador') DEFAULT 'Usuario'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remover 'Coordinador' del enum (volver al estado anterior)
        DB::statement("ALTER TABLE usuarios MODIFY COLUMN rol ENUM('Administrador', 'Usuario', 'Candidato') DEFAULT 'Usuario'");
    }
};
