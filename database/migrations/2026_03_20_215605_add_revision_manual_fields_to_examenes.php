<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Columnas nuevas en respuestas_usuario
        Schema::table('respuestas_usuario', function (Blueprint $table) {
            $table->boolean('pendiente_revision')->default(false)->after('correcta');
            $table->text('comentario_evaluador')->nullable()->after('pendiente_revision');
        });

        // Agregar 'pendiente_revision' al ENUM existente
        // (conserva los 4 valores originales + el nuevo)
        DB::statement("
            ALTER TABLE resultados_examen 
            MODIFY COLUMN estado 
            ENUM('en_progreso', 'completado', 'abandonado', 'expirado', 'pendiente_revision') 
            NOT NULL DEFAULT 'en_progreso'
        ");
    }

    public function down(): void
    {
        Schema::table('respuestas_usuario', function (Blueprint $table) {
            $table->dropColumn(['pendiente_revision', 'comentario_evaluador']);
        });

        // Revertir al ENUM original (sin 'pendiente_revision')
        DB::statement("
            ALTER TABLE resultados_examen 
            MODIFY COLUMN estado 
            ENUM('en_progreso', 'completado', 'abandonado', 'expirado') 
            NOT NULL DEFAULT 'en_progreso'
        ");
    }
};
