<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('usuario')->unique();
            $table->string('email')->unique();
            $table->string('contraseña');
            $table->enum('rol', ['Administrador', 'Usuario', 'Candidato'])->default('Usuario');
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');

            // ✅ Estas dos columnas se agregan automáticamente:
            $table->timestamps(); // crea 'created_at' y 'updated_at'
        });
    }
};
