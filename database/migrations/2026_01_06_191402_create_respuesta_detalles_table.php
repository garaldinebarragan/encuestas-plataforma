<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_respuesta_detalles_table.php
    public function up()
    {
        Schema::create('respuesta_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('respuesta_id')->constrained()->onDelete('cascade');
            $table->foreignId('pregunta_id')->constrained()->onDelete('cascade');
            $table->string('tipo_pregunta'); // opcion_unica, opcion_multiple, texto_libre, escala
            $table->text('respuesta'); // JSON para múltiples opciones
            $table->timestamps();

            $table->index(['respuesta_id', 'pregunta_id']);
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
