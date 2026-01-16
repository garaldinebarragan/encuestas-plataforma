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
        Schema::create('respuesta_detalles', function (Blueprint $table) {
            $table->id();

            // Claves foráneas
            $table->foreignId('respuesta_id')
                ->constrained('respuestas')
                ->onDelete('cascade');

            $table->foreignId('pregunta_id')
                ->constrained('preguntas')
                ->onDelete('cascade');

            // Tipo de pregunta
            $table->string('tipo_pregunta'); // 'texto', 'escala', 'opcion'

            // Tres formas de almacenar respuestas
            $table->text('respuesta')->nullable();       // Para texto libre
            $table->integer('valor')->nullable();        // Para escalas (1-5, etc.)
            $table->string('opcion')->nullable();        // Para opciones predefinidas

            // Timestamps
            $table->timestamps();

            // Índices para optimización
            $table->index(['respuesta_id', 'pregunta_id']);
            $table->index(['pregunta_id', 'valor']);     // Para estadísticas rápidas
            $table->index(['tipo_pregunta']);            // Para filtrar por tipo
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuesta_detalles');
    }
};
