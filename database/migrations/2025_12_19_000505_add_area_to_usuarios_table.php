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
        Schema::table('usuarios', function (Blueprint $table) {
            // Agregar columna 'area' después de 'email'
            $table->string('area', 100)
                ->nullable()  // Puede ser null si lo necesitas
                ->after('email');  // Se coloca después del campo email
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Eliminar la columna 'area' si se revierte la migración
            $table->dropColumn('area');
        });
    }
};
